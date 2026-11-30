<?php $homeUrl = $homeUrl ?? url('/'); ?>
<header class="site-header">
    <div class="container nav-inner">
        <a href="{{ $homeUrl }}" class="brand-mark" aria-label="AppFunBD home">
            <span class="logo">AF</span>
            <span class="brand-name">AppFunBD</span>
        </a>
        <button type="button" class="nav-toggle" aria-controls="site-nav" aria-expanded="false" aria-label="Open menu">
            <span class="nav-toggle-bar"></span>
            <span class="nav-toggle-bar"></span>
            <span class="nav-toggle-bar"></span>
        </button>
        <nav class="site-nav" id="site-nav" aria-label="Primary">
            <a href="{{ $homeUrl }}#services">Services</a>
            <a href="{{ $homeUrl }}#products">Products</a>
            <a href="{{ $homeUrl }}#work-samples">Work Samples</a>
            <a href="{{ $homeUrl }}#tech-stack">Tech Stack</a>
            <a href="{{ $homeUrl }}#contact">Contact</a>
            <a href="{{ route('portfolio.index') }}" class="nav-cta">Full Portfolio</a>
        </nav>
    </div>
</header>
<script>
(function () {
    var header = document.currentScript.previousElementSibling;
    var toggle = header.querySelector('.nav-toggle');
    var nav = header.querySelector('.site-nav');
    var mq = window.matchMedia('(max-width: 900px)');

    function setOpen(open) {
        header.classList.toggle('nav-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    }

    toggle.addEventListener('click', function () {
        setOpen(!header.classList.contains('nav-open'));
    });
    nav.addEventListener('click', function (e) {
        if (e.target.closest('a')) setOpen(false);
    });
    document.addEventListener('click', function (e) {
        if (header.classList.contains('nav-open') && !header.contains(e.target)) setOpen(false);
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && header.classList.contains('nav-open')) {
            setOpen(false);
            toggle.focus();
        }
    });
    (mq.addEventListener ? mq.addEventListener.bind(mq, 'change') : mq.addListener.bind(mq))(function (e) {
        if (!e.matches) setOpen(false);
    });
})();
</script>
