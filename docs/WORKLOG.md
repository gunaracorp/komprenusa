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

---

## Sesi 2026-12-18 07:20–08:35 — Batch v1.5.0 «NURI HIJAU» (v1.5.0)

**Tujuan:** lanjutkan roadmap — katalog & integrasi (11 langkah) + semua bug yang tertangkap saat pengujian runtime. Perubahan terkecil pun dicatat di sini sesuai aturan pemilik.

### 07:22 — Fondasi: migration system formal (#80)

- `app/migrations.php` BARU — registry migrasi berbasis versi (`migrations_registry()`, `migrations_run()`, `migrations_status()`), tabel ledger `migrations (mid, ran_at, note)`, idempoten (sudah jalan → dilewati).
- 4 migrasi awal: `202612180001-baseline` (penanda v1.4.0), `202612180002-published-at` (kolom products.published_at + NORMALISASI articles.published_at int→ISO), `202612180003-article-cat` (kolom articles.cat), `202612180004-api-rate` (tabel api_rate + unique index ip,slot).
- `migrate.php` BARU (root) — CLI runner: `php migrate.php` / `--status`; keluaran status per migrasi.
- `app/bootstrap.php` — require migrations.php + `migrations_run()` otomatis tiap request (try-catch, gagal tak bikin 500).

### 07:25 — Jadwal publikasi (#54) + normalisasi tanggal

- `app/models.php` — `pub_sql($alias)` (syarat published_at ≤ sekarang; NULL/'' = tampil); dipasang di `catalog_query()`, `product_by_slug()`, `product_related()`, `home_featured/newest/bestsellers()`, `search_suggest()`, `articles_list()` (+param $cat), `article_by_slug()`, `article_related()`, `article_cats()`.
- `app/schema.php` — CREATE TABLE products kini memuat `published_at VARCHAR(30) NULL`; articles kini memuat `cat VARCHAR(80) DEFAULT ''` (instalasi fresh).
- `admin/views/form-product.php` — field datetime-local "Jadwal publikasi" + penjelasan.
- `admin/index.php` `/produk/simpan` — simpan `published_at` (datetime-local → date('c')).
- `app/seo.php` — sitemap.xml (artikel), sitemap_product_files(), sitemap_products_xml(), sitemap_gambar_xml(), feed_xml() kini sadar jadwal.
- `index.php` — katalog `noindex` juga saat filter facet aktif.

### 07:30 — Facet spesifikasi (#31)

- `app/models.php` — `catalog_facets()` (nilai + hitungan utk kunci tipe & refrigerant dari data nyata, cache 60 mnt via cache_set('facets_v1'), maks 24 nilai); `catalog_query()` terima filter `tipe` & `ref` (pattern JSON `%"refrigerant":"r32"%`, nilai dibersihkan dari `" \ % _` anti-injeksi pattern).
- `index.php` route /produk — param `tipe`/`ref` + kirim `$facets` ke view.
- `views/catalog.php` — 2 dropdown facet baru dgn hitungan; `buildUrl` mempertahankan facet; **BUG-8**: dead filter min/max dihapus dari `$f` & buildUrl.

### 07:35 — Perbandingan produk (#32)

- `views/partials/product-card.php` — tombol ⚖ `data-cmp` (sku/slug/name).
- `views/compare.php` BARU — kerangka + #cmpWrap/#cmpTable/#cmpEmpty.
- `assets/js/kompresa.js` — modul compare (CKEY2=kompresa_cmp_v1, maks 3, cmpBar mengambang, klik toggle, halaman /bandingkan fetch /api/v1/produk/{slug}.json → tabel union specs + stok + WA); fallback pesan di mode statis; teks 3 bahasa (CMPL).
- `assets/css/kompresa.css` — `.p-cmp`, `.cmp-bar`, `.cmp-scroll`, responsif.

### 07:40 — TOC + kategori artikel (#53)

- `app/helpers.php` — `markdown()` heading kini beri `id="h-slug"`; `toc_items()` ekstrak ##/### dgn id konsisten; `art_ts()` (tanggal campur int/ISO → timestamp benar, BUG-1).
- `views/article.php` — TOC box bila ≥3 heading + breadcrumb kategori; `views/articles.php` — chip filter kategori (+Semua), tanggal via art_ts.
- `admin/index.php` simpan artikel — kolom `cat`; `admin/views/form-generic.php` — input cat + datetime-local jadwal (default now).

### 07:45 — Import/Export CSV (#34)

- `admin/index.php` — rute `/produk/export` (CSV 23 kolom, BOM UTF-8, audit) & `/produk/import` (GET form + POST: file/textarea, header wajib slug+name_id, mode upsert/replace, transaksi penuh + rollback, maks 2000 baris, laporan baris ditolak, khusus super admin). BUG fix saat coding: closure `$get` pakai isset()-ekspresi (syntax error PHP 8) → diganti fungsi biasa.
- `admin/views/import-produk.php` BARU — form import 2 langkah + penjelasan mode.
- `admin/views/list.php` — tombol ⬇ CSV & ⬆ Import di panel-head (entity produk).

### 07:50 — Bulk edit (#35)

- `admin/index.php` — rute POST `/produk/bulk`: 8 aksi (publish, draft, featured, unfeatured, availability, category, brand, delete), IN-placeholder parameterized, audit `bulk-<aksi>`; **BUG fix**: `ids` JSON string di-decode (dulu cast ke array → 0 produk); fix lain: `array_fill(0,n,null)` nyasar di execute() dihapus.
- `admin/views/list.php` — kolom checkbox + pilih-semua + panel form bulk + JS kecil (kumpulkan id → JSON, konfirmasi delete); `$bulkCats`/`$bulkBrands` dikirim dari rute /produk (ditambah di admin/index.php + kolom list 'Publikasi').

### 07:55 — API publik v1 (#89) + OpenAPI (#98)

- `app/models.php` — `api_product_dto()` (TANPA harga), `api_products_list()`, `api_product_detail()`, `api_rate_check()` (60/menit/IP upsert slot menit + pembersihan 1/20), `api_rate_remaining()`, `api_key_ok()` (setting api_key; header X-API-Key atau ?key=; hash_equals).
- `index.php` — `api_json()` (header JSON+noindex+CORS+cache 300) & `api_v1_dispatch()` — /api/v1/produk.json, /api/v1/produk/{slug}.json, /api/v1/kategori.json, /api/v1/merek.json, 404 terstruktur + docs.
- `docs/openapi.yaml` BARU — OpenAPI 3.1 lengkap (4 path, schemas Product/Error, respons 401/404/429, parameter apiKey).
- `views/api-docs.php` BARU — halaman dokumentasi 3 bahasa + tabel endpoint + link openapi.
- `admin/views/settings.php` + whitelist — field Kunci API publik.
- `app/seo.php` robots_txt — Disallow /api/, /bandingkan, /migrate.php.
- **BUG-9 v1.5.0-dev (tertangkap uji)**: sitemap 500 `no such column: p.published_at` — pub_sql dipanggil dgn alias di query tanpa alias → `pub_sql()` kini alias opsional (default '').
- **BUG-10 v1.4.0 (tertangkap uji)**: `admin/views/dashboard.php` max(1, ...array_slice(...,true)) → spread kunci string = named params = 500 SEMUA admin. array_values() ditambah.

### 08:05 — PWA (#84 #85)

- `tools/build_splash.php` BARU — generator 7 splash iOS (GD, latar #0b1120 + logo tengah); file `assets/img/brand/splash-<w>x<h>.png` digenerate & di-commit.
- `views/layout.php` — 7 `<link rel="apple-touch-startup-image">` ber-media-query (is_file guard) + manifest href kini `/manifest.webmanifest`.
- `index.php` — rute `/manifest.webmanifest` dinamis; `app/helpers.php` — `pwa_manifest()` (base statis + shortcuts 3 kategori terpopuler dari view_stats 30 hari, fallback kategori sort + cache 1 jam).
- `assets/sw.js` — cache `kompresa-v1.5.0`, precache manifest dinamis (BUG-6: path lama /assets/…).

### 08:15 — Smoke test & pengujian

- `tools/smoke_test.php` — **BUG-5 fix**: mismatch HTTP dulu fail++ SENYAP (3 sitemap 500 tak terlihat) → kini tercetak; +6 pemeriksaan baru (API produk/kategori/404, api-docs, openapi, bandingkan) + manifest dinamis → total 21 poin.
- Skrip uji BARU di luar repo: `scripts/uji-batch-15.sh` (14 cek kustom: API, facet, halaman baru, kebijakan tanpa harga di API, produk jadwal tak tampil), `scripts/uji-admin-15.sh` (6 cek: login, export 740 baris, import upsert + restore, bulk draft→publish, API key 401/200, rate limit 429 di req ke-61).

### 08:30 — Aset & versi

- `assets/img/brand/splash-*.png` — 7 file BARU (52–263 KB).
- `assets/dist/kompresa.min.css|js` — regenerasi (CSS 61.5→56.7 KB, JS 39.9→29.4 KB).
- `lang/id.php en.php zh.php` — 9 kunci baru × 3: facet_tipe, facet_refrigerant, cmp_title, cmp_desc, cmp_add, cmp_clear, cmp_empty, toc_title. **BUG fix**: penutup array `],` → `];`.
- `VERSION` — `v1.5.0 (NURI HIJAU)`; `app/bootstrap.php` — 1.4.0→**1.5.0**, codename NURI HIJAU, ASSET_VER 1.5.0.

### 08:32 — Dokumentasi

- `CHANGELOG.md` — entri 1.5.0 (11 Added, 10 Fixed, Notes roadmap 37/99).
- `docs/ROADMAP-99.md` — 11 langkah ditandai live sejak v1.5.0; header batch terakhir; total **37/99**.
- `README.md` — badge v1.5.0 NURI HIJAU, baris riwayat rilis, hitungan roadmap 37/99, footer versi.
- `docs/WORKLOG.md` — file ini.

### 08:34 — Bukti pengujian (semua hijau)

```
php -l 69 file repo         → PHP_LINT_ALL_OK (PHP 8.3.13 statis)
node --check kompresa.js    → JS_OK          node --check sw.js → SW_OK
php migrate.php             → 4 migrasi jalan; run-2: 4 dilewati (idempoten)
verifikasi DB               → products.published_at ✓ articles.cat ✓ api_rate ✓
                              articles.published_at dinormalkan int→ISO ✓
migrate.php --status        → [x] 4/4
uji kustom 14 poin          → 14 pass / 0 fail
  - API v1 5 endpoint (produk, detail, kategori, merek, 404 terstruktur)
  - facet ?tipe=scroll & ?ref=R32 → 200
  - /bandingkan /api-docs /openapi.yaml /manifest.webmanifest (shortcuts dinamis) → 200
  - API bebas harga (grep '"price"' → kosong)
  - produk jadwal +30 hari TIDAK tampil di katalog
smoke_test resmi            → ✓ SEMUA LOLOS (21/21, termasuk 3 sitemap yang dulu 500)
uji admin 6 poin            → 6 pass / 0 fail
  - export CSV 740 baris; import upsert ubah nama+availability lalu dipulihkan
  - bulk edit draft→publish #1 (0→1) dengan ids JSON
  - API key: tanpa 401 / header 200 / ?key= 200; rate limit 429 tepat req ke-61
role editor                 → bulk 403 ✓ import 403 ✓ dashboard 200 (setelah BUG-10 fix)
TOC                         → toc_items & anchor markdown sinkron (h-slug sama)
build splash                → 7 file ✓   minify → dist 1.5.0 ✓
```

**Status akhir sesi:** 37/99 langkah roadmap + 4 paket penjualan. Berikutnya (usulan): #37 riwayat harga, #38 tag produk, #40 QR per produk, #59 testimoni foto + aggregateRating, #68 laporan mingguan email, #76 docker dev.

