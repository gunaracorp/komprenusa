/* ═══════════════════════════════════════════════════════════════
   KOMPRESA CMS — Animasi & Interaksi (vanilla, ~7KB)
   Scroll-reveal (IntersectionObserver) · partikel canvas · counter
   · word rotator · tilt 3D · scroll progress · burger · header
   Semua hormat prefers-reduced-motion. Tanpa dependensi.
   ═══════════════════════════════════════════════════════════════ */
(function () {
    'use strict';
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var $ = function (s, c) { return (c || document).querySelector(s); };
    var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

    /* ---------- Scroll progress + header + to-top ---------- */
    var progress = $('#scrollProgress'), header = $('#siteHeader'), toTop = $('#toTop');
    var onScroll = function () {
        var h = document.documentElement;
        var sc = h.scrollTop || document.body.scrollTop;
        var max = (h.scrollHeight - h.clientHeight) || 1;
        if (progress) progress.style.width = (sc / max * 100) + '%';
        if (header) header.classList.toggle('scrolled', sc > 8);
        if (toTop) toTop.classList.toggle('show', sc > 600);
    };
    document.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    if (toTop) toTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' }); });

    /* ---------- Burger mobile ---------- */
    var burger = $('#burger'), mnav = $('#mobileNav');
    if (burger && mnav) {
        burger.addEventListener('click', function () {
            var open = mnav.classList.toggle('open');
            burger.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    /* ---------- Reveal on scroll ---------- */
    var reveals = $$('.reveal');
    if (reduced || !('IntersectionObserver' in window)) {
        reveals.forEach(function (el) { el.classList.add('in'); });
    } else {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        reveals.forEach(function (el) { io.observe(el); });
    }

    /* ---------- Animated counters ---------- */
    var counters = $$('.counter');
    var animateCount = function (el) {
        var target = parseInt(el.dataset.count || '0', 10);
        var plain = el.dataset.plain; // tahun: tampil apa adanya
        if (plain || reduced || target > 100000) { el.textContent = target.toLocaleString('id-ID'); return; }
        var dur = 1600, start = null;
        var step = function (ts) {
            if (!start) start = ts;
            var p = Math.min(1, (ts - start) / dur);
            var eased = 1 - Math.pow(1 - p, 3);
            el.textContent = Math.round(target * eased).toLocaleString('id-ID');
            if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    };
    if ('IntersectionObserver' in window && !reduced) {
        var cio = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) { animateCount(en.target); cio.unobserve(en.target); }
            });
        }, { threshold: 0.4 });
        counters.forEach(function (el) { cio.observe(el); });
    } else {
        counters.forEach(animateCount);
    }

    /* ---------- Word rotator (typing effect) ---------- */
    var rotator = $('#wordRotator');
    if (rotator && !reduced) {
        var words = (rotator.dataset.words || '').split('|').filter(Boolean);
        if (words.length > 1) {
            var span = $('.word-anim', rotator);
            var wi = 0, ci = 0, deleting = false;
            var tick = function () {
                var word = words[wi];
                ci += deleting ? -1 : 1;
                span.textContent = word.substring(0, ci);
                var delay = deleting ? 34 : 78;
                if (!deleting && ci === word.length) { delay = 1800; deleting = true; }
                else if (deleting && ci === 0) { deleting = false; wi = (wi + 1) % words.length; delay = 380; }
                setTimeout(tick, delay);
            };
            setTimeout(tick, 900);
        }
    }

    /* ---------- 3D tilt cards ---------- */
    var canHover = window.matchMedia('(hover:hover) and (pointer:fine)').matches;
    if (canHover && !reduced) {
        $$('.tilt').forEach(function (card) {
            var max = parseFloat(card.dataset.tiltMax || '4');
            card.addEventListener('mousemove', function (ev) {
                var r = card.getBoundingClientRect();
                var x = (ev.clientX - r.left) / r.width - 0.5;
                var y = (ev.clientY - r.top) / r.height - 0.5;
                card.style.transform = 'perspective(900px) rotateY(' + (x * max) + 'deg) rotateX(' + (-y * max) + 'deg) translateY(-4px)';
            });
            card.addEventListener('mouseleave', function () { card.style.transform = ''; });
        });
        /* magnetic buttons */
        $$('.magnetic').forEach(function (b) {
            b.addEventListener('mousemove', function (ev) {
                var r = b.getBoundingClientRect();
                b.style.transform = 'translate(' + ((ev.clientX - r.left - r.width / 2) * 0.15) + 'px,' + ((ev.clientY - r.top - r.height / 2) * 0.22) + 'px)';
            });
            b.addEventListener('mouseleave', function () { b.style.transform = ''; });
        });
    }

    /* ---------- Hero particle canvas (energi pendinginan) ---------- */
    var canvas = $('#particleCanvas');
    if (canvas && !reduced && canvas.getContext) {
        var ctx = canvas.getContext('2d');
        var parts = [], W = 0, H = 0, running = true;
        var resize = function () {
            W = canvas.width = canvas.offsetWidth;
            H = canvas.height = canvas.offsetHeight;
        };
        resize();
        window.addEventListener('resize', resize);
        var init = function () {
            parts = [];
            var n = Math.min(70, Math.floor(W / 16));
            for (var i = 0; i < n; i++) {
                parts.push({
                    x: Math.random() * W, y: Math.random() * H,
                    vx: (Math.random() - .5) * .35, vy: -0.15 - Math.random() * .4,
                    r: 1 + Math.random() * 2.2, a: .12 + Math.random() * .3,
                    hue: Math.random() < .7 ? '49,208,232' : '47,212,122'
                });
            }
        };
        init();
        var frame = function () {
            if (!running) return;
            ctx.clearRect(0, 0, W, H);
            for (var i = 0; i < parts.length; i++) {
                var p = parts[i];
                p.x += p.vx; p.y += p.vy;
                if (p.y < -10) { p.y = H + 10; p.x = Math.random() * W; }
                if (p.x < -10) p.x = W + 10; else if (p.x > W + 10) p.x = -10;
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                ctx.fillStyle = 'rgba(' + p.hue + ',' + p.a + ')';
                ctx.fill();
                /* garis koneksi dekat */
                for (var j = i + 1; j < parts.length; j++) {
                    var q = parts[j], dx = p.x - q.x, dy = p.y - q.y;
                    var d2 = dx * dx + dy * dy;
                    if (d2 < 9000) {
                        ctx.beginPath();
                        ctx.moveTo(p.x, p.y); ctx.lineTo(q.x, q.y);
                        ctx.strokeStyle = 'rgba(49,208,232,' + (0.09 * (1 - d2 / 9000)) + ')';
                        ctx.lineWidth = 1;
                        ctx.stroke();
                    }
                }
            }
            requestAnimationFrame(frame);
        };
        document.addEventListener('visibilitychange', function () {
            var was = running;
            running = !document.hidden;
            if (running && !was) requestAnimationFrame(frame);
        });
        requestAnimationFrame(frame);
    }

    /* ---------- FAQ smooth (details animation via grid) ---------- */
    $$('.faq-item').forEach(function (d) {
        d.addEventListener('toggle', function () {
            if (d.open) $$('.faq-item').forEach(function (o) { if (o !== d) o.open = false; });
        });
    });

    /* ---------- Contact form: disable tombol saat submit ---------- */
    var cf = $('#contactForm');
    if (cf) cf.addEventListener('submit', function () {
        var b = $('#sendBtn');
        if (b) { b.disabled = true; b.style.opacity = '.7'; }
    });
})();
