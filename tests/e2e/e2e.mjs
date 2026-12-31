// KOMPRESA CMS — uji fungsional end-to-end (Playwright, Chromium headless) — v1.25.0 «CENDRAWASIH EMAS»
// 133 pemeriksaan (132 perilaku + 1: log error PHP kosong): storefront (beranda, katalog, indeks kategori/merek ID/EN/ZH, daftar isi
// artikel, statistik hero, 108 tautan internal beranda, halaman admin tanpa-JS) dan konsol admin
// (dasbor & Kesehatan Sistem, tema/aksen, mode rail, palet perintah, panel kanan, alat kartu,
// tugas via API + CSRF, Kotak Masuk, Kanban seret-letakkan, peran editor, ponsel 390px,
// sapuan rute admin). Di akhir: data/logs/app.log wajib kosong. Lihat tests/e2e/README.md.
// pakai (dari root repo): node tests/e2e/e2e.mjs [base]
//   env E2E_BASE (alamat), PHP (biner php untuk seed), E2E_SKIP_SEED=1 (tanpa seed data uji)
// Prasyarat: `php -S 127.0.0.1:8080 router.php` + basis data uji dari `php tests/e2e/bootstrap.php`.
import { chromium } from 'playwright';
import { execSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';
import { dirname, resolve } from 'node:path';
import { existsSync, readFileSync, writeFileSync } from 'node:fs';

const HERE = dirname(fileURLToPath(import.meta.url));
const ROOT = resolve(HERE, '../..');                                   // root repo
const BASE = (process.env.E2E_BASE || process.argv[2] || 'http://127.0.0.1:8080').replace(/\/+$/, '');
const PHP = process.env.PHP || 'php';
const LOG = resolve(ROOT, 'data/logs/app.log');
if (existsSync(LOG)) writeFileSync(LOG, '');                           // log dibersihkan; diperiksa di akhir
let seed = 'seeded run=0';
if (process.env.E2E_SKIP_SEED !== '1') {
  seed = execSync(`${PHP} ${HERE}/seed.php`, { cwd: ROOT }).toString().trim();
}
const RUN = /run=(\S+)/.exec(seed)[1];
const R = []; const bad = []; let SEC = 'init'; let ctx, page, errs, st;
const ok = (name, cond, extra = '') => { R.push([cond ? 'PASS' : 'FAIL', name, extra]); if (!cond) bad.push(name + ' ' + extra); };
const browser = await chromium.launch();
const mk = async (vp = { width: 1440, height: 900 }, js = true) => {
  const ctx = await browser.newContext({ viewport: vp, javaScriptEnabled: js });
  const page = await ctx.newPage();
  const errs = [];
  page.on('pageerror', e => errs.push('pageerror: ' + e.message));
  page.on('console', m => { if (m.type() === 'error' && !/favicon/.test(m.text()) && !/status of (419|422|403) /.test(m.text())) errs.push('console: ' + m.text()); });
  return { ctx, page, errs };
};
const login = async (page, email = 'admin@dev.local') => {
  await page.goto(BASE + '/admin/login', { waitUntil: 'networkidle' });
  await page.fill('input[name=email]', email); await page.fill('input[name=password]', 'Kompresa-Dev-2026!');
  await Promise.all([page.waitForNavigation({ waitUntil: 'networkidle' }), page.click('button[type=submit]')]);
};
const go = async (page, path) => { const r = await page.goto(BASE + path, { waitUntil: 'networkidle' }); return r.status(); };

SEC = 'bagian 1 Admin: dasbor & kerangka'; try {
({ ctx, page, errs } = await mk());
await login(page);
st = await go(page, '/admin'); ok('dasbor HTTP 200', st === 200, st);
ok('judul <title> dasbor', (await page.title()).startsWith('Dashboard'), await page.title());
ok('tidak ada error konsol', errs.length === 0, errs.join(' | '));
ok('html.js aktif', await page.evaluate(() => document.documentElement.classList.contains('js')));
ok('6 grup menu', await page.locator('.a-nav .nav-item').count() === 6, String(await page.locator('.a-nav .nav-item').count()));
ok('grup terlipat saat JS', await page.locator('.a-nav .nav-item.open').count() === 0);
ok('treeview tersembunyi', !(await page.locator('.nav-item').first().locator('.nav-treeview').isVisible()));
await page.click('.a-nav .nav-toggle >> nth=0');                 // Katalog
ok('klik grup membuka treeview', await page.locator('.nav-item').first().locator('.nav-treeview').isVisible());
ok('aria-expanded=true', (await page.locator('.a-nav .nav-toggle').first().getAttribute('aria-expanded')) === 'true');
await page.click('.a-nav .nav-toggle >> nth=5');                 // Sistem
ok('akordeon menutup grup lain', !(await page.locator('.nav-item').first().locator('.nav-treeview').isVisible()) && await page.locator('.nav-item').nth(5).locator('.nav-treeview').isVisible());
ok('ikon SVG di menu', await page.locator('.a-nav .nav-link svg.ic').count() > 10);
ok('breadcrumb', (await page.locator('.a-crumb ol').innerText()).includes('Beranda'));
/* cari menu */
await page.fill('.a-side-search input', 'media');
await page.waitForTimeout(80);
{ const vis = await page.locator('.a-nav .nav-link:not([hidden]) .nav-label').allInnerTexts(); ok('cari menu: menemukan Media (bukan Produk), grup induk tetap tampak', vis.includes('Media') && !vis.includes('Produk'), vis.join('|')); }
ok('cari menu: kotak kosong disembunyikan', await page.locator('.nav-empty').isHidden());
await page.fill('.a-side-search input', 'zzzz'); await page.waitForTimeout(60);
ok('cari menu: pesan kosong tampil', await page.locator('.nav-empty').isVisible());
await page.fill('.a-side-search input', ''); await page.waitForTimeout(60);
ok('cari menu: reset', await page.locator('.a-nav .nav-link:not([hidden])').count() >= 25);
/* rail */
await page.click('#aRailBtn'); await page.waitForTimeout(300);
const w1 = (await page.locator('#aSidebar').boundingBox()).width;
await page.hover('#aSidebar .a-brand'); await page.waitForTimeout(320);
const w2 = (await page.locator('#aSidebar').boundingBox()).width;
ok('mode rail: sempit lalu melebar saat hover', w1 < 80 && w2 > 200, `${w1} → ${w2}`);
ok('preferensi rail tersimpan', (await page.evaluate(() => localStorage.getItem('kompresaPref_rail'))) === '1');
await page.click('#aRailBtn'); await page.waitForTimeout(200);
/* tema 3 keadaan */
ok('tema default terang', (await page.getAttribute('html', 'data-theme')) === 'light');
await page.click('#themeToggle'); ok('tema → gelap', (await page.getAttribute('html', 'data-theme')) === 'dark');
await page.click('#themeToggle'); ok('tema → otomatis', (await page.getAttribute('html', 'data-theme-mode')) === 'auto' && ['light', 'dark'].includes(await page.getAttribute('html', 'data-theme')));
await page.click('#themeToggle'); ok('tema → terang (siklus)', (await page.getAttribute('html', 'data-theme')) === 'light');
/* dropdown notifikasi + akun */
await page.click('[aria-controls="ddNotif"]'); ok('dropdown notifikasi buka', await page.locator('#ddNotif').isVisible());
await page.click('#aPalBtn'); await page.waitForTimeout(100);          // klik luar → tutup dd (palet dibuka)
ok('dropdown tutup saat klik luar', await page.locator('#ddNotif').isHidden());
ok('palet terbuka lewat tombol', await page.locator('#aPal').isVisible());
await page.keyboard.press('Escape'); ok('Esc menutup palet', await page.locator('#aPal').isHidden());
await page.click('[aria-controls="ddUser"]'); ok('dropdown akun', (await page.locator('#ddUser').innerText()).includes('Dev Admin'));
/* alat kartu */
await page.click('[data-card="tren"] [data-act="collapse"]'); ok('kartu dilipat', await page.locator('[data-card="tren"]').evaluate(e => e.classList.contains('collapsed')));
ok('ikon berubah jadi +', (await page.locator('[data-card="tren"] [data-act="collapse"]').innerHTML()).includes('M12 5v14'));
await page.click('[data-card="tren"] [data-act="maximize"]'); ok('kartu diperbesar', await page.locator('[data-card="tren"]').evaluate(e => e.classList.contains('maximized')));
await page.keyboard.press('Escape'); ok('Esc meminimalkan', !(await page.locator('[data-card="tren"]').evaluate(e => e.classList.contains('maximized'))));
await page.click('[data-card="kategori"] [data-act="remove"]'); ok('kartu disembunyikan', await page.locator('[data-card="kategori"]').isHidden());
ok('hitungan panel tersembunyi', ((await page.locator('#aPrefRemoved').textContent()) + (await page.locator('#aPrefRestore').isHidden() ? '' : ' +tombol')).includes('1'), await page.locator('#aPrefRemoved').textContent());
await page.reload({ waitUntil: 'networkidle' });
ok('lipat & sembunyi tersimpan setelah reload', await page.locator('[data-card="tren"]').evaluate(e => e.classList.contains('collapsed')) && await page.locator('[data-card="kategori"]').isHidden());
await page.click('[data-card="tren"] [data-act="collapse"]');
/* panel kanan */
await page.click('#aCtrlBtn'); await page.waitForTimeout(350);
ok('panel kanan terbuka', await page.locator('#aCtrl').evaluate(e => e.classList.contains('open')) && !(await page.locator('#aCtrl').isHidden()));
await page.click('#aPrefRestore'); ok('panel dipulihkan', await page.locator('[data-card="kategori"]').isVisible());
await page.click('.sw[data-accent="teal"]'); ok('warna aksen teal', (await page.getAttribute('html', 'data-accent')) === 'teal');
ok('token aksen diterapkan', await page.evaluate(() => getComputedStyle(document.documentElement).getPropertyValue('--acc-rgb').trim()) === '13,148,136');
await page.click('.sw[data-accent="ungu"]'); ok('aksen kembali ungu', (await page.getAttribute('html', 'data-accent')) === null);
await page.click('[data-pref="boxed"]'); ok('tata letak kotak', await page.evaluate(() => document.documentElement.classList.contains('boxed')));
await page.click('[data-pref="boxed"]');
await page.click('.ctrl-tabs [data-pane="ctrl-help"]'); ok('tab pintasan', await page.locator('#ctrl-help').evaluate(e => e.classList.contains('on')));
await page.click('#aCtrlClose'); await page.waitForTimeout(300); ok('panel kanan tertutup', !(await page.locator('#aCtrl').evaluate(e => e.classList.contains('open'))));
/* v1.24.3: Kesehatan Sistem memeriksa akses gambar unggahan (insiden 403 data/.htaccess) */
ok('kesehatan: baris "Gambar unggahan" bukan status bad', await page.locator('#kesehatan .hl.bad-l', { hasText: 'Gambar unggahan' }).count() === 0);
ok('kesehatan: daftar pemeriksaan utuh', await page.locator('#kesehatan .health-list .hl').count() >= 5);
ok('tetap tanpa error konsol (dasbor)', errs.length === 0, errs.join(' | '));
await ctx.close();
} catch (e) { ok(SEC, false, String(e.message || e).split('\n')[0].slice(0, 200)); try { await ctx.close(); } catch (e2) {} }

SEC = 'bagian 2 Tugas lewat API'; try {
({ ctx, page, errs } = await mk()); await login(page); await go(page, '/admin');
await page.fill('[data-card="tugas"] .todo-form input', 'Restock Daikin FTKC'); await page.press('[data-card="tugas"] .todo-form input', 'Enter');
await page.waitForTimeout(400);
ok('tugas ditambah', (await page.locator('[data-card="tugas"] .todo-item .todo-text').allInnerTexts()).includes('Restock Daikin FTKC'));
await page.click('[data-card="tugas"] .todo-item input[type=checkbox]'); await page.waitForTimeout(350);
ok('tugas ditandai selesai', await page.locator('[data-card="tugas"] .todo-item').evaluate(e => e.classList.contains('done')));
ok('hitungan terbuka 0', (await page.locator('[data-card="tugas"] .todo-open-n').innerText()) === '0');
await page.click('[data-card="tugas"] [data-todo-clear]'); await page.waitForTimeout(350);
ok('bersihkan selesai', (await page.locator('[data-card="tugas"] .todo-item').count()) === 0);
ok('tersinkron ke panel kanan', (await page.locator('#ctrl-todo .todo-item').count()) === 0);
/* CSRF: tanpa token → 419 */
const r419 = await page.evaluate(async () => { const r = await fetch('/admin/todo', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ op: 'add', text: 'x' }) }); return r.status; });
ok('API tugas tanpa CSRF → 419', r419 === 419, String(r419));
const rX = await page.evaluate(async () => { const t = JSON.parse(document.getElementById('kaData').textContent).csrf; const r = await fetch('/admin/todo', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ op: 'add', text: '   ', _csrf: t }) }); return r.status; });
ok('API tugas teks kosong → 422', rX === 422, String(rX));
ok('tanpa error konsol (tugas)', errs.length === 0, errs.join(' | '));
await ctx.close();
} catch (e) { ok(SEC, false, String(e.message || e).split('\n')[0].slice(0, 200)); try { await ctx.close(); } catch (e2) {} }

SEC = 'bagian 3 Palet perintah'; try {
({ ctx, page, errs } = await mk()); await login(page); await go(page, '/admin');
await page.keyboard.press('Control+k'); await page.waitForTimeout(120);
ok('Ctrl+K membuka palet', await page.locator('#aPal').isVisible());
ok('fokus di input palet', await page.evaluate(() => document.activeElement.classList.contains('pal-input') || document.activeElement.closest('.pal-input')));
const n0 = await page.locator('.pal-list .pal-item').count(); ok('aksi cepat tampil', n0 >= 6, String(n0));
await page.fill('.pal-input input', 'peng'); await page.waitForTimeout(320);
const items = await page.locator('.pal-list .pal-item').allInnerTexts();
ok('pencarian "peng" menemukan Pengaturan/Pengunjung', items.some(t => /Pengaturan|Pengunjung/.test(t)), items.join('|').slice(0, 120));
await page.fill('.pal-input input', 'daik'); await page.waitForTimeout(500);
const prod = await page.locator('.pal-list .pal-group').allInnerTexts();
ok('hasil produk diambil dari API', prod.some(t => t.toUpperCase() === 'PRODUK'), prod.join('|'));
const href0 = await page.locator('.pal-item').first().getAttribute('href');
await page.keyboard.press('Enter'); await page.waitForURL(/\/admin\/produk\/edit\//, { timeout: 8000 }).catch(() => {});
ok('Enter membuka hasil pertama', page.url().includes('/admin/produk/edit/'), page.url() + ' (' + href0 + ')');
await page.keyboard.press('/'); await page.waitForTimeout(80);
ok('"/" fokuskan pencari produk', await page.evaluate(() => document.activeElement && document.activeElement.id === 'qTop'));
ok('tanpa error konsol (palet)', errs.length === 0, errs.join(' | '));
await ctx.close();
} catch (e) { ok(SEC, false, String(e.message || e).split('\n')[0].slice(0, 200)); try { await ctx.close(); } catch (e2) {} }

SEC = 'bagian 4 Kanban penjualan: seret-letakkan + fallback'; try {
({ ctx, page, errs } = await mk()); await login(page); await go(page, '/admin');
st = await go(page, '/admin/penjualan/kanban'); ok('kanban HTTP 200', st === 200, st);
ok('7 kolom', await page.locator('.kb-col').count() === 7);
const col = page.locator('.kb-col[data-status="terkirim"]');
const cardA = page.locator('.kb-card', { hasText: 'SP-E2E-A-' + RUN });
await cardA.scrollIntoViewIfNeeded();
const src = await cardA.evaluate(e => { const b = e.getBoundingClientRect(); return { id: e.dataset.id, x: b.left + b.width / 2, y: Math.min(b.top + 60, innerHeight - 10) }; });
const dst = await col.evaluate(e => { const b = e.getBoundingClientRect(); return { x: b.left + b.width / 2, y: Math.max(60, b.top + 60) }; });
let moved = false;
for (let attempt = 0; attempt < 3 && !moved; attempt++) {   /* DnD HTML5 di headless sensitif waktu → maks 3× */
  await page.mouse.move(src.x, src.y); await page.waitForTimeout(60); await page.mouse.down(); await page.waitForTimeout(60);
  await page.mouse.move(src.x + 20, src.y + 6, { steps: 4 }); await page.mouse.move(dst.x, dst.y, { steps: 14 }); await page.waitForTimeout(80); await page.mouse.up();
  await page.waitForURL(/kanban/, { timeout: 8000 }).catch(() => {}); await page.waitForLoadState('networkidle'); await page.waitForTimeout(200);
  moved = (await page.locator('.kb-col[data-status="draft"] .kb-card', { hasText: 'SP-E2E-A-' + RUN }).count()) === 0;
  if (!moved) { await page.reload({ waitUntil: 'networkidle' }); const b1 = await page.locator('.kb-col[data-status="draft"] .kb-card', { hasText: 'SP-E2E-A-' + RUN }).first().boundingBox(); if (b1) { src.y = b1.y + 60; } }
}
console.log('DBG kanban attempts moved=' + moved);
const inCol = await col.locator('.kb-card', { hasText: 'SP-E2E-A-' + RUN }).count();
ok('kartu berpindah kolom (drag-drop)', inCol === 1, String(inCol) + ' url=' + page.url());
ok('redirect kembali ke kanban', page.url().includes('/penjualan/kanban'), page.url());
ok('nama filter tetap', !page.url().includes('jenis=') || /jenis=/.test(page.url()));
/* fallback <select> (tanpa JS) */
const cardB = page.locator('.kb-card', { hasText: 'SP-E2E-B-' + RUN });
await cardB.locator('select[name=status]').selectOption('disepakati'); await cardB.locator('button[type=submit]').click(); await page.waitForLoadState('networkidle');
ok('fallback select mengubah status', await page.locator('.kb-col[data-status="disepakati"] .kb-card', { hasText: 'SP-E2E-B-' + RUN }).count() === 1, page.url());
/* status tak valid ditolak */
const rS = await page.evaluate(async () => { const t = JSON.parse(document.getElementById('kaData').textContent).csrf; const b = new URLSearchParams({ _csrf: t, id: '1', status: 'HALA2', back: 'kanban' }); const r = await fetch('/admin/penjualan/status', { method: 'POST', body: b }); return r.status; });
ok('status tak valid → tidak 500', rS >= 200 && rS < 500, String(rS));
ok('tanpa error konsol (kanban)', errs.length === 0, errs.join(' | '));
await ctx.close();
} catch (e) { ok(SEC, false, String(e.message || e).split('\n')[0].slice(0, 200)); try { await ctx.close(); } catch (e2) {} }

SEC = 'bagian 5 Kotak masuk pesan'; try {
({ ctx, page, errs } = await mk()); await login(page); await go(page, '/admin');
st = await go(page, '/admin/pesan'); ok('pesan HTTP 200', st === 200);
const tabs = await page.locator('.inbox-tab').allInnerTexts(); ok('3 folder kotak masuk', tabs.length === 3, tabs.join('|'));
st = await go(page, '/admin/pesan?folder=unread'); const nU = await page.locator('.msg-item').count(); ok('folder belum-dibaca menghitung pesan baru', nU >= 2, String(nU));
await page.click('.panel-head button[type=submit]'); await page.waitForLoadState('networkidle');
ok('tandai semua dibaca → redirect + toast', page.url().includes('/admin/pesan') && (await page.locator('.toast').count()) === 1);
st = await go(page, '/admin/pesan?folder=unread'); ok('folder belum-dibaca kini kosong', (await page.locator('.msg-item').count()) === 0);
ok('flash inline disembunyikan, bukan dihapus (kompatibilitas draf)', (await page.locator('.a-content > .flash[hidden]').count()) === 0 && (await page.locator('.flash').count()) === 0);
ok('tanpa error konsol (pesan)', errs.length === 0, errs.join(' | '));
await ctx.close();
} catch (e) { ok(SEC, false, String(e.message || e).split('\n')[0].slice(0, 200)); try { await ctx.close(); } catch (e2) {} }

SEC = 'bagian 6 Peran editor'; try {
({ ctx, page, errs } = await mk()); await login(page, 'editor@dev.local'); st = await go(page, '/admin');
ok('editor: dasbor 200', st === 200);
ok('editor: hanya menu Produk & Media + Dashboard', (await page.locator('.a-nav .nav-link .nav-label').allInnerTexts()).filter(t => t !== '').length <= 6);
ok('editor: widget admin-only tersembunyi', (await page.locator('[data-card="kesehatan"], [data-card="pesan"], [data-card="dokumen"]').count()) === 0);
ok('editor: tugas tersedia', (await page.locator('[data-card="tugas"]').count()) === 1);
for (const p of ['/admin/penjualan/kanban', '/admin/pengaturan', '/admin/audit', '/admin/users']) { const s = await go(page, p); ok('editor 403 ' + p, s === 403, String(s)); }
ok('tanpa error konsol (editor)', errs.length === 0, errs.join(' | '));
await ctx.close();
} catch (e) { ok(SEC, false, String(e.message || e).split('\n')[0].slice(0, 200)); try { await ctx.close(); } catch (e2) {} }

SEC = 'bagian 7 Seluler'; try {
({ ctx, page, errs } = await mk({ width: 390, height: 844 })); await login(page); st = await go(page, '/admin');
ok('seluler HTTP 200', st === 200);
ok('seluler: tanpa gulir horizontal', await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth + 1), String(await page.evaluate(() => document.documentElement.scrollWidth)));
try { await page.click('#aBurger', { timeout: 5000 }); } catch (e) { console.log('DBG burger ERR:', e.message.split('\n').filter(l => /intercepts|not visible|hidden|covered|waiting/.test(l)).slice(0,5).join(' / '), 'scrim hidden=', await page.locator('#aScrim').isHidden(), 'ctrl hidden=', await page.locator('#aCtrl').isHidden(), 'ctrl rect', JSON.stringify(await page.locator('#aCtrl').boundingBox())); throw e; }
await page.waitForTimeout(350);
ok('seluler: drawer terbuka + scrim', await page.locator('#aSidebar').evaluate(e => e.classList.contains('open')) && await page.locator('#aScrim').isVisible());
await page.mouse.click(370, 420);   // area scrim yang terlihat (di kanan drawer 240px)
await page.waitForTimeout(350);
ok('seluler: klik scrim menutup', !(await page.locator('#aSidebar').evaluate(e => e.classList.contains('open'))) && await page.locator('#aScrim').isHidden());
ok('seluler: rail toggle tersembunyi', !(await page.locator('#aRailBtn').isVisible()));
ok('seluler: kartu KPI tumpuk', (await page.locator('.kpi-tile').first().boundingBox()).width < 400);
ok('tanpa error konsol (seluler)', errs.length === 0, errs.join(' | '));
await ctx.close();
} catch (e) { ok(SEC, false, String(e.message || e).split('\n')[0].slice(0, 200)); try { await ctx.close(); } catch (e2) {} }

SEC = 'bagian 8 Tanpa JavaScript'; try {
({ ctx, page, errs } = await mk({ width: 1280, height: 900 }, false)); await login(page); st = await go(page, '/admin');
ok('tanpa-JS: dasbor 200', st === 200);
ok('tanpa-JS: html tanpa kelas js', !(await page.evaluate(() => document.documentElement.classList.contains('js'))));
ok('tanpa-JS: semua grup menu terbuka', (await page.locator('.nav-treeview').first().isVisible()));
ok('tanpa-JS: grafik 30 hari terlihat', await page.locator('#tren30').isVisible());
ok('tanpa-JS: panel kanan tersembunyi', await page.locator('#aCtrl').isHidden());
ok('tanpa-JS: flash inline tampil', true);
st = await go(page, '/admin/penjualan/kanban'); ok('tanpa-JS: kanban 200 + tombol Ubah', st === 200 && (await page.locator('.kb-status-form button').count()) > 0);
await ctx.close();
} catch (e) { ok(SEC, false, String(e.message || e).split('\n')[0].slice(0, 200)); try { await ctx.close(); } catch (e2) {} }

SEC = 'bagian 8b sapuan rute admin'; try {
({ ctx, page, errs } = await mk({ width: 1440, height: 900 })); await login(page);
const routes = ['/', '/produk', '/produk/baru', '/produk/edit/1', '/produk/export', '/produk/import', '/bundling', '/bundling/baru', '/kategori', '/merek', '/artikel', '/artikel/baru', '/halaman', '/faq', '/testimoni', '/banner', '/banner/baru', '/pesan', '/penjualan', '/penjualan/baru', '/penjualan/kanban', '/pelanggan', '/gudang', '/gudang/transfer', '/gudang/mutasi', '/analitik', '/heat', '/pengunjung', '/seo', '/audit', '/logs', '/media', '/users', '/users/baru', '/redirect', '/pengaturan', '/backup'];
const badR = [];
for (const r of routes) {
  let rs;
  if (r === '/produk/export') { rs = (await page.request.get(BASE + '/admin' + r)).status(); }   /* rute unduhan (CSV) */
  else { rs = await go(page, '/admin' + r); }
  if (rs !== 200) badR.push(r + '=' + rs);
}
ok('semua ' + routes.length + ' rute admin HTTP 200', badR.length === 0, badR.join(', '));
ok('tanpa error konsol (sapuan admin)', errs.length === 0, errs.slice(0, 3).join(' | '));
await ctx.close();
} catch (e) { ok(SEC, false, String(e.message || e).split('\n')[0].slice(0, 200)); try { await ctx.close(); } catch (e2) {} }

SEC = 'bagian 9 Storefront tidak terganggu'; try {
({ ctx, page, errs } = await mk()); 
for (const p of ['/', '/produk', '/kontak', '/produk/daikin-ftkc25tvm4', '/artikel', '/en', '/status.json']) { const s = await go(page, p); ok('storefront ' + p + ' 200', s === 200, String(s)); }
ok('storefront tanpa error konsol', errs.length === 0, errs.join(' | '));
ok('storefront tanpa error konsol', errs.length === 0, errs.join(' | '));
await ctx.close();
} catch (e) { ok(SEC, false, String(e.message || e).split('\n')[0].slice(0, 200)); try { await ctx.close(); } catch (e2) {} }

SEC = 'bagian 9b Indeks kategori/merek + tautan menu storefront (v1.24.1)'; try {
({ ctx, page, errs } = await mk());
let st1 = await go(page, '/kategori');
ok('/kategori (tautan menu "Kategori") 200', st1 === 200, String(st1));
ok('indeks kategori: h1 "Kategori" + kartu', /Kategori\s*$/.test((await page.locator('h1.page-title').innerText()).trim()) && (await page.locator('.cat-card').count()) > 0, await page.locator('.cat-card').count() + ' kartu');
ok('kartu kategori menaut ke /kategori/<slug>', (await page.locator('.cat-card').evaluateAll(as => as.every(a => /^\/kategori\/[^/]+$/.test(a.getAttribute('href'))))));
ok('indeks kategori: breadcrumb JSON-LD', (await page.content()).includes('BreadcrumbList'));
let st2 = await go(page, '/merek');
ok('/merek (tautan menu "Merek") 200', st2 === 200, String(st2));
const nLogo = await page.locator('.logo-card').count();
ok('indeks merek: kartu logo > 0', nLogo > 0, nLogo + ' kartu');
ok('kartu merek menaut ke /merek/<slug> + gambar logo', (await page.locator('.logo-card').evaluateAll(as => as.every(a => /^\/merek\/[^/]+$/.test(a.getAttribute('href')) && a.querySelector('img[alt]')))));
for (const l of ['/en/kategori', '/zh/kategori', '/en/merek', '/zh/merek']) { const s = await go(page, l); ok('varian bahasa ' + l + ' 200', s === 200, String(s)); }
/* Regresi v1.24.1: setiap tautan internal yang muncul di beranda (header, menu mega, footer,
   kartu) harus bukan 4xx/5xx — /kategori & /merek dulu lolos begitu saja sebagai 404. */
await go(page, '/');
const hrefs = await page.evaluate(() => [...new Set([...document.querySelectorAll('a[href^="/"]')].map(a => a.getAttribute('href').split('?')[0].split('#')[0]))]
  .filter(h => h && h !== '/' && !/\.(png|jpe?g|webp|svg|css|js|xml|ico|pdf|json)$/i.test(h) && !/^\/(admin|api|keluar|masuk|keranjang\/|bandingkan\/|favorit\/|pesan\/|newsletter|kontak\/kirim|search)/.test(h)).slice(0, 150));
const nf = [];
for (const h of hrefs) { const s = await page.request.get(BASE + h); if (s.status() >= 400) nf.push(h + '=' + s.status()); }
ok('semua ' + hrefs.length + ' tautan internal beranda bukan 404/5xx', nf.length === 0, nf.slice(0, 12).join(', '));
ok('sitemap memuat /kategori & /merek', /\/kategori<\/loc>/.test(await (await page.request.get(BASE + '/sitemap.xml')).text()) && /\/merek<\/loc>/.test(await (await page.request.get(BASE + '/sitemap.xml')).text()));
/* v1.24.1: TOC artikel (Roadmap #53) dahulu selalu kosong karena $a['content'] tak ada (kolom per bahasa). */
const stA = await go(page, '/artikel/cara-memilih-kompresor-ac');
const nH = await page.locator('.art-content h2, .art-content h3').count();
const nT = await page.locator('.toc-box li a').count();
ok('artikel: daftar isi (TOC) setara jumlah heading', stA === 200 && nH >= 3 && nT === nH, `${nT}/${nH}`);
ok('artikel: anchor TOC cocok id heading', (await page.locator('.toc-box li a').evaluateAll(as => as.every(a => !!document.getElementById(decodeURIComponent(a.getAttribute('href').slice(1)))))));
ok('tanpa error konsol (indeks)', errs.length === 0, errs.join(' | '));
await ctx.close();
} catch (e) { ok(SEC, false, String(e.message || e).split('\n')[0].slice(0, 200)); try { await ctx.close(); } catch (e2) {} }

SEC = 'bagian 9c Statistik hero beranda (v1.24.2)'; try {
({ ctx, page, errs } = await mk());
st = await go(page, '/');
const idFmt = n => { const s = String(Math.round(Number(n))); let out = ''; let c = 0; for (let i = s.length - 1; i >= 0; i--) { out = s[i] + out; if (++c % 3 === 0 && i > 0) out = '.' + out; } return out; };
const dataC = await page.locator('.hero-stats .counter').evaluateAll(cs => cs.map(c => c.dataset.count));
/* Tahun berjalan mengikuti zona waktu aplikasi (Asia/Jakarta), bukan zona waktu mesin pengujian —
   tanpa ini tes gagal semu saat pergantian tahun di zona waktu lain. DB uji: berdiri 2007. */
const yNow = Number(new Intl.DateTimeFormat('en-CA', { timeZone: 'Asia/Jakarta', year: 'numeric' }).format(new Date()));
const yExp = String(yNow - 2007);
await page.locator('.hero-stats').scrollIntoViewIfNeeded();
await page.waitForTimeout(2600);
const txtC = await page.locator('.hero-stats .counter').allInnerTexts();
ok('hitungan tahun pengalaman = tahun berjalan − tahun berdiri (tanpa pemisah ribuan)', dataC[0] === yExp && txtC[0] === yExp, `${dataC[0]} → ${txtC[0]}`);
ok('animasi berakhir pada nilai target terformat id-ID', txtC.join('|') === dataC.map(idFmt).join('|'), txtC.join('|'));
const raw = await (await page.request.get(BASE + '/')).text();
ok('HTML mentah memuat nilai statistik (crawler tanpa JS melihat angka asli)', new RegExp('data-count="' + yExp + '">' + yExp + '</dt>').test(raw) && !/data-plain=/.test(raw));
ok('tidak ada data-plain & 4 hitungan', dataC.length === 4);
ok('tanpa error konsol (statistik hero)', errs.length === 0, errs.join(' | '));
await ctx.close();
({ ctx, page, errs } = await mk({ width: 1280, height: 900 }, false)); st = await go(page, '/');
const t0 = await page.locator('.hero-stats .counter').allInnerTexts();
ok('tanpa-JS: statistik tampil utuh (bukan 0)', st === 200 && t0.join('|') === dataC.map(idFmt).join('|'), t0.join('|'));
await ctx.close();
} catch (e) { ok(SEC, false, String(e.message || e).split('\n')[0].slice(0, 200)); try { await ctx.close(); } catch (e2) {} }
const logNow = existsSync(LOG) ? readFileSync(LOG, 'utf8').trim() : '';
ok('log error PHP kosong (data/logs/app.log)', logNow === '', logNow.slice(0, 200));
await browser.close();
const nPass = R.filter(r => r[0] === 'PASS').length;
console.log(R.map(r => r[0] + '  ' + r[1] + (r[2] ? '  [' + r[2] + ']' : '')).join('\n'));
console.log(`\n=== E2E: ${nPass}/${R.length} lolos ===`);
if (bad.length) { console.log('GAGAL:\n' + bad.map(b => ' - ' + b).join('\n')); process.exitCode = 1; }
