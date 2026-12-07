# CRM — LeadSquared integration

Added 2026-12-07 — **live on the demo** (verified end-to-end the same day; see DEPLOYMENT.md, fourth deployment). Every website form is saved to the **database first** and then sent to **LeadSquared** (both), as requested.

## How it works
| Form(s) | Endpoint | Database | LeadSquared |
|---|---|---|---|
| Apply Now modal, appointment, campus tour, enquiry form, pay-now form, contact page (all forms that post `page_name`) | `POST /contact-us/store` → `ContactusController@submitForm` | row in `contactus` (unchanged behaviour) | lead pushed after the response |
| Newsletter (footer) | `POST /subscribe` → `FooterController@subscribe` | row in `subscribed_user` (unchanged) | lead pushed after the response (email only; form = "Newsletter") |
| **Enquire Now** popup (footer "Enquire Now", mobile "ENQUIRE NOW", header "Apply" on most pages) | `POST /contact-us/store` with `page_name = Enquire Now` (site form `footer/enquirynowpopup`, since 2026-12-07 — replaced the APCA Malaysia Zoho form at the client's request) | row in `contactus` | lead pushed after the response (Landing Page = "Enquire Now") |

- Code: `app/Services/LeadSquaredService.php` (Lead Capture API), config `config/leadsquared.php`, keys/mapping in `.env`.
- The CRM call runs **after the response** (`dispatch(...)->afterResponse()`), so the visitor never waits for LeadSquared, and a CRM error (missing keys, timeout, 4xx/5xx) **never loses the lead** — it is already in the database — and is only logged.
- API (from apidocs.leadsquared.com, 2026-12-07): `POST {host}/LeadManagement.svc/Lead.Capture`, JSON array of `{"Attribute","Value"}`, keys sent as headers `x-LSQ-AccessKey` / `x-LSQ-SecretKey` (LeadSquared's recommended method; keys never appear in URLs or logs). Lead Capture **creates the lead or updates the existing one**; this site sends `SearchBy = EmailAddress` (change with `LEADSQUARED_SEARCH_BY=Phone`). Limit: 25 calls / 5 s. India (Mumbai) host = `https://api-in21.leadsquared.com/v2/` (the account URL is `app-in21.leadsquared.com`).

## Field mapping
Always sent (standard LeadSquared fields): `FirstName` (first word of the name), `LastName` (rest of the name), `EmailAddress`, `Phone`, plus `SearchBy`.
Optional — sent only when `.env` names the LeadSquared field (schema name from LeadSquared → Settings → Leads → Lead Fields). They are **not guessed**, because an unknown field name makes LeadSquared reject the whole lead:

| Website value | `.env` key | Example schema name (check your account) |
|---|---|---|
| Program chosen | `LEADSQUARED_FIELD_PROGRAM` | `mx_Program` |
| Preferred date & time | `LEADSQUARED_FIELD_DATETIME` | `mx_Preferred_Date` |
| Questions / message | `LEADSQUARED_FIELD_QUESTIONS` | `Notes` |
| Which form / page | `LEADSQUARED_FIELD_FORM` | `mx_Form_Name` |
| Lead source | `LEADSQUARED_FIELD_SOURCE` + `LEADSQUARED_SOURCE_VALUE` | `Source` = `Website` (value must be allowed in LeadSquared) |

## Mapping in use (verified in the LeadSquared account, 2026-12-07)
Checked in LeadSquared → Settings → Leads → Lead Fields (65 custom + 49 system fields read). Only **Text** fields were used, so any website value is accepted:

| Website value | LeadSquared field (display / schema) | `.env` |
|---|---|---|
| Name | First Name `FirstName` / Last Name `LastName` | — (always) |
| Email | Email `EmailAddress` | — (always; also the de-duplication key) |
| Mobile | Phone Number `Phone` | — (always) |
| Program | Program `mx_Program` (Text) | `LEADSQUARED_FIELD_PROGRAM=mx_Program` |
| Preferred date & time | Notes `Notes` (system, Text) | `LEADSQUARED_FIELD_DATETIME=Notes` |
| Questions | Notes `Notes` (same field) | `LEADSQUARED_FIELD_QUESTIONS=Notes` |
| Form / page name | Landing Page `mx_Landing_Page` (Text) | `LEADSQUARED_FIELD_FORM=mx_Landing_Page` |
| Lead source | **not set** — Lead Source (`Source`) is a dropdown and has **no "Website" option** | `LEADSQUARED_FIELD_SOURCE=` (empty) |

When two values map to the same field they are combined as labelled lines, e.g. Notes = `Preferred date & time: 2026-12-10 11:00:00` / `Questions: …`.
Not used on purpose: `mx_Course`, `mx_Course_Interested_In` (dropdowns — the website's program names would have to match their options exactly), `mx_Next_Call_Date_and_Time` (a sales follow-up field), `mx_Description` (Notes chosen instead).
**Open decision (owner):** which Lead Source website leads should get. Either pick an existing option (e.g. "Direct Traffic", "Organic Search") or add "Website" in LeadSquared → Settings → Leads → Lead Sources; then set `LEADSQUARED_FIELD_SOURCE=Source` and `LEADSQUARED_SOURCE_VALUE=<that option>` and run `config:clear`.

## Setup (owner fills the values — keys are never committed or pasted in chat)
1. LeadSquared → My Account → Settings → **API and Webhooks**: copy the API host, Access Key and Secret Key.
2. In `.env` (local) and in the demo/production server's `.env`:
   ```
   LEADSQUARED_HOST=https://api-in21.leadsquared.com/v2/
   LEADSQUARED_ACCESS_KEY=...
   LEADSQUARED_SECRET_KEY=...
   ```
   (+ the optional field names above.)
3. `php artisan config:clear` (on the server as the `www` user).
4. Submit a test form → the row appears in the DB table and the lead in LeadSquared. Check `storage/logs/laravel.log` for `[LeadSquared] lead captured` / `lead rejected` / `request failed` / `skipped (keys not configured)`.

Until the keys are filled the site behaves exactly as before (database only) and logs `skipped (keys not configured)`.

## Notes / limits
- No retry/queue table: a lead that LeadSquared rejects stays only in the database (visible in admin **Appointment Data**) and in the log. A re-sync job can be added later if needed.
- Logs contain the local record id and LeadSquared's lead id/status, not the visitor's personal data (a rejection logs up to 500 chars of LeadSquared's reply).
- Tests: `tests/Feature/Front/LeadSquaredServiceTest.php` (HTTP faked; no DB, no real CRM).

## Status (2026-12-07)
- **Demo:** active. The two end-to-end test submissions (DB rows #24–25 and LeadSquared lead 407307) were **deleted on 2026-12-07**.
- **Field mapping set** on the demo and locally (table above). Verified 2026-12-07: a second test submission updated the same test lead (no duplicate) and LeadSquared shows Program = the course, Notes = preferred date + questions, Landing Page = "Apply Now", Lead Origin = API. Lead Source still unset (owner decision).
- Local `.env` also has keys: a form submitted on localhost now creates a real lead too.
- Production: not deployed.
