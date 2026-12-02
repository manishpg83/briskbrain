/* ==========================================================================
   BriskBrain — Homepage layout interactions (index only)
   Particle field + scroll parallax in the hero, and the tabbed portfolio
   showcase. Reveal, counters and the hero slider stay in home.js / custom.js.
   ========================================================================== */
(function () {
    'use strict';

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var hero = document.getElementById('bb-hero');

    /* ---------------- Hero particle field ---------------- */
    var canvas = document.querySelector('[data-particles]');

    if (canvas && canvas.getContext && !reduceMotion) {
        var ctx = canvas.getContext('2d');
        var colors = ['242, 145, 9', '22, 23, 47', '194, 90, 0'];
        var particles = [];
        var pointer = { x: -9999, y: -9999 };
        var width = 0;
        var height = 0;
        var running = false;
        var rafId = 0;
        var visible = true;
        var linkDist = 130;

        var resize = function () {
            var dpr = Math.min(window.devicePixelRatio || 1, 2);
            width = canvas.offsetWidth;
            height = canvas.offsetHeight;
            canvas.width = width * dpr;
            canvas.height = height * dpr;
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

            var count = Math.round(Math.min(70, Math.max(24, (width * height) / 22000)));
            particles = [];
            for (var i = 0; i < count; i++) {
                particles.push({
                    x: Math.random() * width,
                    y: Math.random() * height,
                    vx: (Math.random() - 0.5) * 0.35,
                    vy: (Math.random() - 0.5) * 0.35,
                    r: Math.random() * 1.8 + 1.2,
                    c: colors[i % colors.length]
                });
            }
        };

        var frame = function () {
            if (!running) return;
            ctx.clearRect(0, 0, width, height);

            for (var i = 0; i < particles.length; i++) {
                var p = particles[i];

                // Gentle push away from the cursor
                var dx = p.x - pointer.x;
                var dy = p.y - pointer.y;
                var d2 = dx * dx + dy * dy;
                if (d2 < 14400) {
                    var force = (1 - Math.sqrt(d2) / 120) * 0.6;
                    p.x += (dx / 120) * force;
                    p.y += (dy / 120) * force;
                }

                p.x += p.vx;
                p.y += p.vy;
                if (p.x < 0 || p.x > width) p.vx *= -1;
                if (p.y < 0 || p.y > height) p.vy *= -1;

                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                ctx.fillStyle = 'rgba(' + p.c + ', 0.35)';
                ctx.fill();

                for (var j = i + 1; j < particles.length; j++) {
                    var q = particles[j];
                    var lx = p.x - q.x;
                    var ly = p.y - q.y;
                    var dist = Math.sqrt(lx * lx + ly * ly);
                    if (dist < linkDist) {
                        ctx.beginPath();
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(q.x, q.y);
                        ctx.strokeStyle = 'rgba(' + p.c + ', ' + (0.16 * (1 - dist / linkDist)).toFixed(3) + ')';
                        ctx.lineWidth = 1;
                        ctx.stroke();
                    }
                }
            }

            rafId = requestAnimationFrame(frame);
        };

        var setRunning = function () {
            var shouldRun = visible && !document.hidden;
            if (shouldRun && !running) {
                running = true;
                rafId = requestAnimationFrame(frame);
            } else if (!shouldRun && running) {
                running = false;
                cancelAnimationFrame(rafId);
            }
        };

        resize();

        var resizeTimer;
        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(resize, 200);
        });

        hero.addEventListener('pointermove', function (e) {
            var rect = canvas.getBoundingClientRect();
            pointer.x = e.clientX - rect.left;
            pointer.y = e.clientY - rect.top;
        });
        hero.addEventListener('pointerleave', function () {
            pointer.x = pointer.y = -9999;
        });

        // Only animate while the hero is on screen and the tab is visible
        if ('IntersectionObserver' in window) {
            new IntersectionObserver(function (entries) {
                visible = entries[0].isIntersecting;
                setRunning();
            }).observe(hero);
        }
        document.addEventListener('visibilitychange', setRunning);
        setRunning();
    }

    /* ---------------- Scroll parallax for decorative shapes ---------------- */
    var shapes = document.querySelectorAll('.bb-landing [data-depth]');

    if (shapes.length && !reduceMotion) {
        var ticking = false;

        var update = function () {
            var y = window.pageYOffset;
            // Shapes live in the hero, so stop once it has scrolled away
            if (y < window.innerHeight * 1.2) {
                shapes.forEach(function (shape) {
                    var depth = parseFloat(shape.getAttribute('data-depth')) || 0;
                    shape.style.setProperty('--sy', (y * depth).toFixed(1) + 'px');
                });
            }
            ticking = false;
        };

        window.addEventListener('scroll', function () {
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(update);
            }
        }, { passive: true });
    }

    /* ---------------- Portfolio showcase tabs ---------------- */
    var showcase = document.querySelector('[data-showcase]');

    if (showcase) {
        var tabs = showcase.querySelectorAll('[role="tab"]');
        var panels = showcase.querySelectorAll('[role="tabpanel"]');
        var active = 0;

        var select = function (index, focus) {
            index = (index + tabs.length) % tabs.length;
            if (index === active) return;

            tabs[active].classList.remove('is-active');
            tabs[active].setAttribute('aria-selected', 'false');
            tabs[active].setAttribute('tabindex', '-1');
            panels[active].classList.remove('is-active');

            active = index;
            tabs[active].classList.add('is-active');
            tabs[active].setAttribute('aria-selected', 'true');
            tabs[active].setAttribute('tabindex', '0');
            panels[active].classList.add('is-active');
            if (focus) tabs[active].focus();
        };

        tabs.forEach(function (tab, index) {
            tab.addEventListener('click', function () { select(index); });

            tab.addEventListener('keydown', function (e) {
                var key = e.key;
                if (key === 'ArrowRight' || key === 'ArrowDown') select(active + 1, true);
                else if (key === 'ArrowLeft' || key === 'ArrowUp') select(active - 1, true);
                else if (key === 'Home') select(0, true);
                else if (key === 'End') select(tabs.length - 1, true);
                else return;
                e.preventDefault();
            });

            // The active progress bar drives autoplay; under reduced motion it never runs
            tab.querySelector('.bb-showcase__bar span').addEventListener('animationend', function () {
                if (tab.classList.contains('is-active')) select(active + 1);
            });
        });

        showcase.addEventListener('focusin', function () { showcase.classList.add('is-paused'); });
        showcase.addEventListener('focusout', function () { showcase.classList.remove('is-paused'); });

        // Start the progress bars only once the showcase is actually being looked at
        if (!reduceMotion && 'IntersectionObserver' in window) {
            new IntersectionObserver(function (entries) {
                showcase.classList.toggle('is-running', entries[0].isIntersecting);
            }, { threshold: 0.35 }).observe(showcase);
        }
    }

})();
