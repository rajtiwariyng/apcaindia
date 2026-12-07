<?php

namespace Tests\Feature\Front;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Public form spam protection (2026-12-07, App\Http\Middleware\ProtectPublicForm).
 * Bot submissions get a normal success reply but nothing is saved (checked inside a rolled-back transaction).
 * No request here reaches the controller with real data, so no LeadSquared lead is created.
 */
class FormSpamTest extends TestCase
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

    private function lead(array $extra = []): array
    {
        return $extra + ['full_name' => 'Spam Check', 'email' => 'spam-check@example.com', 'mobile' => '9999999999',
            'program' => 'x', 'questions' => 'x', 'page_name' => 'Enquire Now', 'privacy' => 'on'];
    }

    public function test_bot_submissions_look_successful_but_are_not_saved(): void
    {
        $before = DB::table('contactus')->count();

        $this->post('/contact-us/store', $this->lead(['website_url' => 'http://spam.example']))->assertOk()->assertJsonStructure(['success']);
        $this->post('/contact-us/store', $this->lead(['form_ts' => Crypt::encryptString((string) time())]))->assertOk()->assertJsonStructure(['success']);
        $this->post('/contact-us/store', $this->lead(['form_ts' => 'not-valid']))->assertOk()->assertJsonStructure(['success']);
        $this->post('/contact-us/store', $this->lead(['full_name' => 'Cheap pills www.spam.example']))->assertOk();
        $this->post('/subscribe', ['email' => 'spam-check@example.com', 'website_url' => 'x'])->assertJson(['status' => '200']);

        $this->assertSame($before, DB::table('contactus')->count());
        $this->assertSame(0, DB::table('subscribed_user')->where('email', 'spam-check@example.com')->count());
    }

    public function test_real_visitor_passes_the_trap_and_too_many_posts_are_limited(): void
    {
        $ok = Crypt::encryptString((string) (time() - 30));
        // Invalid on purpose (no e-mail) so the controller answers 422 without saving or calling LeadSquared:
        // proves the request got past the trap.
        $this->post('/contact-us/store', ['form_ts' => $ok, 'website_url' => ''])->assertStatus(422)->assertJsonValidationErrors(['email']);

        for ($i = 1; $i < 10; $i++) {
            $this->post('/contact-us/store', ['form_ts' => $ok])->assertStatus(422);
        }
        $this->post('/contact-us/store', ['form_ts' => $ok])->assertStatus(422)
            ->assertJsonFragment(['email' => ['Too many submissions from your connection. Please try again in 10 minutes.']]);
    }

    public function test_every_enquiry_form_has_the_trap(): void
    {
        foreach (['footer/enquirynowpopup', 'aboutus/enquiry-form', 'aboutus/pay-now-form', 'footer/apform', 'footer/applynowpopup', 'footer/bookcampustourform'] as $view) {
            $this->assertStringContainsString("@include('Footer::form-trap')", file_get_contents(resource_path('views/'.$view.'.blade.php')), $view);
        }
    }
}
