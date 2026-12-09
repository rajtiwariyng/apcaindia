<?php

namespace Tests\Feature\Admin;

use App\Http\Middleware\AuthenticateAdmin;
use App\Services\ImageUploadService;
use App\Exceptions\ImageUploadException;
use App\Support\AdminAccess;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * 2026-12-07: login attempt limit, inactivity sign-out, My account, upload checks, login page.
 * Local MySQL inside a rolled-back transaction (needs the roles schema).
 */
class AdminSecurityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->useLocalMysqlDatabase();
        AdminAccess::flush();
        if (! AdminAccess::installed()) {
            $this->markTestSkipped('Apply database/schema/2026-12-07_admin_roles.sql to run these tests.');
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

    private function makeUser(string $password, string $role = 'viewer'): object
    {
        $id = DB::table('users')->insertGetId([
            'name' => 'Security Test', 'email' => 'security-test-'.Str::lower(Str::random(8)).'@example.com',
            'password' => Hash::make($password), 'role_id' => DB::table('admin_roles')->where('slug', $role)->value('id'), 'is_active' => 1,
        ]);

        return DB::table('users')->where('id', $id)->first();
    }

    public function test_login_is_locked_after_five_wrong_passwords(): void
    {
        $password = Str::random(14);
        $u = $this->makeUser($password);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login_check', ['email' => $u->email, 'password' => 'wrong-'.$i])
                ->assertJson(['status' => '401', 'msg' => 'Sorry! Entered Username or password is incorrect.']);
        }
        // Even the right password is refused while locked
        $this->post('/admin/login_check', ['email' => $u->email, 'password' => $password])
            ->assertJson(['status' => '401'])->assertJsonFragment(['msg' => 'Too many wrong attempts. Please try again in 15 minutes.']);

        RateLimiter::clear('admin-login:'.$u->email.'|127.0.0.1');
        RateLimiter::clear('admin-login-ip:127.0.0.1');
        $this->post('/admin/login_check', ['email' => $u->email, 'password' => $password])->assertJson(['status' => '200']);
    }

    public function test_idle_session_is_signed_out(): void
    {
        $u = $this->makeUser(Str::random(14), 'super-admin');
        $session = ['sessionadmin' => ['userid' => $u->id, 'name' => $u->name, 'email' => $u->email]];

        $this->withSession($session + ['admin_last_seen' => time() - 60])->get('/admin/dashboard')->assertOk();
        $this->withSession($session + ['admin_last_seen' => time() - AuthenticateAdmin::IDLE_MINUTES * 60 - 5])
            ->get('/admin/dashboard')->assertRedirect('/admin-login?expired=1');
        $this->withSession($session + ['admin_last_seen' => time() - AuthenticateAdmin::IDLE_MINUTES * 60 - 5])
            ->post('/admin/deletefaqs', [])->assertOk()->assertJson(['status' => '401']);
        $this->get('/admin-login?expired=1')->assertOk()->assertSee('signed out after 2 hours');
    }

    public function test_my_account_changes_own_details_with_current_password(): void
    {
        $password = Str::random(14);
        $u = $this->makeUser($password); // a Viewer: no access to Users, but to own account
        $as = fn () => $this->withSession(['sessionadmin' => ['userid' => $u->id, 'name' => $u->name, 'email' => $u->email]]);

        $as()->get('/admin/account')->assertOk()->assertSee('My account')->assertSee($u->email);
        $as()->post('/admin/account/save', ['name' => 'New Name', 'email' => $u->email, 'current_password' => 'wrong'])
            ->assertJson(['status' => '401']);
        $as()->post('/admin/account/save', ['name' => 'New Name', 'email' => $u->email, 'current_password' => $password, 'password' => 'short'])
            ->assertJson(['status' => '401']);

        $newPassword = Str::random(12);
        $as()->post('/admin/account/save', ['name' => 'New Name', 'email' => $u->email, 'current_password' => $password, 'password' => $newPassword])
            ->assertJson(['status' => '200']);
        $row = DB::table('users')->where('id', $u->id)->first();
        $this->assertSame('New Name', $row->name);
        $this->assertTrue(Hash::check($newPassword, $row->password));
    }

    public function test_login_page_has_email_placeholder_and_show_password(): void
    {
        $this->get('/admin-login')->assertOk()->assertSee('Enter your email')->assertSee('pwToggle', false)
            ->assertSee('This page has expired', false);
    }

    public function test_uploads_refuse_fake_images_and_accept_uppercase_extensions(): void
    {
        $svc = new ImageUploadService;

        try {
            $svc->resolve(UploadedFile::fake()->create('fake.jpg', 20, 'image/jpeg'), 'new', 'old', 'testimonial');
            $this->fail('A non-image was accepted');
        } catch (ImageUploadException $e) {
            $this->assertStringContainsString('not a valid JPG or PNG', $e->getMessage());
        }

        try {
            $svc->resolve(null, 'new', 'old', 'testimonial');
            $this->fail('No file was accepted');
        } catch (ImageUploadException $e) {
            $this->assertStringContainsString('Please choose an image', $e->getMessage());
        }

        $name = $svc->resolve(UploadedFile::fake()->image('My Photo (1).JPG', 120, 80), 'new', 'old', 'testimonial');
        $this->assertMatchesRegularExpression('/^[0-9a-f]+_my-photo-1\.jpg$/', $name);
        @unlink(public_path('assets/upload/testimonial/'.$name));
    }

    public function test_photos_are_stored_exactly_as_uploaded(): void
    {
        $svc = new ImageUploadService;
        $file = UploadedFile::fake()->image('wide.jpg', 3000, 1500);
        $original = file_get_contents($file->getRealPath());

        $name = $svc->resolve($file, 'new', 'old', 'testimonial');
        $path = public_path('assets/upload/testimonial/'.$name);

        $this->assertSame($original, file_get_contents($path), 'no resizing or re-compression');
        [$w, $h] = getimagesize($path);
        $this->assertSame(3000, $w);
        $this->assertSame(1500, $h);
        @unlink($path);
    }
}
