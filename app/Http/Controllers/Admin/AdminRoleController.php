<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AdminAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Admin: roles and their permissions (admin_roles / admin_role_permissions), added 2026-12-07.
 * Super Admin (is_system = 1) always has everything and cannot be edited or deleted.
 * A role that still has users cannot be deleted. Choosing Add/Edit, Delete or Download for a module
 * also grants View for it (those screens are reached from the list).
 */
class AdminRoleController extends Controller
{
    public function index()
    {
        abort_unless(AdminAccess::installed(), 404);

        $roles = DB::table('admin_roles')
            ->select('admin_roles.*')
            ->selectSub(DB::table('users')->selectRaw('count(*)')->whereColumn('users.role_id', 'admin_roles.id'), 'users_count')
            ->selectSub(DB::table('admin_role_permissions')->selectRaw('count(*)')->whereColumn('admin_role_permissions.role_id', 'admin_roles.id'), 'perm_count')
            ->orderByDesc('is_system')->orderBy('name')->get();
        $total = count(AdminAccess::allPermissions());

        return view('Admin::roles_listing', compact('roles', 'total'));
    }

    public function create()
    {
        abort_unless(AdminAccess::installed(), 404);
        $role = null;
        $granted = [];

        return view('Admin::roles_create', compact('role', 'granted'));
    }

    public function edit($id)
    {
        abort_unless(AdminAccess::installed(), 404);
        $role = DB::table('admin_roles')->where('id', $id)->first();
        abort_unless($role, 404);
        $granted = (int) $role->is_system === 1
            ? AdminAccess::allPermissions()
            : DB::table('admin_role_permissions')->where('role_id', $id)->pluck('permission')->all();

        return view('Admin::roles_create', compact('role', 'granted'));
    }

    public function save(Request $request)
    {
        $id = (int) $request->input('id');
        $name = trim((string) $request->input('name'));
        $description = trim((string) $request->input('description'));
        $chosen = array_values(array_intersect(AdminAccess::allPermissions(), (array) $request->input('permissions', [])));

        if ($name === '' || mb_strlen($name) > 100) {
            return $this->fail('Please enter a role name (up to 100 characters).');
        }
        if (mb_strlen($description) > 255) {
            return $this->fail('The description can be up to 255 characters.');
        }
        if (DB::table('admin_roles')->where('name', $name)->when($id > 0, fn ($q) => $q->where('id', '<>', $id))->exists()) {
            return $this->fail('A role with this name already exists.');
        }

        // Any action on a module implies View of it.
        foreach ($chosen as $perm) {
            $view = explode('.', $perm)[0].'.view';
            if (! in_array($view, $chosen, true)) {
                $chosen[] = $view;
            }
        }

        return DB::transaction(function () use ($id, $name, $description, $chosen) {
            if ($id > 0) {
                $role = DB::table('admin_roles')->where('id', $id)->first();
                if (! $role) {
                    return $this->fail('This role no longer exists.');
                }
                if ((int) $role->is_system === 1) {
                    return $this->fail('Super Admin always has every permission and cannot be changed.');
                }
                DB::table('admin_roles')->where('id', $id)->update(['name' => $name, 'description' => $description ?: null, 'updated_at' => now()]);
                DB::table('admin_role_permissions')->where('role_id', $id)->delete();
            } else {
                $slug = Str::slug($name) ?: 'role';
                $base = $slug;
                for ($i = 2; DB::table('admin_roles')->where('slug', $slug)->exists(); $i++) {
                    $slug = $base.'-'.$i;
                }
                $id = DB::table('admin_roles')->insertGetId(['name' => $name, 'slug' => $slug, 'description' => $description ?: null,
                    'is_system' => 0, 'created_at' => now(), 'updated_at' => now()]);
            }
            DB::table('admin_role_permissions')->insert(array_map(fn ($p) => ['role_id' => $id, 'permission' => $p], $chosen));

            return response()->json(['status' => '200', 'msg' => 'Role saved.']);
        });
    }

    public function destroy(Request $request)
    {
        $id = (int) $request->input('id');
        $role = DB::table('admin_roles')->where('id', $id)->first();
        if (! $role) {
            return $this->fail('This role no longer exists.');
        }
        if ((int) $role->is_system === 1) {
            return $this->fail('Super Admin cannot be deleted.');
        }
        $users = DB::table('users')->where('role_id', $id)->count();
        if ($users > 0) {
            return $this->fail('This role still has '.$users.' user'.($users > 1 ? 's' : '').'. Move them to another role first.');
        }
        DB::table('admin_roles')->where('id', $id)->delete();

        return response()->json(['status' => '200', 'msg' => 'Role deleted.']);
    }

    private function fail(string $msg)
    {
        return response()->json(['status' => '401', 'msg' => $msg]);
    }
}
