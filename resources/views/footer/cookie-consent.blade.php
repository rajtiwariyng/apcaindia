{{-- Cookie banner. Tracking tags (config/tracking.php) load only after "Accept". --}}
<div class="cc-banner" id="ccBanner" role="region" aria-label="Cookie consent" hidden>
  <p>We use essential cookies to run this website. With your permission we also use analytics and advertising cookies.
    <a href="{{url('/')}}/privacy-policy#cookies">Privacy Policy</a></p>
  <div class="cc-actions">
    <button type="button" class="cc-btn" data-cc="rejected">Reject</button>
    <button type="button" class="cc-btn" data-cc="accepted">Accept</button>
  </div>
</div>
<style>
  .cc-banner { position: fixed; left: 16px; right: 16px; bottom: 16px; z-index: 100000; max-width: 760px; margin: 0 auto; padding: 16px 20px; display: flex; flex-wrap: wrap; align-items: center; gap: 12px 20px; background: #fff; color: #222; border-top: 4px solid #ff671d; border-radius: 8px; box-shadow: 0 6px 28px rgba(0, 0, 0, .25); }
  .cc-banner[hidden], body.modal-open .cc-banner { display: none; }
  .cc-banner p { flex: 1 1 320px; margin: 0; font-size: 14px; line-height: 1.5; }
  .cc-banner a { color: #111f90; text-decoration: underline; }
  .cc-actions { display: flex; gap: 10px; margin-left: auto; }
  .cc-btn { min-width: 100px; padding: 9px 18px; font-size: 14px; border: 1px solid #111f90; border-radius: 4px; background: #fff; color: #111f90; cursor: pointer; }
  .cc-btn:hover, .cc-btn:focus { background: #111f90; color: #fff; }
</style>
<script>
  (function () {
    var tags = @json(config('tracking'));
    var banner = document.getElementById('ccBanner');
    var saved = (document.cookie.match(/(?:^|; )apca_consent=(accepted|rejected)/) || [])[1];

    function addScript(src) {
      var s = document.createElement('script');
      s.async = true;
      s.src = src;
      document.head.appendChild(s);
    }

    function loadTags() {
      window.dataLayer = window.dataLayer || [];
      if (tags.gtm_id) {
        window.dataLayer.push({ 'gtm.start': Date.now(), event: 'gtm.js' });
        addScript('https://www.googletagmanager.com/gtm.js?id=' + encodeURIComponent(tags.gtm_id));
      }
      if (tags.google_ads_id) {
        window.gtag = function () { window.dataLayer.push(arguments); };
        window.gtag('js', new Date());
        window.gtag('config', tags.google_ads_id);
        addScript('https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(tags.google_ads_id));
      }
      if (tags.meta_pixel_id) {
        var fbq = window.fbq = function () {
          fbq.callMethod ? fbq.callMethod.apply(fbq, arguments) : fbq.queue.push(arguments);
        };
        window._fbq = fbq;
        fbq.push = fbq;
        fbq.loaded = true;
        fbq.version = '2.0';
        fbq.queue = [];
        addScript('https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', tags.meta_pixel_id);
        fbq('track', 'PageView');
      }
    }

    if (saved === 'accepted') { loadTags(); }
    if (!saved) { banner.hidden = false; }

    banner.addEventListener('click', function (e) {
      var choice = e.target.getAttribute('data-cc');
      if (!choice) { return; }
      document.cookie = 'apca_consent=' + choice + '; Max-Age=' + (180 * 24 * 60 * 60) + '; Path=/; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
      banner.hidden = true;
      if (choice === 'accepted' && saved !== 'accepted') { loadTags(); }
      // Tags that are already running only stop on a fresh page.
      if (choice === 'rejected' && saved === 'accepted') { location.reload(); }
      saved = choice;
    });

    // "Cookie settings" link in the footer.
    document.querySelectorAll('[data-cc-open]').forEach(function (link) {
      link.addEventListener('click', function (e) { e.preventDefault(); banner.hidden = false; });
    });
  })();
</script>
