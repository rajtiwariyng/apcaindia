<?php

namespace Tests\Feature\Front;

use App\Services\LeadSquaredService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Tests\TestCase;

/**
 * LeadSquared lead push (config/leadsquared.php). No database and no real CRM: HTTP is faked.
 */
class LeadSquaredServiceTest extends TestCase
{
    private array $lead = [
        'full_name' => 'Asha Rani Verma',
        'email' => 'asha@example.com',
        'mobile' => '9876543210',
        'program' => 'Advanced Diploma in Culinary Arts',
        'date_time' => '2026-12-10 11:00:00',
        'questions' => 'Fees?',
        'page_name' => 'Apply Now',
    ];

    private function configure(array $fields = []): void
    {
        config([
            'leadsquared.host' => 'https://api-in21.leadsquared.com/v2/',
            'leadsquared.access_key' => 'test-access',
            'leadsquared.secret_key' => 'test-secret',
            'leadsquared.search_by' => 'EmailAddress',
            'leadsquared.fields' => array_merge(['program' => null, 'date_time' => null, 'questions' => null, 'page_name' => null, 'source' => null], $fields),
        ]);
    }

    public function test_it_is_skipped_when_keys_are_missing(): void
    {
        config(['leadsquared.access_key' => null, 'leadsquared.secret_key' => null]);
        Http::fake();

        $this->assertFalse(app(LeadSquaredService::class)->pushLead($this->lead, 'contactus#1'));
        Http::assertNothingSent();
    }

    public function test_it_posts_standard_fields_to_lead_capture_with_header_keys(): void
    {
        $this->configure();
        Http::fake(['*' => Http::response(['Status' => 'Success', 'Message' => ['Id' => 'abc', 'IsCreated' => true]])]);

        $this->assertTrue(app(LeadSquaredService::class)->pushLead($this->lead, 'contactus#1'));

        Http::assertSent(function (Request $request) {
            $body = collect($request->data())->pluck('Value', 'Attribute')->all();

            return $request->method() === 'POST'
                && $request->url() === 'https://api-in21.leadsquared.com/v2/LeadManagement.svc/Lead.Capture'
                && $request->hasHeader('x-LSQ-AccessKey', 'test-access')
                && $request->hasHeader('x-LSQ-SecretKey', 'test-secret')
                && ! str_contains($request->url(), 'secret')
                && $body === [
                    'FirstName' => 'Asha',
                    'LastName' => 'Rani Verma',
                    'EmailAddress' => 'asha@example.com',
                    'Phone' => '9876543210',
                    'SearchBy' => 'EmailAddress',
                ];
        });
    }

    public function test_optional_fields_are_sent_only_when_mapped(): void
    {
        $this->configure(['program' => 'mx_Program', 'questions' => 'Notes', 'source' => 'Source']);
        config(['leadsquared.source_value' => 'Website']);
        Http::fake(['*' => Http::response(['Status' => 'Success', 'Message' => ['Id' => 'abc']])]);

        app(LeadSquaredService::class)->pushLead($this->lead);

        Http::assertSent(function (Request $request) {
            $body = collect($request->data())->pluck('Value', 'Attribute')->all();

            return ($body['mx_Program'] ?? null) === 'Advanced Diploma in Culinary Arts'
                && ($body['Notes'] ?? null) === 'Fees?'
                && ($body['Source'] ?? null) === 'Website'
                && ! array_key_exists('mx_DateTime', $body);
        });
    }

    public function test_values_mapped_to_the_same_field_are_combined_with_labels(): void
    {
        $this->configure(['program' => 'mx_Program', 'date_time' => 'Notes', 'questions' => 'Notes', 'page_name' => 'mx_Landing_Page']);
        Http::fake(['*' => Http::response(['Status' => 'Success', 'Message' => ['Id' => 'abc']])]);

        app(LeadSquaredService::class)->pushLead($this->lead);

        Http::assertSent(function (Request $request) {
            $body = collect($request->data())->pluck('Value', 'Attribute')->all();

            return ($body['mx_Program'] ?? null) === 'Advanced Diploma in Culinary Arts'
                && ($body['mx_Landing_Page'] ?? null) === 'Apply Now'
                && ($body['Notes'] ?? null) === "Preferred date & time: 2026-12-10 11:00:00\nQuestions: Fees?";
        });
    }

    public function test_crm_errors_never_throw(): void
    {
        $this->configure();

        Http::fake(['*' => Http::response('server error', 500)]);
        $this->assertFalse(app(LeadSquaredService::class)->pushLead($this->lead, 'contactus#1'));

        Http::fake(['*' => fn () => throw new RuntimeException('timeout')]);
        $this->assertFalse(app(LeadSquaredService::class)->pushLead($this->lead, 'contactus#1'));
    }
}
