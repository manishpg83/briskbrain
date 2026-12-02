/* ==========================================================================
   BriskBrain — Site-wide interactions (every frontend page)
   ========================================================================== */
(function () {
    'use strict';

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    /* ---------------- Sticky header without layout jump ----------------
       common.js switches .main-header to position:fixed after 100px of scroll,
       which pulls it out of the flow. Reserving the header height keeps the
       page from jumping. */
    var header = document.querySelector('header');
    var nav = header && header.querySelector('.main-header');

    function reserveHeader() {
        if (!header || !nav || nav.classList.contains('fixed-header')) return;
        header.style.minHeight = '';
        header.style.minHeight = header.offsetHeight + 'px';
    }

    window.addEventListener('load', reserveHeader);
    window.addEventListener('resize', reserveHeader);

    /* ---------------- Smooth scrolling (Lenis, desktop only) ---------------- */
    if (window.Lenis && finePointer && !reduceMotion) {
        var lenis = new window.Lenis({ duration: 1.1, smoothWheel: true });

        (function raf(time) {
            lenis.raf(time);
            requestAnimationFrame(raf);
        })(performance.now());

        // custom.js animates html/body for these; route them through Lenis instead
        document.addEventListener('click', function (e) {
            var link = e.target.closest('.scroll-top, .scroll-link');
            if (!link) return;
            var hash = link.classList.contains('scroll-link') ? link.hash : '';
            var target = hash ? document.querySelector(hash) : 0;
            if (hash && !target) return;
            e.preventDefault();
            e.stopImmediatePropagation();
            lenis.scrollTo(target, { offset: hash && nav ? -nav.offsetHeight : 0 });
        }, true);

        // Let the modal scroll natively while it is open
        if (window.jQuery) {
            window.jQuery(document)
                .on('show.bs.modal', function () { lenis.stop(); })
                .on('hidden.bs.modal', function () { lenis.start(); });
        }
    }
})();
