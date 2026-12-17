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

    /* ---------- Keranjang penawaran → WhatsApp (Roadmap #41) ---------- */
    var CKEY = 'kompresa_cart_v1';
    var KB = window.KOMPRESA || { base: '' };
    function esc(s) { var d = document.createElement('div'); d.textContent = String(s == null ? '' : s); return d.innerHTML; }
    function cartGet() { try { return JSON.parse(localStorage.getItem(CKEY)) || []; } catch (e) { return []; } }
    function cartSet(v) { try { localStorage.setItem(CKEY, JSON.stringify(v)); } catch (e) { } cartBadge(); }
    function cartBadge() {
        var n = cartGet().reduce(function (s, i) { return s + (i.qty || 1); }, 0);
        $$('.cart-badge').forEach(function (b) { b.textContent = n > 99 ? '99+' : n; b.style.display = n ? 'inline-flex' : 'none'; });
    }
    function toast(msg) {
        var t = document.createElement('div');
        t.className = 'toast'; t.textContent = msg;
        document.body.appendChild(t);
        requestAnimationFrame(function () { t.classList.add('show'); });
        setTimeout(function () { t.classList.remove('show'); setTimeout(function () { t.remove(); }, 350); }, 2200);
    }
    $$('[data-add]').forEach(function (b) {
        b.addEventListener('click', function () {
            var c = cartGet(), sku = b.getAttribute('data-sku'), hit = null;
            for (var i = 0; i < c.length; i++) if (c[i].sku === sku) { hit = c[i]; break; }
            if (hit) hit.qty = (hit.qty || 1) + 1;
            else c.push({ sku: sku, slug: b.getAttribute('data-slug'), name: b.getAttribute('data-name'), img: b.getAttribute('data-img'), qty: 1 });
            cartSet(c);
            toast('✓ ' + (b.getAttribute('data-ok') || 'OK'));
        });
    });
    cartBadge();

    /* Halaman /keranjang — render tabel + pesan WA per kontak (Roadmap #41) */
    var cwrap = $('#cartWrap');
    if (cwrap) {
        var ccontacts = [];
        try { ccontacts = JSON.parse(cwrap.getAttribute('data-contacts')) || []; } catch (e) { }
        function waDigits(v) {
            var d = String(v).replace(/\D/g, '');
            return d.indexOf('62') === 0 ? d : (d.charAt(0) === '0' ? '62' + d.slice(1) : d);
        }
        function renderCart() {
            var items = cartGet(), tbl = $('#cartTable'), wal = $('#cartWaList');
            if (!tbl) return;
            if (!items.length) {
                tbl.innerHTML = '<p class="cart-empty">' + esc(cwrap.getAttribute('data-empty')) + '</p>';
                if (wal) wal.innerHTML = '';
                return;
            }
            var rows = items.map(function (i, ix) {
                return '<tr>' +
                    '<td><img src="' + esc(i.img) + '" width="52" height="52" loading="lazy" alt=""></td>' +
                    '<td><a href="' + KB.base + '/produk/' + esc(i.slug) + '">' + esc(i.name) + '</a></td>' +
                    '<td class="mono">' + esc(i.sku) + '</td>' +
                    '<td><span class="qty"><button type="button" data-q="-1" data-ix="' + ix + '" aria-label="-">−</button><b>' + (i.qty || 1) + '</b><button type="button" data-q="1" data-ix="' + ix + '" aria-label="+">+</button></span></td>' +
                    '<td><button type="button" class="c-del" data-del="' + ix + '" title="✕">✕</button></td>' +
                    '</tr>';
            }).join('');
            tbl.innerHTML = '<div class="ctable-scroll"><table class="ctable"><thead><tr><th></th><th>📦</th><th>SKU</th><th>Qty</th><th></th></tr></thead><tbody>' + rows + '</tbody></table></div>';
            if (wal) {
                wal.innerHTML = ccontacts.map(function (c, i) {
                    return '<a class="btn btn-wa" target="_blank" rel="noopener" data-wa="' + i + '" href="#">💬 ' + esc(c.n) + '</a>';
                }).join('');
                $$('#cartWaList [data-wa]').forEach(function (a) {
                    a.addEventListener('click', function () {
                        var c = ccontacts[+a.getAttribute('data-wa')];
                        var now = cartGet(), note = ($('#cartNote') || {}).value || '';
                        var lang = document.documentElement.lang || 'id';
                        var L = lang.indexOf('en') === 0 ? 1 : (lang.indexOf('zh') === 0 ? 2 : 0);
                        var head = ['Halo KOMPRESA, saya ingin penawaran untuk:', 'Hello KOMPRESA, I would like a quotation for:', '您好 KOMPRESA，我想咨询以下产品：'][L];
                        var ask = ['Mohon harga terbaik & ketersediaannya. Terima kasih!', 'Please advise your best price and availability. Thank you!', '请告知最优惠价格与库存。谢谢！'][L];
                        var noteL = ['Catatan', 'Notes', '备注'][L];
                        var lines = now.map(function (i, ix) { return (ix + 1) + '. ' + i.name + ' (SKU: ' + i.sku + ') × ' + (i.qty || 1); });
                        var msg = head + '\n' + lines.join('\n') + (note ? '\n' + noteL + ': ' + note : '') + '\n\n' + ask;
                        a.href = 'https://wa.me/' + waDigits(c.v) + '?text=' + encodeURIComponent(msg);
                    });
                });
            }
        }
        renderCart();
        $('#cartTable').addEventListener('click', function (e) {
            var b = e.target.closest ? e.target.closest('button') : null;
            if (!b) return;
            var items = cartGet();
            if (b.hasAttribute('data-q')) {
                var ix = +b.getAttribute('data-ix'), d = +b.getAttribute('data-q');
                if (items[ix]) { items[ix].qty = Math.max(1, (items[ix].qty || 1) + d); cartSet(items); renderCart(); }
            } else if (b.hasAttribute('data-del')) {
                items.splice(+b.getAttribute('data-del'), 1);
                cartSet(items); renderCart();
            }
        });
        var cc = $('#cartClear');
        if (cc) cc.addEventListener('click', function () { cartSet([]); renderCart(); });
    }

    /* ---------- Autocomplete pencarian (Roadmap #48) ---------- */
    function initSuggest(input, box) {
        if (!input || !box) return;
        var timer = null, cur = -1;
        function close() { box.hidden = true; box.innerHTML = ''; cur = -1; }
        function render(d) {
            var html = '', n = 0;
            (d.products || []).forEach(function (p) {
                html += '<a class="sg-item" href="' + esc(p.url) + '"><img src="' + esc(p.img) + '" width="34" height="34" loading="lazy" alt=""><span class="sg-txt"><b>' + esc(p.name) + '</b><small>' + esc(p.brand || '') + ' · ' + esc(p.sku) + '</small></span></a>';
                n++;
            });
            (d.categories || []).forEach(function (c) {
                html += '<a class="sg-cat" href="' + esc(c.url) + '">📁 ' + esc(c.name) + '</a>';
                n++;
            });
            box.innerHTML = html;
            box.hidden = n === 0;
            cur = -1;
        }
        input.addEventListener('input', function () {
            clearTimeout(timer);
            var q = input.value.trim();
            if (q.length < 2) { close(); return; }
            timer = setTimeout(function () {
                if (KB.staticSite) {                    /* demo static (GitHub Pages): index JSON lokal */
                    KB.staticSearch(q, render, close);
                    return;
                }
                fetch(KB.base + '/api/search?q=' + encodeURIComponent(q))
                    .then(function (r) { return r.json(); })
                    .then(render).catch(close);
            }, 250);
        });
        input.addEventListener('keydown', function (e) {
            if (box.hidden) return;
            var items = box.querySelectorAll('.sg-item,.sg-cat');
            if (!items.length) return;
            if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                e.preventDefault();
                cur = e.key === 'ArrowDown' ? Math.min(cur + 1, items.length - 1) : Math.max(cur - 1, 0);
                for (var i = 0; i < items.length; i++) items[i].classList.toggle('on', i === cur);
            } else if (e.key === 'Enter' && cur >= 0 && items[cur]) {
                e.preventDefault();
                location.href = items[cur].getAttribute('href');
            } else if (e.key === 'Escape') close();
        });
        document.addEventListener('click', function (e) {
            if (!box.contains(e.target) && e.target !== input) close();
        });
    }
    /* Mode demo static: muat index pencarian lokal sekali (Roadmap #48) */
    if (KB.staticSite && !KB.staticSearch) {
        fetch(KB.base + '/assets/search-index.json')
            .then(function (r) { return r.json(); })
            .then(function (ix) {
                KB.staticSearch = function (q, render, close) {
                    var s = q.toLowerCase(), lg = KB.lang || 'id', out = [], cats = [];
                    ix.products.forEach(function (p) {
                        if (out.length < 6 && (p.n_id + ' ' + p.n_en + ' ' + p.n_zh + ' ' + (p.sku || '')).toLowerCase().indexOf(s) >= 0)
                            out.push({ name: p['n_' + lg] || p.n_id, url: KB.base + '/produk/' + p.slug + '.html', img: p.img, brand: p.brand, sku: p.sku });
                    });
                    ix.categories.forEach(function (c) {
                        if (cats.length < 2 && (c.n_id + ' ' + (c.n_en || '')).toLowerCase().indexOf(s) >= 0)
                            cats.push({ name: c['n_' + lg] || c.n_id, url: KB.base + '/kategori/' + c.slug + '.html' });
                    });
                    render({ products: out, categories: cats });
                };
            }).catch(function () {});
    }

    initSuggest($('#dq'), $('#suggest'));
    $$('.m-search').forEach(function (f) {
        var inp = f.querySelector('input[name="q"]');
        if (inp) {
            var sbox = document.createElement('div');
            sbox.className = 'suggest';
            f.appendChild(sbox);
            initSuggest(inp, sbox);
        }
    });
})();
