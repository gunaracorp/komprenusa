/* KOMPRESA CMS — Konsol Admin v1.24.0 «KASUARI EMAS»
 * =====================================================
 * Perilaku kerangka admin yang diadopsi dari AdminLTE 4 (treeview, sidebar-mini,
 * sidebar-search, card-tools, toasts, control-sidebar, color-mode Light/Dark/Auto,
 * fullscreen) dan Gentelella v4 (⌘K palette, rail mode, kanban, switch, kekuatan
 * sandi, sortir tabel). Vanilla JS — tanpa jQuery, tanpa CDN.
 *
 * Prinsip: PROGRESSIVE ENHANCEMENT. Tanpa JS semua konten tetap terlihat, semua
 * tautan & form tetap jalan. Setiap fitur dibungkus store(): satu fitur gagal
 * TIDAK boleh mematikan fitur lain (pelajaran insiden blank v1.21.x). */
(function () {
    'use strict';

    var doc = document, root = doc.documentElement;
    var win = window;

    /* ---------- util ---------- */
    function store(fn) {
        try { fn(); } catch (e) { try { if (win.console && console.error) { console.error('[admin.js]', e); } } catch (e2) {} }
    }
    var LS = {
        get: function (k, d) { try { var v = localStorage.getItem(k); return v === null || v === undefined ? d : v; } catch (e) { return d; } },
        set: function (k, v) { try { localStorage.setItem(k, v); } catch (e) {} },
        del: function (k) { try { localStorage.removeItem(k); } catch (e) {} }
    };
    function $(sel, el) { return (el || doc).querySelector(sel); }
    function $$(sel, el) { return Array.prototype.slice.call((el || doc).querySelectorAll(sel)); }
    function esc(s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }
    function num(s) { var n = parseFloat(String(s).replace(/[^\d.\-]/g, '')); return isNaN(n) ? null : n; }
    function onReady(fn) { if (doc.readyState === 'loading') { doc.addEventListener('DOMContentLoaded', fn); } else { fn(); } }

    var DATA = {};
    try { var dEl = $('#kaData'); DATA = dEl ? (JSON.parse(dEl.textContent) || {}) : {}; } catch (e) { DATA = {}; }

    var KA = win.KA = win.KA || {};

    var ICON = {
        minus: '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14"/></svg>',
        plus: '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>',
        max: '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 4H4v5M15 4h5v5M9 20H4v-5M15 20h5v-5"/></svg>',
        x: '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>',
        search: '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M16.5 16.5 21 21"/></svg>',
        chevron: '<svg class="ic nav-caret" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>',
        check: '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>',
        alert: '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 2.5 20h19L12 3z"/><path d="M12 10v4M12 17h.01"/></svg>',
        box: '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="m21 8-9-5-9 5v8l9 5 9-5V8z"/><path d="m3 8 9 5 9-5"/><path d="M12 13v8"/></svg>',
        bolt: '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M13 2 4.5 13.5H11L10 22l8.5-11.5H12L13 2z"/></svg>'
    };

    /* ═══ 1. TEMA Light / Dark / Auto (AdminLTE v4 color-mode) ═══ */
    var mq = win.matchMedia ? win.matchMedia('(prefers-color-scheme: dark) : null') : null;
    function resolveTheme(mode) {
        if (mode === 'auto') { return (mq && mq.matches) ? 'dark' : 'light'; }
        return mode === 'dark' ? 'dark' : 'light';
    }
    var THEME_LABEL = { light: 'Tema terang', dark: 'Tema gelap', auto: 'Tema otomatis (ikut sistem)' };
    function paintTheme(mode, save) {
        if (!THEME_LABEL.hasOwnProperty(mode)) { mode = 'light'; }
        root.setAttribute('data-theme', resolveTheme(mode));
        root.setAttribute('data-theme-mode', mode);
        if (save) { LS.set('kompresaTheme', mode); }
        var ico = $('#themeIco');
        if (ico) { ico.textContent = mode === 'dark' ? '🌙' : (mode === 'auto' ? '◐' : '☀️'); }
        var tg = $('#themeToggle');
        if (tg) {
            var next = mode === 'light' ? 'dark' : (mode === 'dark' ? 'auto' : 'light');
            tg.setAttribute('aria-label', THEME_LABEL[mode] + ' — klik ke ' + THEME_LABEL[next]);
            tg.setAttribute('title', THEME_LABEL[mode] + ' · klik ganti');
        }
        $$('.seg[data-seg="theme"] button').forEach(function (b) {
            var on = b.getAttribute('data-value') === mode;
            b.classList.toggle('on', on);
            b.setAttribute('aria-pressed', on ? 'true' : 'false');
        });
    }
    KA.setTheme = function (mode, save) { paintTheme(mode, save !== false); };
    store(function () {
        var mode = LS.get('kompresaTheme', 'light');
        if (!THEME_LABEL.hasOwnProperty(mode)) { mode = 'light'; }
        paintTheme(mode, false);
        if (mq) {
            var onMq = function () { if (root.getAttribute('data-theme-mode') === 'auto') { paintTheme('auto', false); } };
            if (mq.addEventListener) { mq.addEventListener('change', onMq); } else if (mq.addListener) { mq.addListener(onMq); }
        }
        var tg = $('#themeToggle');
        if (tg) {
            tg.addEventListener('click', function () {
                var cur = root.getAttribute('data-theme-mode') || 'light';
                paintTheme(cur === 'light' ? 'dark' : (cur === 'dark' ? 'auto' : 'light'), true);
            });
        }
        doc.addEventListener('click', function (ev) {
            var b = ev.target.closest('.seg[data-seg="theme"] button');
            if (b) { paintTheme(b.getAttribute('data-value'), true); }
        });
    });

    /* ═══ 2. WARNA AKSEN (Gentelella theme generator) ═══ */
    var ACCENTS = ['ungu', 'biru', 'teal', 'hijau', 'oranye', 'merah', 'mawar', 'sian'];
    function paintAccent(name, save) {
        if (ACCENTS.indexOf(name) === -1) { name = 'ungu'; }
        if (name === 'ungu') { root.removeAttribute('data-accent'); } else { root.setAttribute('data-accent', name); }
        if (save) { LS.set('kompresaAccent', name); }
        $$('.sw[data-accent]').forEach(function (s) {
            var on = s.getAttribute('data-accent') === name;
            s.classList.toggle('on', on);
            s.setAttribute('aria-pressed', on ? 'true' : 'false');
        });
    }
    KA.setAccent = function (name) { paintAccent(name, true); };
    store(function () {
        paintAccent(LS.get('kompresaAccent', 'ungu'), false);
        doc.addEventListener('click', function (ev) {
            var s = ev.target.closest('.sw[data-accent]');
            if (s) { paintAccent(s.getAttribute('data-accent'), true); }
        });
    });

    /* ═══ 3. TATA LETAK: rail / boxed / fixed footer / compact (AdminLTE layout options) ═══ */
    var LAYOUT_CLS = { rail: 'rail', boxed: 'boxed', fixedfoot: 'fixed-foot', compact: 'compact' };
    function applyLayout(name, on, save) {
        var cls = LAYOUT_CLS[name];
        if (!cls) { return; }
        root.classList.toggle(cls, !!on);
        if (save) { LS.set('kompresaPref_' + name, on ? '1' : '0'); }
        $$('[data-pref="' + name + '"]').forEach(function (b) {
            b.setAttribute('aria-pressed', on ? 'true' : 'false');
            b.classList.toggle('on', !!on);
        });
        if (name === 'rail') {
            var r = $('#aRailBtn');
            if (r) { r.setAttribute('aria-pressed', on ? 'true' : 'false'); r.setAttribute('title', on ? 'Lebarkan menu' : 'Kecilkan menu jadi ikon saja'); }
        }
    }
    store(function () {
        Object.keys(LAYOUT_CLS).forEach(function (name) {
            var on = root.classList.contains(LAYOUT_CLS[name]);   /* kelas sudah dipasang anti-kedip di <head> */
            $$('[data-pref="' + name + '"]').forEach(function (b) { b.setAttribute('aria-pressed', on ? 'true' : 'false'); b.classList.toggle('on', on); });
        });
        var railBtn = $('#aRailBtn');
        if (railBtn) {
            railBtn.addEventListener('click', function () { applyLayout('rail', !root.classList.contains('rail'), true); });
        }
        doc.addEventListener('click', function (ev) {
            var b = ev.target.closest('[data-pref]');
            if (!b) { return; }
            var name = b.getAttribute('data-pref');
            if (!LAYOUT_CLS[name]) { return; }
            applyLayout(name, !root.classList.contains(LAYOUT_CLS[name]), true);
        });
        var reset = $('#aPrefReset');
        if (reset) {
            reset.addEventListener('click', function () {
                if (!win.confirm('Pulihkan semua preferensi (tema, warna aksen, tata letak, panel tersembunyi) ke bawaan?')) { return; }
                ['kompresaTheme', 'kompresaAccent', 'kompresaCards', 'kompresaCtrlTab'].forEach(LS.del);
                Object.keys(LAYOUT_CLS).forEach(function (n) { LS.del('kompresaPref_' + n); });
                win.location.reload();
            });
        }
    });

    /* ═══ 4. Sidebar: drawer mobile, treeview (akordeon), cari menu ═══ */
    var sidebar = $('#aSidebar');
    function drawer(open) {
        if (!sidebar) { return; }
        sidebar.classList.toggle('open', !!open);
        var scrim = $('#aScrim');
        if (scrim) { scrim.hidden = !open; }
        var b = $('#aBurger');
        if (b) { b.setAttribute('aria-expanded', open ? 'true' : 'false'); }
    }
    store(function () {
        var burger = $('#aBurger');
        if (burger) {
            burger.setAttribute('aria-controls', 'aSidebar');
            burger.setAttribute('aria-expanded', 'false');
            burger.addEventListener('click', function () { drawer(!sidebar.classList.contains('open')); });
        }
        var scrim = $('#aScrim');
        if (scrim) { scrim.addEventListener('click', function () { drawer(false); }); }
        $$('.a-nav .nav-toggle').forEach(function (btn) {
            btn.setAttribute('aria-expanded', btn.closest('.nav-item') && btn.closest('.nav-item').classList.contains('open') ? 'true' : 'false');
            btn.addEventListener('click', function () {
                var item = btn.closest('.nav-item');
                if (!item) { return; }
                var open = item.classList.toggle('open');
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (open) {   /* akordeon: grup lain ditutup (AdminLTE accordion) */
                    $$('.a-nav .nav-item.open').forEach(function (o) {
                        if (o !== item) {
                            o.classList.remove('open');
                            var t = $('.nav-toggle', o);
                            if (t) { t.setAttribute('aria-expanded', 'false'); }
                        }
                    });
                }
            });
        });
    });
    /* Akordeon: grup selain grup aktif ditutup saat JS hidup — server merender semua
       terbuka agar navigasi tetap jalan tanpa JS. Grup berisi halaman aktif tetap buka. */
    store(function () {
        $$('.a-nav .nav-item.open').forEach(function (item) {
            if ($('.nav-link.active', item)) { return; }
            if ($$('.a-nav .nav-item.open').length <= 1) { return; }
            item.classList.remove('open');
            var t = $('.nav-toggle', item);
            if (t) { t.setAttribute('aria-expanded', 'false'); }
        });
    });

    /* Cari menu (AdminLTE sidebar-search): saring tautan menu saat mengetik */
    store(function () {
        var nav = $('.a-nav');
        if (!nav) { return; }
        var box = doc.createElement('div');
        box.className = 'a-side-search';
        box.innerHTML = '<input type="search" placeholder="Cari menu…" aria-label="Cari menu" autocomplete="off">';
        nav.parentNode.insertBefore(box, nav);
        var input = $('input', box);
        var items = $$('.a-nav .nav-item');
        var empty = doc.createElement('div');
        empty.className = 'nav-empty';
        empty.hidden = true;
        empty.textContent = 'Tidak ada menu yang cocok.';
        nav.appendChild(empty);
        var before = null;
        input.addEventListener('input', function () {
            var q = input.value.trim().toLowerCase();
            if (!q) {
                $$('.a-nav .nav-link, .a-nav .nav-item', nav).forEach(function (el) { el.hidden = false; });
                if (before) { items.forEach(function (it, i) { it.classList.toggle('open', before[i]); }); }
                before = null;
                empty.hidden = true;
                return;
            }
            if (!before) { before = items.map(function (it) { return it.classList.contains('open'); }); }
            var any = false;
            $$('.a-nav > .nav-link', nav).forEach(function (a) {
                a.hidden = a.textContent.toLowerCase().indexOf(q) === -1;
                if (!a.hidden) { any = true; }
            });
            items.forEach(function (it) {
                var tog = $('.nav-toggle', it);
                var nameHit = tog && tog.textContent.toLowerCase().indexOf(q) !== -1;
                var kids = $$('.nav-treeview .nav-link', it);
                var hit = false;
                kids.forEach(function (k) {
                    k.hidden = !nameHit && k.textContent.toLowerCase().indexOf(q) === -1;
                    if (!k.hidden) { hit = true; }
                });
                if (tog) { tog.hidden = !hit; }
                it.hidden = !hit;
                it.classList.toggle('open', hit);
                if (hit) { any = true; }
            });
            empty.hidden = any;
        });
    });

    /* ═══ 5. Dropdown topbar (notifikasi, pengguna) ═══ */
    function closeDd(except) {
        $$('.dd-menu').forEach(function (m) {
            if (m === except || m.hidden) { return; }
            m.hidden = true;
            var b = $('[aria-controls="' + m.id + '"]');
            if (b) { b.setAttribute('aria-expanded', 'false'); }
        });
    }
    store(function () {
        $$('[data-dd]').forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });
        doc.addEventListener('click', function (ev) {
            var btn = ev.target.closest('[data-dd]');
            if (btn) {
                ev.preventDefault();
                var menu = doc.getElementById(btn.getAttribute('aria-controls') || '');
                if (!menu) { return; }
                var willOpen = menu.hidden;
                closeDd(menu);
                menu.hidden = !willOpen;
                btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                return;
            }
            if (!ev.target.closest('.dd')) { closeDd(null); }
        });
    });

    /* ═══ 6. Panel kanan / control sidebar (AdminLTE) ═══ */
    function ctrlOpen(open) {
        var c = $('#aCtrl');
        if (!c) { return; }
        c.classList.toggle('open', !!open);
        c.setAttribute('aria-hidden', open ? 'false' : 'true');
        var b = $('#aCtrlBtn');
        if (b) { b.setAttribute('aria-expanded', open ? 'true' : 'false'); }
    }
    function showCtrlPane(id) {
        $$('#aCtrl .ctrl-tabs button').forEach(function (b) { b.classList.toggle('on', b.getAttribute('data-pane') === id); });
        $$('#aCtrl .ctrl-pane').forEach(function (p) { p.classList.toggle('on', p.id === id); });
        LS.set('kompresaCtrlTab', id);
    }
    store(function () {
        var c = $('#aCtrl');
        if (c) { c.hidden = false; }   /* tanpa JS panel disembunyikan (tidak bisa dipakai) */
        var b = $('#aCtrlBtn');
        if (b) { b.setAttribute('aria-expanded', 'false'); b.addEventListener('click', function () { ctrlOpen(!$('#aCtrl').classList.contains('open')); }); }
        var x = $('#aCtrlClose');
        if (x) { x.addEventListener('click', function () { ctrlOpen(false); }); }
        $$('#aCtrl .ctrl-tabs button').forEach(function (t) { t.addEventListener('click', function () { showCtrlPane(t.getAttribute('data-pane')); }); });
        var last = LS.get('kompresaCtrlTab', '');
        if (last && $('#' + last)) { showCtrlPane(last); }
    });

    /* ═══ 7. Toast (AdminLTE toasts / Gentelella notifications) ═══ */
    var toastBox = null;
    KA.toast = function (msg, ok, ms) {
        if (!toastBox) { return; }
        var t = doc.createElement('div');
        t.className = 'toast' + (ok === false ? ' err' : '');
        t.setAttribute('role', ok === false ? 'alert' : 'status');
        var body = doc.createElement('span');
        body.className = 't-body';
        body.textContent = String(msg == null ? '' : msg);
        t.innerHTML = '<span class="t-ico">' + (ok === false ? ICON.alert : ICON.check) + '</span>';
        t.appendChild(body);
        var x = doc.createElement('button');
        x.type = 'button';
        x.className = 't-x';
        x.setAttribute('aria-label', 'Tutup notifikasi');
        x.innerHTML = ICON.x;
        t.appendChild(x);
        var gone = false;
        var close = function () { if (gone) { return; } gone = true; t.classList.remove('in'); setTimeout(function () { if (t.parentNode) { t.parentNode.removeChild(t); } }, 260); };
        x.addEventListener('click', close);
        var life = ms || (ok === false ? 9000 : 4500);
        var timer = setTimeout(close, life);
        t.addEventListener('mouseenter', function () { clearTimeout(timer); });
        t.addEventListener('mouseleave', function () { timer = setTimeout(close, 2500); });
        toastBox.appendChild(t);
        while (toastBox.children.length > 4) { toastBox.removeChild(toastBox.firstChild); }
        requestAnimationFrame(function () { t.classList.add('in'); });
        return t;
    };
    store(function () {
        toastBox = doc.createElement('div');
        toastBox.className = 'a-toasts';
        toastBox.setAttribute('aria-live', 'polite');
        doc.body.appendChild(toastBox);
        /* Flash inline → toast. Elemen flash TIDAK dihapus: skrip draf otomatis
           (form-product) memeriksanya (.flash.flash-ok) saat halaman dibuka. */
        $$('.a-content > .flash').forEach(function (f) {
            var ok = f.classList.contains('flash-ok');
            f.hidden = true;
            KA.toast(f.textContent, ok, ok ? 4500 : 10000);
        });
    });

    /* ═══ 8. Alat kartu (AdminLTE card-tools): lipat / besarkan / sembunyikan ═══ */
    function cardState() { try { var v = JSON.parse(LS.get('kompresaCards', '{}')); return v && typeof v === 'object' ? v : {}; } catch (e) { return {}; } }
    function saveCard(k, v) { var s = cardState(); s[k] = v; LS.set('kompresaCards', JSON.stringify(s)); }
    function updateRestoreCount() {
        var n = $$('.panel.card.card-removed').length;
        var btn = $('#aPrefRestore'), lbl = $('#aPrefRemoved');
        if (btn) { btn.hidden = n === 0; }
        if (lbl) { lbl.textContent = n ? n + ' panel tersembunyi' : ''; }
    }
    function syncCollapse(p) {
        var c = p.classList.contains('collapsed');
        var b = $('.card-tools [data-act="collapse"]', p);
        if (b) { b.innerHTML = c ? ICON.plus : ICON.minus; b.setAttribute('aria-expanded', c ? 'false' : 'true'); b.setAttribute('aria-label', c ? 'Bentangkan panel' : 'Lipat panel'); b.title = c ? 'Bentangkan' : 'Lipat'; }
    }
    function exitMax() {
        var m = $('.panel.maximized');
        if (!m) { return; }
        m.classList.remove('maximized');
        root.classList.remove('card-max');
    }
    function toggleMax(p) {
        var was = p.classList.contains('maximized');
        exitMax();
        if (!was) { p.classList.add('maximized'); root.classList.add('card-max'); }
    }
    store(function () {
        $$('.panel.card').forEach(function (p) {
            if (p.classList.contains('no-tools') || $('.card-tools', p)) { return; }
            var key = p.getAttribute('data-card') || '';
            var st = cardState();
            if (key && st['r:' + key]) { p.hidden = true; p.classList.add('card-removed'); return; }
            if (key && st['c:' + key]) { p.classList.add('collapsed'); }
            var bar = doc.createElement('div');
            bar.className = 'card-tools';
            bar.innerHTML = '<button type="button" data-act="collapse">' + ICON.minus + '</button>' +
                '<button type="button" data-act="maximize" aria-label="Perbesar panel" title="Perbesar">' + ICON.max + '</button>' +
                (key ? '<button type="button" data-act="remove" aria-label="Sembunyikan panel" title="Sembunyikan (pulihkan dari panel Preferensi)">' + ICON.x + '</button>' : '');
            p.appendChild(bar);
            syncCollapse(p);
            bar.addEventListener('click', function (ev) {
                var b = ev.target.closest('button');
                if (!b) { return; }
                var act = b.getAttribute('data-act');
                if (act === 'collapse') {
                    var c = p.classList.toggle('collapsed');
                    syncCollapse(p);
                    if (key) { saveCard('c:' + key, c); }
                } else if (act === 'maximize') {
                    toggleMax(p);
                } else if (act === 'remove') {
                    exitMax();
                    p.hidden = true;
                    p.classList.add('card-removed');
                    saveCard('r:' + key, true);
                    updateRestoreCount();
                }
            });
        });
        var rest = $('#aPrefRestore');
        if (rest) {
            rest.addEventListener('click', function () {
                var s = cardState();
                Object.keys(s).forEach(function (k) { if (k.indexOf('r:') === 0) { delete s[k]; } });
                LS.set('kompresaCards', JSON.stringify(s));
                $$('.panel.card.card-removed').forEach(function (p) { p.hidden = false; p.classList.remove('card-removed'); });
                updateRestoreCount();
                KA.toast('Panel yang disembunyikan dipulihkan.');
            });
        }
        updateRestoreCount();
    });

    /* ═══ 9. Palet perintah Ctrl/⌘+K (Gentelella ⌘K palette) ═══ */
    var pal = null, palInput = null, palList = null, palHits = [], palIdx = 0, palTimer = null, palCtrl = null;
    function palBuild() {
        var back = doc.createElement('div');
        back.className = 'pal-back';
        back.id = 'aPal';
        back.hidden = true;
        back.innerHTML = '<div class="pal" role="dialog" aria-modal="true" aria-label="Palet perintah">' +
            '<div class="pal-input">' + ICON.search + '<input type="text" placeholder="Cari menu, aksi, atau produk (nama / SKU)…" aria-label="Cari" autocomplete="off"></div>' +
            '<div class="pal-list"></div>' +
            '<div class="pal-foot"><span><span class="kbd">↑</span><span class="kbd">↓</span> pilih</span><span><span class="kbd">Enter</span> buka</span><span><span class="kbd">Esc</span> tutup</span></div></div>';
        doc.body.appendChild(back);
        pal = back;
        palInput = $('input', back);
        palList = $('.pal-list', back);
        palInput.addEventListener('input', function () { clearTimeout(palTimer); palTimer = setTimeout(function () { palRender(); }, 160); });
        palInput.addEventListener('keydown', function (ev) {
            if (ev.key === 'ArrowDown') { ev.preventDefault(); palMove(1); }
            else if (ev.key === 'ArrowUp') { ev.preventDefault(); palMove(-1); }
            else if (ev.key === 'Enter') {
                ev.preventDefault();
                var it = palHits[palIdx];
                if (it && it.h) { palClose(); win.location.assign(it.h); }
            }
        });
        back.addEventListener('click', function (ev) {
            if (ev.target === back) { palClose(); }
            if (ev.target.closest('.pal-item')) { palClose(); }
        });
    }
    function fuzzy(text, q) {
        var t = ' ' + text.toLowerCase(), s = 0, last = 0, ok = true;
        for (var i = 0; i < q.length; i++) {
            var idx = t.indexOf(q[i], last);
            if (idx === -1) { ok = false; break; }
            s += (idx === last + 1 || t[idx - 1] === ' ' ? 2 : 1) - (idx - last - 1) * 0.05;
            last = idx + 1;
        }
        return ok ? s : -1;
    }
    function palClose() {
        if (!pal) { return; }
        pal.hidden = true;
        if (palInput && doc.activeElement === palInput) {   /* fokus kembali ke pemicu (aksesibilitas) */
            var b = $('#aPalBtn');
            try { (b || doc.body).focus(); } catch (e) {}
        }
    }
    function palOpen() {
        if (!pal) { palBuild(); }
        pal.hidden = false;
        closeDd(null);
        ctrlOpen(false);
        palInput.value = '';
        palRender('');
        palInput.focus();
    }
    function palMove(d) {
        if (!palHits.length) { return; }
        palIdx = (palIdx + d + palHits.length) % palHits.length;
        $$('.pal-item', palList).forEach(function (el, i) { el.classList.toggle('on', i === palIdx); });
        var cur = $('.pal-item.on', palList);
        if (cur && cur.scrollIntoView) { cur.scrollIntoView({ block: 'nearest' }); }
    }
    function palRender() {
        var q = (palInput.value || '').trim().toLowerCase(), html = '';
        palHits = []; palIdx = 0;
        if (q) {
            var nav = (DATA.nav || []).map(function (n) { return { l: n.l, h: n.h, meta: n.g, ico: n.i, s: fuzzy(n.l, q) }; }).filter(function (n) { return n.s > 0; });
            var act = (DATA.actions || []).map(function (n) { return { l: n.l, h: n.h, meta: 'aksi', ico: n.i, s: fuzzy(n.l, q) }; }).filter(function (n) { return n.s > 0; });
            nav.sort(function (a, b) { return b.s - a.s; });
            act.sort(function (a, b) { return b.s - a.s; });
            nav = nav.slice(0, 8); act = act.slice(0, 6);
            if (nav.length) { html += '<div class="pal-group">Menu</div>' + nav.map(palRow).join(''); }
            if (act.length) { html += '<div class="pal-group">Aksi cepat</div>' + act.map(palRow).join(''); }
            palHits = nav.concat(act);
        } else {
            var quick = (DATA.actions || []).slice(0, 7);
            html += '<div class="pal-group">Aksi cepat</div>' + quick.map(palRow).join('');
            palHits = quick.slice(0);
        }
        if (!palHits.length && q) { html += '<div class="pal-empty">Tidak ada yang cocok untuk “' + esc(q) + '”.</div>'; }
        palList.innerHTML = html;
        $$('.pal-item', palList).forEach(function (el, i) { el.classList.toggle('on', i === 0); });
        /* Produk (fetch saat ≥ 2 huruf) */
        if (q.length >= 2 && DATA.urlSearch) {
            html = '<div class="pal-group">Produk — mencari…</div>';
            var probe = doc.createElement('div');
            probe.className = 'pal-probe';
            probe.innerHTML = html;
            palList.appendChild(probe);
            if (palCtrl) { try { palCtrl.abort(); } catch (e) {} }
            palCtrl = win.AbortController ? new AbortController() : null;
            win.fetch(DATA.urlSearch + '?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' }, signal: palCtrl ? palCtrl.signal : undefined })
                .then(function (r) { return r.json(); })
                .then(function (arr) {
                    if (!pal || pal.hidden || (palInput.value || '').trim().toLowerCase() !== q) { return; }
                    probe.remove();
                    var list = Array.isArray(arr) ? arr.slice(0, 5) : [];
                    if (!list.length) { return; }
                    var g = doc.createElement('div');
                    var rows = list.map(function (p) {
                        return { h: (DATA.urlEdit || '') + p.id, html: '<img src="' + esc(p.img || '') + '" alt="" loading="lazy"><span>' + esc(p.name) + '</span><span class="pal-meta">' + esc(p.sku || '') + '</span>' };
                    });
                    g.innerHTML = '<div class="pal-group">Produk</div>' + rows.map(function (r) {
                        return '<a class="pal-item" href="' + esc(r.h) + '">' + r.html + '</a>';
                    }).join('');
                    palList.appendChild(g);
                    /* hasil produk ikut dapat dipilih lewat keyboard */
                    palHits = palHits.concat(rows.map(function (r) { return { l: 'Produk', h: r.h }; }));
                })
                .catch(function () { if (probe.parentNode) { probe.remove(); } });
        }
    }
    function palRow(n) {
        return '<a class="pal-item" href="' + esc(n.h) + '"><span class="pal-ico">' + (n.ico || ICON.bolt) + '</span><span>' + esc(n.l) + '</span><span class="pal-meta">' + esc(n.meta || '') + '</span></a>';
    }
    KA.palette = palOpen;
    store(function () {
        var b = $('#aPalBtn');
        if (b) { b.addEventListener('click', function (ev) { ev.preventDefault(); if (pal && !pal.hidden) { palClose(); } else { palOpen(); } }); }
    });

    /* ═══ 10. Fullscreen (AdminLTE fullscreen / Gentelella footer) ═══ */
    store(function () {
        var b = $('#aFullBtn');
        if (!b) { return; }
        var label = function () {
            var on = !!doc.fullscreenElement;
            b.setAttribute('aria-pressed', on ? 'true' : 'false');
            b.setAttribute('title', on ? 'Keluar dari layar penuh' : 'Layar penuh');
        };
        label();
        b.addEventListener('click', function () {
            if (!doc.fullscreenEnabled) { KA.toast('Browser ini tidak mendukung layar penuh.', false); return; }
            if (doc.fullscreenElement) { doc.exitFullscreen().catch(function () {}); } else { root.requestFullscreen().catch(function () {}); }
        });
        doc.addEventListener('fullscreenchange', label);
    });

    /* ═══ 11. Tab grafik 7 / 30 hari ═══ */
    store(function () {
        $$('.chart-tabs').forEach(function (tabs) {
            tabs.addEventListener('click', function (ev) {
                var b = ev.target.closest('.chart-tab');
                if (!b) { return; }
                $$('.chart-tab', tabs).forEach(function (x) { x.classList.toggle('on', x === b); x.setAttribute('aria-selected', x === b ? 'true' : 'false'); });
                var panel = tabs.closest('.panel') || doc;
                $$('.chart-pane', panel).forEach(function (p) { p.classList.toggle('on', p.id === b.getAttribute('data-pane')); });
            });
        });
    });

    /* ═══ 12. Tugas (todo) — API JSON + CSRF ═══ */
    function renderTodos(list) {
        var open = 0;
        $$('[data-todo]').forEach(function (box) {
            var ul = $('.todo-list', box);
            if (!ul) { ul = doc.createElement('ul'); ul.className = 'todo-list'; box.appendChild(ul); }
            ul.innerHTML = list.length ? list.map(function (t) {
                if (!t.done) { open++; }
                return '<li class="todo-item' + (t.done ? ' done' : '') + '" data-id="' + t.id + '"><input type="checkbox" aria-label="Tandai selesai"' + (t.done ? ' checked' : '') + '><span class="todo-text">' + esc(t.text) + '</span><button type="button" class="todo-del" aria-label="Hapus tugas">' + ICON.x + '</button></li>';
            }).join('') : '<li class="todo-empty">Belum ada tugas — tulis di atas lalu Enter.</li>';
            var foot = $('.todo-foot .todo-open-n', box);
            if (foot) { foot.textContent = String(open); }
        });
    }
    function todoApi(payload, done) {
        if (!DATA.urlTodo || !DATA.csrf) { return; }
        payload._csrf = DATA.csrf;
        win.fetch(DATA.urlTodo, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            credentials: 'same-origin',
            body: JSON.stringify(payload)
        }).then(function (r) { return r.json(); }).then(function (res) {
            if (!res || !res.ok) { throw new Error((res && res.msg) || 'gagal'); }
            renderTodos(res.list || []);
            if (done) { done(res); }
        }).catch(function (e) { KA.toast('Tugas tidak tersimpan — ' + e.message, false); });
    }
    store(function () {
        var boxes = $$('[data-todo]');
        if (!boxes.length) { return; }
        boxes.forEach(function (box) {
            {
                if (box.getAttribute('data-todo-form') !== 'off') {
                    var form = doc.createElement('form');
                    form.className = 'todo-form';
                    form.innerHTML = '<input type="text" maxlength="300" placeholder="Tugas baru… (Enter)" aria-label="Tugas baru" required><button class="btn btn-glow btn-sm" type="submit">Tambah</button>';
                    box.insertBefore(form, box.firstChild);
                    form.addEventListener('submit', function (ev) {
                        ev.preventDefault();
                        var inp = $('input', form);
                        var v = inp.value.trim();
                        if (!v) { return; }
                        inp.value = '';
                        todoApi({ op: 'add', text: v });
                    });
                }
                box.addEventListener('change', function (ev) {
                    var li = ev.target.closest('.todo-item');
                    if (li && ev.target.type === 'checkbox') { todoApi({ op: 'toggle', id: +li.getAttribute('data-id'), done: ev.target.checked ? 1 : 0 }); }
                });
                box.addEventListener('click', function (ev) {
                    var del = ev.target.closest('.todo-del');
                    var li = del && del.closest('.todo-item');
                    if (li) { todoApi({ op: 'delete', id: +li.getAttribute('data-id') }); return; }
                    var clr = ev.target.closest('[data-todo-clear]');
                    if (clr) { todoApi({ op: 'clear' }); }
                });
            }
        });
        /* sinkronkan daftar awal antar-kotak dari daftar server-side */
        /* daftar awal dari server (kotak pertama) → render ke semua kotak tugas */
        var src = $('[data-todo] .todo-list');
        if (src) {
            renderTodos($$('.todo-item', src).map(function (li) {
                return { id: +li.getAttribute('data-id'), text: $('.todo-text', li).textContent, done: li.classList.contains('done') ? 1 : 0 };
            }));
        }
    });

    /* ═══ 13. Sortir tabel sisi klien (DataTables "simple") ═══ */
    store(function () {
        $$('table[data-sortable]').forEach(function (table) {
            var body = table.tBodies[0];
            if (!body) { return; }
            $$('th[data-sort]', table).forEach(function (th) {
                th.setAttribute('tabindex', '0');
                var go = function () {
                    var col = th.cellIndex;
                    var desc = th.classList.contains('asc');
                    $$('th[data-sort]', table).forEach(function (o) { o.classList.remove('asc', 'desc'); o.setAttribute('aria-sort', 'none'); });
                    th.classList.add(desc ? 'desc' : 'asc');
                    th.setAttribute('aria-sort', desc ? 'descending' : 'ascending');
                    var rows = $$('tr', body);
                    var vals = rows.map(function (r) { var c = r.cells[col]; return c ? c.textContent.trim() : ''; });
                    var allNum = vals.every(function (v) { var n = num(v); return n !== null; });
                    var idx = rows.map(function (_, i) { return i; }).sort(function (a, b) {
                        var x = allNum ? num(vals[a]) : vals[a].toLowerCase(), y = allNum ? num(vals[b]) : vals[b].toLowerCase();
                        var c = x < y ? -1 : (x > y ? 1 : 0);
                        return desc ? -c : c;
                    });
                    idx.forEach(function (i) { body.appendChild(rows[i]); });
                };
                th.addEventListener('click', go);
                th.addEventListener('keydown', function (ev) { if (ev.key === 'Enter' || ev.key === ' ') { ev.preventDefault(); go(); } });
            });
        });
    });

    /* ═══ 14. Kanban: seret-letakkan kartu antar kolom status ═══ */
    store(function () {
        var board = $('.kb');
        if (!board) { return; }
        var dragging = null;
        $$('.kb-card', board).forEach(function (card) {
            if (!card.hasAttribute('draggable')) { return; }
            card.addEventListener('dragstart', function (ev) {
                dragging = card;
                card.classList.add('dragging');
                try { ev.dataTransfer.setData('text/plain', card.getAttribute('data-id') || ''); ev.dataTransfer.effectAllowed = 'move'; } catch (e) {}
            });
            card.addEventListener('dragend', function () {
                dragging = null;
                card.classList.remove('dragging');
                $$('.kb-col.over', board).forEach(function (c) { c.classList.remove('over'); });
            });
        });
        $$('.kb-col', board).forEach(function (col) {
            col.addEventListener('dragover', function (ev) { ev.preventDefault(); col.classList.add('over'); try { ev.dataTransfer.dropEffect = 'move'; } catch (e) {} });
            col.addEventListener('dragleave', function () { col.classList.remove('over'); });
            col.addEventListener('drop', function (ev) {
                ev.preventDefault();
                col.classList.remove('over');
                var card = dragging;
                dragging = null;
                if (!card) { return; }
                var status = col.getAttribute('data-status');
                var form = $('.kb-status-form', card);
                var sel = form && $('select[name="status"]', form);
                if (!form || !sel || sel.value === status) { return; }
                sel.value = status;
                card.classList.add('dragging');
                if (form.requestSubmit) { form.requestSubmit(); } else { form.submit(); }
            });
        });
    });

    /* ═══ 15. Kekuatan sandi + tampilkan sandi (Gentelella) ═══ */
    store(function () {
        $$('input[data-strength]').forEach(function (inp) {
            var wrap = doc.createElement('div');
            wrap.className = 'pw-wrap';
            wrap.innerHTML = '<div class="pw-meter" aria-hidden="true"><span></span></div><div class="pw-hint"><span class="pw-label"></span><button type="button" class="pw-show btn btn-ghost btn-sm">Tampilkan</button></div>';
            inp.parentNode.insertBefore(wrap, inp.nextSibling);
            var bar = $('.pw-meter span', wrap), lbl = $('.pw-label', wrap), show = $('.pw-show', wrap);
            var score = function (v) {
                var s = 0;
                if (v.length >= 8) { s++; }
                if (v.length >= 12) { s++; }
                if (/[a-z]/.test(v) && /[A-Z]/.test(v)) { s++; }
                if (/\d/.test(v)) { s++; }
                if (/[^A-Za-z0-9]/.test(v)) { s++; }
                if (/(.)\1{2,}/.test(v) || /password|123456|qwerty|admin|kompresa|abc123|iloveyou/i.test(v)) { s--; }
                return Math.max(0, Math.min(4, s));
            };
            var paint = function () {
                var v = inp.value, s = score(v), pct = [8, 30, 55, 80, 100][s], col = ['#e0453a', '#f26b3a', '#e0a13a', '#7cc24a', '#2fd47a'][s], txt = ['Sangat lemah', 'Lemah', 'Cukup', 'Kuat', 'Sangat kuat'][s];
                bar.style.width = v ? pct + '%' : '0';
                bar.style.background = col;
                lbl.textContent = v ? 'Kekuatan: ' + txt : '';
            };
            inp.addEventListener('input', paint);
            show.addEventListener('click', function () {
                var showTxt = inp.type === 'password';
                inp.type = showTxt ? 'text' : 'password';
                show.textContent = showTxt ? 'Sembunyikan' : 'Tampilkan';
            });
            paint();
        });
    });

    /* ═══ 16. Pintasan keyboard: Ctrl/⌘+K palet, "/" cari produk, Esc tutup ═══ */
    store(function () {
        doc.addEventListener('keydown', function (ev) {
            var t = ev.target, tag = (t && t.tagName || '').toLowerCase();
            var typing = tag === 'input' || tag === 'textarea' || tag === 'select' || (t && t.isContentEditable);
            if ((ev.ctrlKey || ev.metaKey) && !ev.altKey && String(ev.key).toLowerCase() === 'k') {
                ev.preventDefault();
                if (pal && !pal.hidden) { palClose(); } else { palOpen(); }
                return;
            }
            if (ev.key === 'Escape') {
                if (pal && !pal.hidden) { palClose(); return; }
                if ($('.panel.maximized')) { exitMax(); return; }
                closeDd(null);
                ctrlOpen(false);
                if (sidebar && sidebar.classList.contains('open') && win.innerWidth <= 900) { drawer(false); }
                return;
            }
            if (ev.key === '/' && !typing && !ev.ctrlKey && !ev.metaKey && !ev.altKey) {
                var q = $('#qTop');
                if (q && q.offsetParent !== null) { ev.preventDefault(); q.focus(); }
            }
        });
    });
})();
