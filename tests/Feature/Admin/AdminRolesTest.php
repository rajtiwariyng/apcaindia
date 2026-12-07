<?php

namespace Tests\Feature\Admin;

use App\Support\AdminAccess;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Users, roles & permissions (2026-12-07): App\Support\AdminAccess + admin.can middleware + Users/Roles screens
 * + md5 -> bcrypt upgrade at login. Runs on the local MySQL database inside a transaction that is rolled back.
 * Needs database/schema/2026-12-07_admin_roles.sql applied (skips otherwise).
 */
class AdminRolesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->useLocalMysqlDatabase();
        AdminAccess::flush();
        if (! AdminAccess::installed()) {
            $this->markTestSkipped('Apply database/schema/2026-12-07_admin_roles.sql to run the roles tests.');
        }
        DB::connection('mysql')->beginTransaction();
    }

    protected function tearDown(): void
    {
        if (DB::connection('mysql')->transactionLevel() > 0) {
            DB::connection('mysql')->rollBack();
        }
        AdminAccess::flush();
        parent::tearDown();
    }

    private function roleId(string $slug): int
    {
        return (int) DB::table('admin_roles')->where('slug', $slug)->value('id');
    }

    private function makeUser(string $roleSlug, array $extra = []): int
    {
        return DB::table('users')->insertGetId($extra + [
            'name' => 'Roles Test '.Str::random(5),
            'email' => 'roles-test-'.Str::lower(Str::random(8)).'@example.com',
            'password' => Hash::make(Str::random(16)),
            'role_id' => $this->roleId($roleSlug),
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function as(int $id): static
    {
        return $this->withSession(['sessionadmin' => ['userid' => $id, 'name' => 'Roles Test', 'email' => 'roles-test@example.com']]);
    }

    public function test_every_protected_admin_route_has_a_permission(): void
    {
        $unmapped = [];
        foreach (app('router')->getRoutes() as $route) {
            if (! in_array('admin.can', $route->gatherMiddleware(), true)) {
                continue;
            }
            $uri = preg_replace('#\{[^}]+\}#', 'abc123', $route->uri());
            $perm = AdminAccess::permissionForPath($uri);
            if ($perm === null || ($perm !== '*' && ! in_array($perm, AdminAccess::allPermissions(), true))) {
                $unmapped[] = $uri.' => '.var_export($perm, true);
            }
        }
        $this->assertSame([], $unmapped, 'Add these paths to AdminAccess::ROUTES');
    }

    public function test_viewer_can_read_but_not_change_anything(): void
    {
        $id = $this->makeUser('viewer');

        $this->as($id)->get('/admin/blog/bloglisting')->assertOk()->assertSee('admin-no-edit', false);
        $this->as($id)->get('/admin/blog/createnewblog')->assertStatus(403)->assertSee('Not allowed');
        $this->as($id)->post('/admin/deleteblogdata', ['useridd' => 'x', 'table' => 'tbl_blog', 'colmn' => 'uniqueid'])
            ->assertOk()->assertJson(['status' => '403']);
        $this->as($id)->post('/admin/blog/change_status', ['id' => 'x', 'status' => '0'])->assertJson(['status' => '403']);
        $this->as($id)->get('/admin/contact-download')->assertStatus(403);
        $this->as($id)->get('/admin/users/listing')->assertStatus(403);

        $this->as($id)->get('/admin/dashboard')->assertOk()
            ->assertDontSee('Roles &amp; permissions', false)->assertDontSee('Add Blog');
    }

    public function test_content_editor_has_no_enquiries_and_sees_no_lead_names(): void
    {
        $id = $this->makeUser('content-editor');

        $this->as($id)->get('/admin/contactus')->assertStatus(403);
        $this->as($id)->get('/admin/seo/listing')->assertStatus(403);
        $this->as($id)->get('/admin/news/create')->assertOk();
        $this->as($id)->get('/admin/dashboard')->assertOk()
            ->assertDontSee('Latest enquiries')->assertSee('Add Blog')->assertDontSee('/admin/contactus', false);
    }

    public function test_admissions_can_download_enquiries_but_not_edit_content(): void
    {
        $id = $this->makeUser('admissions');

        $this->as($id)->get('/admin/contactus')->assertOk()->assertSee('/admin/contact-download', false);
        $this->as($id)->get('/admin/contact-download')->assertOk();
        $this->as($id)->get('/admin/faqs/create')->assertStatus(403);
    }

    public function test_switched_off_user_is_signed_out_and_cannot_log_in(): void
    {
        $password = Str::random(14);
        $id = $this->makeUser('super-admin', ['is_active' => 0, 'password' => Hash::make($password)]);
        $email = DB::table('users')->where('id', $id)->value('email');

        $this->as($id)->get('/admin/dashboard')->assertRedirect('/admin-login');
        $this->post('/admin/login_check', ['email' => $email, 'password' => $password])->assertJson(['status' => '401']);
    }

    public function test_md5_password_still_works_once_and_is_upgraded_to_bcrypt(): void
    {
        $password = Str::random(14);
        $id = $this->makeUser('viewer', ['password' => md5($password)]);
        $email = DB::table('users')->where('id', $id)->value('email');

        $this->post('/admin/login_check', ['email' => $email, 'password' => 'wrong-'.$password])->assertJson(['status' => '401']);
        $this->assertSame(md5($password), DB::table('users')->where('id', $id)->value('password'));

        $this->post('/admin/login_check', ['email' => $email, 'password' => $password])->assertJson(['status' => '200']);
        $hash = DB::table('users')->where('id', $id)->value('password');
        $this->assertStringStartsWith('$2y$', $hash);
        $this->assertTrue(Hash::check($password, $hash));
        $this->assertNotNull(DB::table('users')->where('id', $id)->value('last_login_at'));

        $this->post('/admin/login_check', ['email' => $email, 'password' => $password])->assertJson(['status' => '200']);
    }

    public function test_user_screens_add_and_guard_against_lock_out(): void
    {
        $super = $this->makeUser('super-admin');
        $this->as($super)->get('/admin/users/listing')->assertOk()->assertSee('Users');

        $email = 'roles-test-new-'.Str::lower(Str::random(6)).'@example.com';
        $this->as($super)->post('/admin/users/save', ['name' => 'Roles Test New', 'email' => $email, 'role_id' => $this->roleId('viewer'),
            'is_active' => '1', 'password' => 'short'])->assertJson(['status' => '401']);
        $this->as($super)->post('/admin/users/save', ['name' => 'Roles Test New', 'email' => $email, 'role_id' => $this->roleId('viewer'),
            'is_active' => '1', 'password' => Str::random(12)])->assertJson(['status' => '200']);
        $this->assertStringStartsWith('$2y$', DB::table('users')->where('email', $email)->value('password'));

        // Own account
        $this->as($super)->post('/admin/users/delete', ['id' => $super])->assertJson(['status' => '401']);
        $this->as($super)->post('/admin/users/save', ['id' => $super, 'name' => 'x', 'email' => DB::table('users')->where('id', $super)->value('email'),
            'role_id' => $this->roleId('viewer'), 'is_active' => '1'])->assertJson(['status' => '401']);

        // Last active Super Admin, acted on by a custom role that may manage users
        DB::table('users')->where('id', '<>', $super)->update(['role_id' => $this->roleId('viewer')]);
        $managerRole = DB::table('admin_roles')->insertGetId(['name' => 'Roles Test Manager', 'slug' => 'roles-test-manager', 'is_system' => 0]);
        DB::table('admin_role_permissions')->insert(array_map(fn ($p) => ['role_id' => $managerRole, 'permission' => $p], ['users.view', 'users.edit', 'users.delete']));
        $manager = DB::table('users')->insertGetId(['name' => 'Roles Test M', 'email' => 'roles-test-m@example.com', 'password' => Hash::make(Str::random(12)),
            'role_id' => $managerRole, 'is_active' => 1]);

        $this->as($manager)->post('/admin/users/delete', ['id' => $super])->assertJson(['status' => '401']);
        $this->as($manager)->post('/admin/users/save', ['id' => $super, 'name' => 'x', 'email' => DB::table('users')->where('id', $super)->value('email'),
            'role_id' => $this->roleId('super-admin'), 'is_active' => '0'])->assertJson(['status' => '401']);
        $this->assertSame(1, (int) DB::table('users')->where('id', $super)->value('is_active'));
    }

    public function test_role_screens_save_permissions_and_protect_super_admin(): void
    {
        $super = $this->makeUser('super-admin');
        $this->as($super)->get('/admin/roles/listing')->assertOk()->assertSee('Content Editor');
        $this->as($super)->get('/admin/roles/create/'.$this->roleId('viewer'))->assertOk()->assertSee('perm-box', false);

        $this->as($super)->post('/admin/roles/save', ['name' => 'Roles Test Blogger', 'permissions' => ['blogs.edit', 'not.a.permission']])
            ->assertJson(['status' => '200']);
        $roleId = (int) DB::table('admin_roles')->where('name', 'Roles Test Blogger')->value('id');
        $perms = DB::table('admin_role_permissions')->where('role_id', $roleId)->pluck('permission')->sort()->values()->all();
        $this->assertSame(['blogs.edit', 'blogs.view'], $perms);

        $this->as($super)->post('/admin/roles/save', ['id' => $this->roleId('super-admin'), 'name' => 'Boss', 'permissions' => []])
            ->assertJson(['status' => '401']);
        $this->as($super)->post('/admin/roles/delete', ['id' => $this->roleId('super-admin')])->assertJson(['status' => '401']);
        $this->as($super)->post('/admin/roles/delete', ['id' => $this->roleId('viewer')])->assertOk(); // has no users locally: allowed
        $this->makeUser('content-editor');
        $this->as($super)->post('/admin/roles/delete', ['id' => $this->roleId('content-editor')])->assertJson(['status' => '401']);
        $this->as($super)->post('/admin/roles/delete', ['id' => $roleId])->assertJson(['status' => '200']);
    }
}
