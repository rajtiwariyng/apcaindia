<?php

/*
|--------------------------------------------------------------------------
| Tracking tags
|--------------------------------------------------------------------------
| Loaded in the browser only after the visitor accepts the cookie banner
| (resources/views/footer/cookie-consent.blade.php). Empty = not loaded.
| If the Google Ads tag or the Meta Pixel is already set up inside the GTM
| container, leave that ID empty here or it will be counted twice.
*/

return [
    'gtm_id' => env('GTM_ID', ''),               // GTM-XXXXXXX
    'google_ads_id' => env('GOOGLE_ADS_ID', ''), // AW-XXXXXXXXX
    'meta_pixel_id' => env('META_PIXEL_ID', ''),
];
