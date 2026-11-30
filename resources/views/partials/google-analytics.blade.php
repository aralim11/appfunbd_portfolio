<!-- Google tag (gtag.js), loaded after first interaction or shortly after page load so it stays off the critical path -->
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-LL1GE9X79Y');

  (function () {
    var loaded = false;
    var events = ['scroll', 'mousemove', 'touchstart', 'keydown', 'click'];
    function loadGtag() {
      if (loaded) return;
      loaded = true;
      events.forEach(function (e) { window.removeEventListener(e, loadGtag, { passive: true }); });
      var s = document.createElement('script');
      s.async = true;
      s.src = 'https://www.googletagmanager.com/gtag/js?id=G-LL1GE9X79Y';
      document.head.appendChild(s);
    }
    events.forEach(function (e) { window.addEventListener(e, loadGtag, { once: true, passive: true }); });
    window.addEventListener('load', function () { setTimeout(loadGtag, 6000); });
  })();
</script>
