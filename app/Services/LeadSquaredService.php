<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Sends website leads to LeadSquared (Lead Capture API: creates the lead, or updates the
 * existing one found by EmailAddress/Phone). Config: config/leadsquared.php.
 *
 * Never throws: the lead is already saved in the database before this runs, so a CRM
 * failure (keys missing, timeout, 4xx/5xx) is only logged — it must never lose a lead
 * or break a form. Logs carry the local record id and status, not personal data.
 */
class LeadSquaredService
{
    public function isConfigured(): bool
    {
        return filled(config('leadsquared.access_key'))
            && filled(config('leadsquared.secret_key'))
            && filled(config('leadsquared.host'));
    }

    /**
     * Build the Lead Capture body: [{"Attribute": ..., "Value": ...}, ...].
     *
     * @param  array{full_name?:?string, email?:?string, mobile?:?string, program?:?string, date_time?:?string, questions?:?string, page_name?:?string}  $lead
     * @return array<int, array{Attribute: string, Value: string}>
     */
    public function buildPayload(array $lead): array
    {
        $name = trim((string) ($lead['full_name'] ?? ''));
        $parts = preg_split('/\s+/', $name, 2);

        $attributes = [
            'FirstName' => $parts[0] ?? '',
            'LastName' => $parts[1] ?? '',
            'EmailAddress' => trim((string) ($lead['email'] ?? '')),
            'Phone' => trim((string) ($lead['mobile'] ?? '')),
        ];

        $fields = (array) config('leadsquared.fields', []);
        foreach (['program', 'date_time', 'questions', 'page_name'] as $key) {
            $schema = $fields[$key] ?? null;
            if (filled($schema) && filled($lead[$key] ?? null)) {
                $attributes[$schema] = (string) $lead[$key];
            }
        }
        if (filled($fields['source'] ?? null) && filled(config('leadsquared.source_value'))) {
            $attributes[$fields['source']] = (string) config('leadsquared.source_value');
        }

        $payload = [];
        foreach ($attributes as $attribute => $value) {
            if ($value !== '') {
                $payload[] = ['Attribute' => $attribute, 'Value' => $value];
            }
        }

        $searchBy = config('leadsquared.search_by');
        if (in_array($searchBy, ['EmailAddress', 'Phone'], true)) {
            $payload[] = ['Attribute' => 'SearchBy', 'Value' => $searchBy];
        }

        return $payload;
    }

    /**
     * Send one lead. Returns true when LeadSquared accepted it.
     *
     * @param  string  $ref  local reference for the log, e.g. "contactus#42"
     */
    public function pushLead(array $lead, string $ref = ''): bool
    {
        if (! $this->isConfigured()) {
            Log::info('[LeadSquared] skipped (keys not configured)', ['ref' => $ref]);

            return false;
        }

        $url = rtrim((string) config('leadsquared.host'), '/').'/LeadManagement.svc/Lead.Capture';

        try {
            $response = Http::timeout(max(1, (int) config('leadsquared.timeout', 10)))
                ->acceptJson()
                ->withHeaders([
                    'x-LSQ-AccessKey' => (string) config('leadsquared.access_key'),
                    'x-LSQ-SecretKey' => (string) config('leadsquared.secret_key'),
                ])
                ->post($url, $this->buildPayload($lead));

            if ($response->successful() && $response->json('Status') === 'Success') {
                Log::info('[LeadSquared] lead captured', [
                    'ref' => $ref,
                    'lead_id' => $response->json('Message.Id'),
                    'created' => $response->json('Message.IsCreated'),
                ]);

                return true;
            }

            Log::warning('[LeadSquared] lead rejected', [
                'ref' => $ref,
                'http' => $response->status(),
                'body' => mb_substr($response->body(), 0, 500),
            ]);
        } catch (Throwable $e) {
            Log::warning('[LeadSquared] request failed', ['ref' => $ref, 'error' => $e->getMessage()]);
        }

        return false;
    }
}
