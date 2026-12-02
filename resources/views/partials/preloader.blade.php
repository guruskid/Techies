{{-- First-visit preloader. Skipped for reduced motion and on repeat visits in the same session. --}}
<div id="site-preloader" role="status" aria-label="Loading Meet with the Techies">
  <div class="site-preloader__inner">
    <svg class="site-preloader__mark" viewBox="0 0 48 48" aria-hidden="true" focusable="false">
      <rect width="48" height="48" rx="12" fill="#172b43"/>
      <path d="M13 33V15l11 9 11-9v18" fill="none" stroke="#ffffff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <p class="site-preloader__label">Meet with the Techies</p>
    <span class="site-preloader__bar" aria-hidden="true"><span></span></span>
  </div>
  <noscript><style>#site-preloader{display:none!important}</style></noscript>
</div>
<script>
  (function () {
    var preloader = document.getElementById('site-preloader');

    if (!preloader) {
      return;
    }

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (reduceMotion || sessionStorage.getItem('mwtt-preloaded') === '1') {
      preloader.remove();
      return;
    }

    var started = Date.now();
    var finished = false;

    var finish = function () {
      if (finished) {
        return;
      }

      finished = true;
      var elapsed = Date.now() - started;
      var remaining = Math.max(0, 550 - elapsed);

      window.setTimeout(function () {
        preloader.classList.add('site-preloader--done');
        sessionStorage.setItem('mwtt-preloaded', '1');
        window.setTimeout(function () {
          preloader.remove();
        }, 500);
      }, remaining);
    };

    window.addEventListener('load', finish);
    window.setTimeout(finish, 3000);
  }());
</script>
