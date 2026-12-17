# 📔 WORKLOG — KOMPRESA CMS

> **Aturan resmi (permintaan pemilik, 2026-12-18):** setiap perubahan — sekecil apa pun — WAJIB dicatat di sini. Satu entri per sesi kerja, berisi: tanggal, versi, daftar perubahan per file, bukti pengujian, dan hasil verifikasi. Dipakai bersama CHANGELOG.md (yang berfokus pada rilis) dan docs/ROADMAP-99.md (status langkah).

---

## Sesi 2026-12-18 — Rilis v1.4.0 «JALAK BALI»

**Lingkup:** melanjutkan phase Roadmap yang belum selesai (Fase 1 Keamanan + quick win Fase 4/5/7/8/9) dan memperbaiki semua bug yang ditemukan lewat pengujian runtime sungguhan (PHP 8.3.14 + SQLite di sandbox, server `php -S router.php`, smoke test 15 poin).

**Metode pengujian:** php -l seluruh repo · node --check JS · validasi JSON · smoke test `tools/smoke_test.php` · uji login/role admin via curl (CSRF cookie jar) · uji fitur baru per fitur · uji `tools/minify.php` · `tools/check_links.php` (500 URL, 0 rusak) · build-demo statis (spot check).

### 12:40 — Audit awal & penemuan bug

| Temuan | Bukti | Lokasi |
|---|---|---|
| BUG-1: `/en/` & `/zh/` mengembalikan 404 | smoke test: `Home (EN) [200] → 404`, `Home (ZH) [200] → 404` | `index.php` (strip prefix dibatasi `sublang_on()`) |
| BUG-2: maintenance mode tidak bisa dimatikan dari UI | skrip uji: setelah simpan Pengaturan tanpa checkbox → `maintenance` tetap `'1'` | `admin/index.php` handler `/pengaturan` |
| BUG-3: smoke test berhenti prematur | `break 2` di loop marker memotong semua pemeriksaan berikutnya | `tools/smoke_test.php` |
| BUG-4: handler `/status.json` duplikat (dead code) | blok kedua tak terjangkau setelah `exit` blok pertama | `index.php` |
| BUG-5: nama cache SW usang `kompresa-v1.0.1` | `assets/sw.js` tidak pernah di-naikkan sejak v1.0.1 | `assets/sw.js` |
| BUG-6 (hardening): handler Pengaturan menyimpan SEMUA kunci POST | `foreach ($_POST as $k => $v)` tanpa whitelist | `admin/index.php` |
| BUG-7 (saat dev v1.4.0): 404 tercatat sebagai pageview | guard static memblokir catatan kind '404' setelah hit 'page' pre-router | `app/models.php` `view_stats_hit()` |

### 12:55 — Perbaikan bug (7 file)

- `index.php` — BUG-1: prefix `/en/` `/zh/` kini **selalu** diterima (setting `sublang_urls` hanya mengatur bentuk URL yang dihasilkan, bukan penerimaan); BUG-4: hapus blok `/status.json` duplikat; `/status.json` kini memuat `codename`.
- `admin/index.php` — BUG-2: checkbox `maintenance` disimpan eksplisit `'0'` saat tidak dicentang; BUG-6: handler `/pengaturan` kini **whitelist** kunci (47 kunci form).
- `tools/smoke_test.php` — BUG-3: `break 2` → `break` (satu pemeriksaan gagal tidak lagi menghentikan sisanya).
- `assets/sw.js` — BUG-5: cache name mengikuti versi (`kompresa-v1.4.0`).
- `app/models.php` — BUG-7: guard static per kind + kompensasi hapus pageview URL mati saat `not_found_404()`.
- `app/bootstrap.php` — versi 1.3.0 → **1.4.0**, codename **JALAK BALI**, ASSET_VER 1.4.0.
- `VERSION` — `v1.4.0 (JALAK BALI)`.

### 13:10 — Roadmap Fase 1: Keamanan & Fondasi

- **#5 Session hardening** — `app/helpers.php` `admin_require()`: idle timeout 60 menit (config `admin_idle_minutes`, min 5); `admin/index.php` login set `$_SESSION['admin_last_active']`; `admin/views/login.php` pesan `?idle=1`; aksi `logout-idle` masuk audit.
- **#6 Viewer log aktivitas** — `admin/index.php` rute `/audit`; `admin/views/audit.php` BARU (filter q/aksi/entitas/dari/sampai + pagination); `app/models.php` `admin_audit_list()`; nav sidebar `admin/layout.php` + item 'Log Aktivitas'.
- **#8 Hardening upload** — `app/helpers.php` `handle_image_upload()`: tolak > 5 MB; `data/uploads/.htaccess` BARU (php engine off + FilesMatch tolak skrip); `.gitignore` diubah agar `.htaccess` ikut repo (`data/uploads/*` + `!data/uploads/.htaccess`).
- **#9 robots anti-bot** — `app/seo.php` `robots_txt()`: blokir 9 scraper SEO agresif (toggle `seo_robots_block_scrapers`) + Crawl-delay 0–30 dtk (setting `seo_robots_delay`); `admin/views/seo.php` 2 field baru; handler `/seo/simpan` menyimpan keduanya; Disallow `/cek-kompresa.php` `/fix-kompresa.php`.

### 13:30 — Roadmap Fase 4/5: Katalog & UX

- **#33 Status ketersediaan** — `app/schema.php` kolom `products.availability` (CREATE + migrasi DB lama); `admin/index.php` simpan `availability`; `admin/views/form-product.php` dropdown; `views/partials/product-card.php` + `views/product.php` badge 3 warna (ok/pre/no); `views/catalog.php` + `index.php` filter `?avail=`; `app/models.php` `catalog_query()` filter avail (fallback baris lama = ready).
- **#36 Duplikasi 1-klik** — `admin/index.php` rute POST `/produk/duplikat/{id}` (slug unik `-copy`, draft, SKU `-COPY`, views/sold/featured di-reset); `admin/views/list.php` tombol ⧉.
- **#46 Dark mode** — `assets/css/kompresa.css` blok `html[data-theme="light"]` (token + 20 komponen); `views/partials/header.php` tombol `#themeToggle`; `assets/js/kompresa.js` init localStorage → prefers-color-scheme → toggle; meta theme-color ikut; kunci lang `theme_toggle`.
- **#87 Zoom galeri** — `views/product.php` tombol zoom + markup lightbox; `assets/js/kompresa.js` wheel/drag/dblclick/pinch/Esc; CSS `.pd-lightbox` dsb.
- **#88 Pull-to-refresh** — `assets/js/kompresa.js` indikator `.ptr-indicator` (refresh >70px, hanya sentuh, hormat reduced-motion); CSS.

### 13:50 — Roadmap Fase 7/8: Analitik & DevOps

- **#64 Pageview harian** — `app/schema.php` tabel `view_stats` + unique index; `app/models.php` `view_stats_hit()` (upsert MySQL/SQLite, skip UA internal `KOMPRESA-CMS/`, skip GET-saja); `index.php` hook pre-router + `not_found_404()` kompensasi.
- **#61/#65/#66 Analitik admin** — `app/models.php` `admin_trend_30()` `admin_top_content()` `admin_funnel_7()`; `admin/index.php` rute `/analitik` (+`?export=csv`); `admin/views/analitik.php` BARU (SVG 720×160 3 seri, top konten 7 hari, funnel + rasio); `admin/views/dashboard.php` panel tren 7 hari + link; nav 'Analitik'.
- **#63 UTM WA** — `app/helpers.php` `wa_link($n, $t, $utm)`; semua tombol WA storefront (kartu, detail, widget, bottom-nav, header) kini bawa `utm_source=wa&utm_medium=web&utm_campaign=<route>`.
- **#74 Secrets** — `app/bootstrap.php` parser `env_file` (KOMPRESA_DB_HOST/_PORT/_NAME/_USER/_PASS + KOMPRESA_DEBUG); `config-sample.php` dokumentasi `env_file` + `admin_idle_minutes`.
- **#75 Installer gate** — `install.php` menolak PHP < 8.0 sebelum step 1 (halaman 503 trilingual + petunjuk cPanel Select PHP Version).

### 14:05 — Roadmap Fase 9: PWA

- **#82 Offline** — `assets/offline.html` BARU (trilingual, deteksi navigator.language); `assets/sw.js` precache offline + fallback `HTML → cache → offline`.

### 14:15 — Konten & bahasa

- `lang/id.php` `lang/en.php` `lang/zh.php` — 9 kunci baru × 3 bahasa: `theme_toggle`, `availability`, `avail_ready`, `avail_preorder`, `avail_out`, `filter_availability`, `zoom_open`, `zoom_hint`, `a_duplicate`.
- `assets/dist/kompresa.min.css|js` — regenerasi via `tools/minify.php` (CSS 59.5→55.0 KB, JS 33.4→24.5 KB).

### 14:25 — Dokumentasi

- `CHANGELOG.md` — entri lengkap 1.4.0 (Added/Notes/Fixed).
- `docs/ROADMAP-99.md` — 17 langkah ditandai live sejak v1.4.0; header batch terakhir; total **26/99**.
- `README.md` — badge versi, tabel Riwayat Rilis dilengkapi v1.0.1–v1.4.0, fitur baru di Peta Fitur, hitungan roadmap, footer versi.
- `docs/WORKLOG.md` — file ini (BARU, permintaan pemilik).
- `docs/PANDUAN-OPS.md` — bagian secrets env-file.

### 14:40 — Bukti pengujian (semua hijau)

```
php -l seluruh repo        → PHP_LINT_ALL_OK
node --check kompresa.js   → JS_OK          node --check sw.js → OK
smoke_test 15 poin         → ✓ SEMUA LOLOS (15/15, termasuk /en/ /zh/ yang dulu 404)
BUG-2 fix                  → maintenance '0' setelah simpan tanpa checkbox; kunci asing POST ditolak (whitelist)
Analitik                   → /admin/analitik SVG OK; CSV export OK; funnel OK; dashboard tren OK
Audit                      → filter aksi/entitas OK; editor → 403 OK
Duplikasi                  → #740 sku FTKC25TVM4-COPY published=0 OK
Ketersediaan               → kolom preorder + badge Pre-Order + filter ?avail=preorder OK
robots.txt                 → SemrushBot blocked + Crawl-delay: 5 + GPTBot dibuka OK
UTM WA                     → utm_source=wa&utm_medium=web&utm_campaign=produk%2F... OK
view_stats                 → page 3 hits; 404 2 hits; URL mati 0 pageview (kompensasi OK)
check_links                → 500 URL diperiksa, 0 rusak
minify                     → dist 1.4.0 OK
build-demo                 → index statis berisi themeToggle OK (spot check)
Role editor                → /audit /analitik /seo 403 OK; /produk 200 OK
```

**Status akhir sesi:** 26/99 langkah roadmap + 4 paket penjualan. Berikutnya (usulan): #34 CSV import, #35 bulk edit, #7 OTP (butuh SMTP), #76 docker, #80 migrasi formal, #89 API publik.

---

### Format entri berikutnya (template)

```markdown
## Sesi YYYY-MM-DD HH:MM — <tujuan singkat> (versi)
**Perubahan per file:** <file> — <apa yang berubah & kenapa>
**Bukti pengujian:** <perintah + hasil>
**Status roadmap:** <langkah yang selesai/bertambah>
```

> Setiap commit WAJIB menyebut entri worklog yang relevan di pesan commitnya.
