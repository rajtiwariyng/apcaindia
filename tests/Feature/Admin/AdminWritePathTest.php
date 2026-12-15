<?php

namespace Tests\Feature\Admin;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * End-to-end WRITE-path verification against the real local legacy DB (DB_* from .env, or TEST_MYSQL_DATABASE).
 *
 * Everything runs inside a manual transaction that is rolled back in tearDown,
 * so no test data persists. The one filesystem side effect (an uploaded file)
 * is deleted explicitly.
 *
 * CSRF is skipped automatically by Laravel's VerifyCsrfToken during tests.
 */
class AdminWritePathTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->useLocalMysqlDatabase();

        DB::connection('mysql')->beginTransaction();
    }

    protected function tearDown(): void
    {
        DB::connection('mysql')->rollBack();

        parent::tearDown();
    }

    /**
     * The real login path: users table + md5(). Credentials are read from env
     * (SMOKE_ADMIN_EMAIL / SMOKE_ADMIN_PASSWORD) so none are committed; the test
     * skips when they are not provided.
     */
    public function test_admin_can_log_in_with_real_credentials(): void
    {
        $email = env('SMOKE_ADMIN_EMAIL');
        $password = env('SMOKE_ADMIN_PASSWORD');

        if (! $email || ! $password) {
            $this->markTestSkipped('Set SMOKE_ADMIN_EMAIL / SMOKE_ADMIN_PASSWORD to run the live login check.');
        }

        $this->post('/admin/login_check', compact('email', 'password'))
            ->assertOk()->assertJson(['status' => '200']);

        $this->assertNotNull(session('sessionadmin'));
        $this->assertSame($email, session('sessionadmin')['email']);
    }

    /** Bad password must be rejected. */
    public function test_admin_login_rejects_wrong_password(): void
    {
        $email = env('SMOKE_ADMIN_EMAIL');

        if (! $email) {
            $this->markTestSkipped('Set SMOKE_ADMIN_EMAIL to run the live login check.');
        }

        $this->post('/admin/login_check', ['email' => $email, 'password' => 'definitely-wrong'])
            ->assertOk()->assertJson(['status' => '401']);
    }

    private function asAdmin(): static
    {
        return $this->withSession(['sessionadmin' => [
            'userid' => 1, 'name' => 'superadmin', 'email' => 'superadmin@gmail.com',
        ]]);
    }

    /** Full create -> update -> status -> delete cycle on Testimonial (no upload). */
    public function test_testimonial_create_update_status_delete(): void
    {
        // CREATE
        $this->asAdmin()->post('/admin/testimonial/addupdatetestimonial', [
            'name' => 'SMOKE_TEST_NAME',
            'program' => 'Smoke Program',
            'blogdescription' => 'Smoke description',
            'image_name' => '',
            'imagePath' => '',
            'uniqueid' => '',
            'publishingStatus' => '1',
            'home' => '1',
        ])->assertOk()->assertJson(['status' => '200', 'msg' => 'Testimonial created successfully.']);

        $row = DB::table('tbl_testimonial')->where('name', 'SMOKE_TEST_NAME')->first();
        $this->assertNotNull($row, 'Testimonial row was created');
        $this->assertSame('Smoke Program', $row->program);

        // UPDATE
        $this->asAdmin()->post('/admin/testimonial/addupdatetestimonial', [
            'name' => 'SMOKE_TEST_UPDATED',
            'program' => 'Smoke Program 2',
            'blogdescription' => 'Smoke description 2',
            'image_name' => '',
            'imagePath' => '',
            'uniqueid' => $row->uniqueid,
            'publishingStatus' => '1',
            'home' => '0',
        ])->assertOk()->assertJson(['status' => '200', 'msg' => 'Testimonial updated successfully.']);

        $this->assertSame('SMOKE_TEST_UPDATED', DB::table('tbl_testimonial')->where('uniqueid', $row->uniqueid)->value('name'));

        // STATUS TOGGLE (JSON body, as the front-end sends it)
        $this->asAdmin()->postJson('/admin/testimonial_status', ['id' => $row->uniqueid, 'status' => '0']);
        $this->assertSame('0', (string) DB::table('tbl_testimonial')->where('uniqueid', $row->uniqueid)->value('status'));

        // DELETE (JSON body with a JSON content type, as the admin pages send it)
        $this->asAdmin()->postJson('/admin/deletetestimonialdata', [
            'useridd' => $row->uniqueid,
            'table' => 'tbl_testimonial',
            'colmn' => 'uniqueid',
        ])->assertOk()->assertJson(['status' => '200', 'msg' => 'Data successfully deleted.']);

        $this->assertNull(DB::table('tbl_testimonial')->where('uniqueid', $row->uniqueid)->first(), 'Testimonial row was deleted');
    }

    /** Image upload path through ImageUploadService. */
    public function test_testimonial_image_upload_stores_file(): void
    {
        $file = UploadedFile::fake()->image('smoke-upload.jpg', 200, 150); // a real image: non-images are refused since 2026-12-07

        $this->asAdmin()->post('/admin/testimonial/addupdatetestimonial', [
            'name' => 'SMOKE_UPLOAD',
            'program' => 'P',
            'blogdescription' => 'D',
            'image_name' => 'new',
            'imagePath' => 'old',     // differs -> triggers a real upload
            'uniqueid' => '',
            'publishingStatus' => '1',
            'home' => '0',
            'imageidd' => $file,
        ])->assertOk()->assertJson(['status' => '200']);

        $stored = DB::table('tbl_testimonial')->where('name', 'SMOKE_UPLOAD')->value('image');
        $this->assertNotEmpty($stored);
        $this->assertStringEndsWith('_smoke-upload.jpg', $stored);

        $path = public_path('assets/upload/testimonial/'.$stored);
        $this->assertFileExists($path, 'Uploaded file landed in public/assets/upload/testimonial');

        @unlink($path); // clean up the filesystem side effect (DB row rolls back)
    }

    /** A JSON string sent without a JSON content type arrives empty, which broke every delete button. */
    public function test_admin_pages_send_json_bodies_with_a_json_content_type(): void
    {
        $checked = 0;
        foreach (glob(resource_path('views/admin').'/*.blade.php') as $view) {
            preg_match_all('/data\s*:\s*myJSON.*?success/s', file_get_contents($view), $calls);
            foreach ($calls[0] as $call) {
                $checked++;
                $this->assertMatchesRegularExpression("/contentType\s*:\s*'application\/json'/", $call, basename($view));
            }
        }
        $this->assertSame(20, $checked, 'delete calls found in the admin views');
    }

    /** Gallery video: YouTube link in, no image needed; shows in the Videos tab; bad link refused. */
    public function test_gallery_video_create_and_show_in_videos_tab(): void
    {
        $this->assertSame('dQw4w9WgXcQ', \App\Http\Controllers\Admin\GalleryController::youtubeId('https://www.youtube.com/watch?v=dQw4w9WgXcQ&t=5'));
        $this->assertSame('dQw4w9WgXcQ', \App\Http\Controllers\Admin\GalleryController::youtubeId('https://youtu.be/dQw4w9WgXcQ?si=x'));
        $this->assertSame('dQw4w9WgXcQ', \App\Http\Controllers\Admin\GalleryController::youtubeId('dQw4w9WgXcQ'));
        $this->assertNull(\App\Http\Controllers\Admin\GalleryController::youtubeId('https://example.com/watch?v=dQw4w9WgXcQ'));

        $post = fn (string $url) => $this->asAdmin()->post('/admin/gallery/addupdategallery', [
            'category' => 'videos', 'caption' => 'SMOKE_VIDEO', 'videourl' => $url, 'uniqueid' => '', 'publishingStatus' => '1',
            'image_name' => '', 'imagePath' => '',
        ]);

        $post('https://example.com/nope')->assertJson(['status' => '401', 'msg' => 'Please enter a valid YouTube link.']);
        $this->assertNull(DB::table('tbl_gallery')->where('caption', 'SMOKE_VIDEO')->first());

        $post('https://www.youtube.com/watch?v=dQw4w9WgXcQ')->assertJson(['status' => '200']);
        $row = DB::table('tbl_gallery')->where('caption', 'SMOKE_VIDEO')->first();
        $this->assertSame('dQw4w9WgXcQ', $row->videourl);
        $this->assertSame('videos', $row->category);

        $this->get('/gallery')->assertOk()->assertSee('data-category="videos"', false)
            ->assertSee('youtube-nocookie.com/embed/dQw4w9WgXcQ', false)->assertSee('SMOKE_VIDEO');

        $this->asAdmin()->get('/admin/gallery/creategallery/'.$row->uniqueid)->assertOk()->assertSee('watch?v=dQw4w9WgXcQ', false);
        $this->asAdmin()->get('/admin/gallery/listing')->assertOk()->assertSee('img.youtube.com/vi/dQw4w9WgXcQ', false);

        DB::table('tbl_gallery')->where('uniqueid', $row->uniqueid)->delete();
    }
}
