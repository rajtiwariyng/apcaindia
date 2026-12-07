<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AdminAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Admin: users who can sign in to the admin (table `users`), added 2026-12-07.
 * Permissions: users.view (list), users.edit (add/edit/switch off), users.delete — enforced by admin.can.
 *
 * Lock-out guards: you cannot delete, switch off or change the role of your own account, and the last
 * active Super Admin cannot be deleted, switched off or moved to another role.
 * Passwords are stored with bcrypt (Hash::make); minimum 8 characters.
 */
class AdminUserController extends Controller
{
    public function index()
    {
        abort_unless(AdminAccess::installed(), 404);

        $users = DB::table('users')
            ->leftJoin('admin_roles', 'admin_roles.id', '=', 'users.role_id')
            ->select('users.id', 'users.name', 'users.email', 'users.is_active', 'users.last_login_at', 'users.created_at',
                'admin_roles.name as role_name', 'admin_roles.is_system as role_system')
            ->orderByDesc('users.is_active')->orderBy('users.name')
            ->get();
        $meId = (int) (session('sessionadmin')['userid'] ?? 0);

        return view('Admin::users_listing', compact('users', 'meId'));
    }

    public function create()
    {
        abort_unless(AdminAccess::installed(), 404);
        $user = null;
        $roles = $this->roles();

        return view('Admin::users_create', compact('user', 'roles'));
    }

    public function edit($id)
    {
        abort_unless(AdminAccess::installed(), 404);
        $user = DB::table('users')->where('id', $id)->first();
        abort_unless($user, 404);
        $roles = $this->roles();
        $isMe = (int) $user->id === (int) (session('sessionadmin')['userid'] ?? 0);

        return view('Admin::users_create', compact('user', 'roles', 'isMe'));
    }

    public function save(Request $request)
    {
        $id = (int) $request->input('id');
        $name = trim((string) $request->input('name'));
        $email = strtolower(trim((string) $request->input('email')));
        $password = trim((string) $request->input('password')); // login trims too
        $roleId = (int) $request->input('role_id');
        $active = $request->input('is_active', '1') === '1' ? 1 : 0;
        $meId = (int) (session('sessionadmin')['userid'] ?? 0);

        if ($name === '' || mb_strlen($name) > 100) {
            return $this->fail('Please enter a name (up to 100 characters).');
        }
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->fail('Please enter a valid e-mail address.');
        }
        if (! DB::table('admin_roles')->where('id', $roleId)->exists()) {
            return $this->fail('Please choose a role.');
        }
        if (($id === 0 || $password !== '') && mb_strlen($password) < 8) {
            return $this->fail($id === 0 ? 'Please set a password of at least 8 characters.' : 'The new password must be at least 8 characters.');
        }
        if (DB::table('users')->where('email', $email)->when($id > 0, fn ($q) => $q->where('id', '<>', $id))->exists()) {
            return $this->fail('Another user already has this e-mail address.');
        }

        $values = ['name' => $name, 'email' => $email, 'role_id' => $roleId, 'is_active' => $active, 'updated_at' => now()];
        if ($password !== '') {
            $values['password'] = Hash::make($password);
        }

        if ($id > 0) {
            $existing = DB::table('users')->where('id', $id)->first();
            if (! $existing) {
                return $this->fail('This user no longer exists.');
            }
            if ($id === $meId && ((int) $existing->role_id !== $roleId || $active !== 1)) {
                return $this->fail('You cannot change the role of, or switch off, your own account.');
            }
            if ($this->isLastSuperAdmin($id) && (! $this->isSuperRole($roleId) || $active !== 1)) {
                return $this->fail('This is the only active Super Admin. Make another user Super Admin first.');
            }
            DB::table('users')->where('id', $id)->update($values);

            return response()->json(['status' => '200', 'msg' => 'User updated.']);
        }

        DB::table('users')->insert($values + ['created_at' => now()]);

        return response()->json(['status' => '200', 'msg' => 'User added.']);
    }

    public function destroy(Request $request)
    {
        $id = (int) $request->input('id');
        if ($id === (int) (session('sessionadmin')['userid'] ?? 0)) {
            return $this->fail('You cannot delete your own account.');
        }
        if ($this->isLastSuperAdmin($id)) {
            return $this->fail('This is the only active Super Admin and cannot be deleted.');
        }
        $deleted = DB::table('users')->where('id', $id)->delete();

        return $deleted
            ? response()->json(['status' => '200', 'msg' => 'User deleted.'])
            : $this->fail('This user no longer exists.');
    }

    private function roles()
    {
        return DB::table('admin_roles')->orderByDesc('is_system')->orderBy('name')->get();
    }

    private function isSuperRole(int $roleId): bool
    {
        return (int) DB::table('admin_roles')->where('id', $roleId)->value('is_system') === 1;
    }

    /** Is $id an active Super Admin and the only one? */
    private function isLastSuperAdmin(int $id): bool
    {
        $supers = DB::table('users')->join('admin_roles', 'admin_roles.id', '=', 'users.role_id')
            ->where('admin_roles.is_system', 1)->where('users.is_active', 1)->pluck('users.id')->map(fn ($v) => (int) $v)->all();

        return $supers === [$id];
    }

    private function fail(string $msg)
    {
        return response()->json(['status' => '401', 'msg' => $msg]);
    }
}
