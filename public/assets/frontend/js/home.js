/* ==========================================================================
   BriskBrain — Homepage interactions (visual only)
   Existing plugins (Owl, counterUp, Magnific Popup, Bootstrap modal) are
   still initialised by custom.js; this file only adds presentation.
   ========================================================================== */
(function () {
    'use strict';

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    /* ---------------- Hero intro (synced with the page preloader) ---------------- */
    var hero = document.getElementById('bb-hero');
    var heroStarted = false;

    function startHero() {
        if (heroStarted || !hero) return;
        heroStarted = true;
        hero.classList.add('is-ready');
    }

    if (document.readyState === 'complete') {
        startHero();
    } else {
        window.addEventListener('load', function () {
            setTimeout(startHero, reduceMotion ? 0 : 250);
        });
        // Never keep the hero hidden if some asset is slow to load
        setTimeout(startHero, 2500);
    }

    /* ---------------- Scroll reveal ---------------- */
    var revealEls = document.querySelectorAll('.bb-home [data-reveal]');

    function settle(el) {
        var index = parseInt(getComputedStyle(el).getPropertyValue('--i'), 10) || 0;
        setTimeout(function () {
            el.classList.add('is-settled');
        }, reduceMotion ? 0 : 1000 + index * 90);
    }

    function reveal(el) {
        el.classList.add('is-in');
        settle(el);
        if (el.classList.contains('bb-skill')) countUp(el.querySelector('[data-count]'));
    }

    if ('IntersectionObserver' in window && !reduceMotion) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    reveal(entry.target);
                    io.unobserve(entry.target);
                }
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });

        revealEls.forEach(function (el) { io.observe(el); });
    } else {
        revealEls.forEach(function (el) {
            el.classList.add('is-in', 'is-settled');
        });
    }

    /* ---------------- Expertise percentage count-up ---------------- */
    function countUp(el) {
        if (!el || reduceMotion) return;
        var target = parseInt(el.getAttribute('data-count'), 10) || 0;
        var duration = 1600;
        var start = null;

        function frame(ts) {
            if (start === null) start = ts;
            var progress = Math.min((ts - start) / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.round(target * eased) + '%';
            if (progress < 1) requestAnimationFrame(frame);
        }

        el.textContent = '0%';
        setTimeout(function () { requestAnimationFrame(frame); }, 200);
    }

    /* ---------------- Hero illustration rotator ---------------- */
    var stage = document.querySelector('[data-stage]');

    if (stage) {
        var slides = stage.querySelectorAll('.bb-slide');
        var buttons = stage.querySelectorAll('.bb-stage__pager button');
        var caption = stage.querySelector('.bb-stage__caption');
        var captionEyebrow = stage.querySelector('[data-caption-eyebrow]');
        var captionTitle = stage.querySelector('[data-caption-title]');
        var current = 0;

        var show = function (index) {
            if (index === current) return;
            slides[current].classList.remove('is-active');
            buttons[current].classList.remove('is-active');
            current = (index + slides.length) % slides.length;
            slides[current].classList.add('is-active');
            buttons[current].classList.add('is-active');

            caption.classList.add('is-swapping');
            setTimeout(function () {
                captionEyebrow.textContent = slides[current].getAttribute('data-eyebrow');
                captionTitle.textContent = slides[current].getAttribute('data-title');
                caption.classList.remove('is-swapping');
            }, reduceMotion ? 0 : 300);
        };

        buttons.forEach(function (button, index) {
            button.addEventListener('click', function () { show(index); });
            // The active progress bar drives autoplay; under reduced motion it never runs
            button.querySelector('span').addEventListener('animationend', function () {
                if (button.classList.contains('is-active')) show(current + 1);
            });
        });

        // Pause autoplay while keyboard focus is inside the stage
        stage.addEventListener('focusin', function () { stage.classList.add('is-paused'); });
        stage.addEventListener('focusout', function () { stage.classList.remove('is-paused'); });
    }

    /* ---------------- Pointer effects (desktop only) ---------------- */
    if (finePointer && !reduceMotion) {
        document.querySelectorAll('.bb-card').forEach(function (card) {
            card.addEventListener('pointermove', function (e) {
                var rect = card.getBoundingClientRect();
                card.style.setProperty('--mx', (e.clientX - rect.left) + 'px');
                card.style.setProperty('--my', (e.clientY - rect.top) + 'px');
            });
        });

        var parallax = document.querySelector('[data-parallax]');
        if (hero && parallax) {
            var ticking = false;
            hero.addEventListener('pointermove', function (e) {
                if (ticking) return;
                ticking = true;
                requestAnimationFrame(function () {
                    var rect = hero.getBoundingClientRect();
                    var x = (e.clientX - rect.left) / rect.width - 0.5;
                    var y = (e.clientY - rect.top) / rect.height - 0.5;
                    parallax.style.setProperty('--px', (x * -14).toFixed(1) + 'px');
                    parallax.style.setProperty('--py', (y * -10).toFixed(1) + 'px');
                    ticking = false;
                });
            });
            hero.addEventListener('pointerleave', function () {
                parallax.style.setProperty('--px', '0px');
                parallax.style.setProperty('--py', '0px');
            });
        }
    }

    /* ---------------- Reduced motion: stop testimonial autoplay ---------------- */
    if (reduceMotion) {
        window.addEventListener('load', function () {
            // custom.js initialises Owl on the same load event; run after it
            setTimeout(function () {
                if (window.jQuery) window.jQuery('.carousel1 .owl-carousel').trigger('stop.owl.autoplay');
            }, 0);
        });
    }

})();
