<?php

/*
|--------------------------------------------------------------------------
| LeadSquared CRM (Lead Capture API)
|--------------------------------------------------------------------------
| Every website form is saved to the database first; then the lead is sent to
| LeadSquared after the response (App\Services\LeadSquaredService). If the keys
| are empty the CRM step is skipped and only the database is used.
|
| Values come from .env (never commit real keys):
|   LEADSQUARED_HOST        API host for the account's region. India (Mumbai) = https://api-in21.leadsquared.com/v2/
|                           (LeadSquared: My Account > Settings > API and Webhooks)
|   LEADSQUARED_ACCESS_KEY  Access Key   (same settings page)
|   LEADSQUARED_SECRET_KEY  Secret Key   (same settings page)
|
| Standard fields always sent: FirstName, LastName, EmailAddress, Phone.
| The fields below are OPTIONAL: set each to the exact schema name of a lead field in your
| LeadSquared account (Settings > Leads > Lead Fields, e.g. "Source", "Notes", "mx_Program").
| Leave empty to not send that value. They are not guessed because custom field names differ
| per account and an unknown attribute makes LeadSquared reject the whole request.
*/

return [

    'host' => env('LEADSQUARED_HOST', 'https://api-in21.leadsquared.com/v2/'),
    'access_key' => env('LEADSQUARED_ACCESS_KEY'),
    'secret_key' => env('LEADSQUARED_SECRET_KEY'),

    // Seconds to wait for LeadSquared before giving up (the visitor never waits: the call runs after the response).
    'timeout' => (int) env('LEADSQUARED_TIMEOUT', 10),

    // How LeadSquared finds an existing lead to update instead of creating a duplicate: EmailAddress or Phone.
    'search_by' => env('LEADSQUARED_SEARCH_BY', 'EmailAddress'),

    // Optional field mapping (schema names in your LeadSquared account).
    'fields' => [
        'program' => env('LEADSQUARED_FIELD_PROGRAM'),        // selected program / course
        'date_time' => env('LEADSQUARED_FIELD_DATETIME'),     // preferred appointment date & time
        'questions' => env('LEADSQUARED_FIELD_QUESTIONS'),    // visitor's questions / message
        'page_name' => env('LEADSQUARED_FIELD_FORM'),         // which website form / page sent it
        'source' => env('LEADSQUARED_FIELD_SOURCE'),          // lead source field, e.g. "Source"
    ],

    // Value written to the lead source field above (must be an allowed value in LeadSquared).
    'source_value' => env('LEADSQUARED_SOURCE_VALUE', 'Website'),

];
