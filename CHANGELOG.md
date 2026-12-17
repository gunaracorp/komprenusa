# Changelog — KOMPRESA CMS

Format: [Keep a Changelog 1.1.0](https://keepachangelog.com/id/1.1.0/) · SemVer 2.0.0 · zona waktu Asia/Jakarta.

## [1.3.0] — 2026-12-17 (MURAI BATU)

### Added
- **Paket Penjualan (permintaan pemilik)** — modul admin **Penjualan**: **Surat Penawaran**, **Invoice**, dan **Faktur Jalan** siap-cetak PDF dengan penulis PDF murni-PHP sendiri (`app/pdf.php`, tanpa dependensi); nomor otomatis `KN-PEN/INV/SJ-YYYYMMDD-NNN`, baris item dinamis, **harga opsional** per kebijakan tanpa harga publik (baris tanpa harga = "sesuai kesepakatan"; faktur jalan selalu tanpa harga), status dokumen, tanda tangan, instruksi pembayaran dari Pengaturan (bank/rekening/a.n.), dan tombol kirim-teks WhatsApp per pelanggan. PDF hanya bisa di-stream oleh admin.
- **Backup database harian (Roadmap #4)**: `tools/backup_cron.php` — mysqldump|gzip dengan fallback dump PDO murni-PHP; SQLite via `VACUUM INTO`; retensi 7 hari. Panduan cron: `docs/PANDUAN-OPS.md`.
- **Smoke test post-deploy (Roadmap #71)**: `tools/smoke_test.php` — 15 pemeriksaan (3 bahasa, katalog, detail produk tombol WA, 4 sitemap, robots, feed, admin login, 404, manifest, SW) + endpoint baru **`/status.json`** (cek kesehatan DB ringan).
- **CI lint GitHub Actions (Roadmap #77)**: `.github/workflows/lint.yml` — `php -l` seluruh repo + `node --check` JS + validasi JSON di setiap push.
- **Uptime monitor (Roadmap #78)**: `scripts/uptime_monitor.py` — ping `/status.json` tiap 15 menit via cron, alert Telegram saat down ≥2× berturut-turut dan saat pulih.
- **Error log terpusat (Roadmap #79)**: handler error/exception/fatal global → `data/logs/app.log` (JSON per event) + viewer **/admin/logs** (super admin, tombol bersihkan).

### Notes
- Roadmap #42 (Invoice PDF otomatis) terpenuhi oleh modul Penjualan — invoice standalone; keranjang→WA draft order tetap seperti semula.

## [1.2.0] — 2026-12-17 (CENDERAWASIH)

> **🔒 Kebijakan produk dicatat (PT Sentra Indoklima):** situs TANPA harga publik & TANPA fitur checkout — fokus jualan kompresor AC & sparepart, semua penawaran langsung via WhatsApp. Kolom harga DB tetap hanya untuk internal admin. Item roadmap yang butuh harga publik (#70, #90, #91, #92, #96) ditunda (⏸).

### Added
- **Sitemap index siap 20.000 SKU (Roadmap #18)**: `sitemap.xml` kini berisi URL core, produk dipecah ke `sitemap-produk-1..N.xml` (5.000/berkas), ditambah `sitemap-index.xml`; robots.txt mengarah ke index; SEO Center menampilkan jumlah berkas.
- **Image sitemap (Roadmap #25)**: `sitemap-gambar.xml` dengan `image:loc` + `image:title` + `image:caption` untuk Google Images.
- **Schema LocalBusiness/Store penuh (Roadmap #23)**: `openingHoursSpecification` terstruktur (override via setting `business_hours_spec`), `priceRange` HANYA bila diisi eksplisit (kosong = tidak dikirim, sesuai kebijakan), `sameAs` + Tokopedia, `contactPoint` dobel dibersihkan.
- **Schema VideoObject per produk (Roadmap #24)**: kolom `video_url` + field di form produk + badge "Video Produk" di galeri + JSON-LD.
- **Validator hreflang & canonical (Roadmap #22)**: tombol di SEO Center mem-fetch 7 halaman kunci × 3 bahasa dari domain aktif dan membandingkan dengan nilai yang seharusnya — laporan tabel OK/✘.
- **Redirect manager upgrade (Roadmap #21)**: halaman Redirect khusus — uji URL langsung (lookup DB + HTTP status + Location), import CSV maks 500 baris (`from,to[,type]`, INSERT IGNORE aman duplikat), daftar log 404 teratas untuk dijadikan redirect cepat.
- **Template judul per kategori (Roadmap #29)**: kolom `title_pattern` + field admin; placeholder `{nama}` & `{site}`; judul final tanpa suffix ganda.
- **Auto-post artikel ke Telegram (Roadmap #30)**: notifikasi otomatis saat artikel transisi ke publish (token & chat ID di Pengaturan; kosong = nonaktif).
- **Broken-link checker internal (Roadmap #28)**: `php tools/check_links.php` — menelusuri sitemap-index, cek semua URL (curl_multi), laporan JSON ke `data/logs/`, siap cron mingguan.
- **Minify pipeline (Roadmap #13)**: `php tools/minify.php` menghasilkan `assets/dist/kompresa.min.css|js`; layout otomatis memakai dist bila ada, fallback sumber utuh.
- **Thumbnail WebP 400px (Roadmap #14)**: upload gambar kini juga menyimpan `-thumb.webp` untuk grid; kartu produk memakai thumb bila tersedia.
- **Query cache beranda (Roadmap #17)**: statistik & 4 grid unggulan di-cache 10 menit via tabel `settings` — tekan beban DB saat trafik naik.

### Fixed
- `jsonld_organization()` memiliki kunci `contactPoint` ganda (PHP memakai yang terakhir) — dibersihkan; `sameAs` kini menyertakan Tokopedia.

## [1.1.0] — 2026-12-17 (ELANG)

### Added
- **Wishlist tanpa login `/favorit` (Roadmap #43)**: ikon ♥ di setiap kartu produk + tombol besar di detail; tersimpan di `localStorage` (maks 80 SKU) dengan badge di header; halaman `/favorit` 3 bahasa merender kartu dari `/api/produk?slugs=…` (mode dinamis) atau `assets/search-index.json` (demo statis) — tanpa login, tanpa cookie pelacak.
- **"Baru Dilihat" (Roadmap #44)**: carousel 6 produk terakhir dilihat di halaman detail (localStorage, dirender klien), otomatis tersembunyi bila riwayat kosong.
- **Bagikan produk & filter (Roadmap #49 & #86)**: tombol `navigator.share` di detail produk dengan fallback salin-tautan; tombol "Bagikan Filter Ini" di sidebar katalog menyalin URL filter aktif.
- **Skeleton loading grid (Roadmap #50)**: shimmer 12 kartu saat filter/pagination katalog berpindah — feedback instan tanpa layout shift.
- **Bottom navigation mobile (Roadmap #81)**: bar bawah Home · Produk · Keranjang · Favorit · WA (tampil < 901px), badge keranjang & favorit, widget WA dan tombol ke atas otomatis terangkat agar tidak bertumpuk.
- **Preload aset kritis (Roadmap #12)**: `preload` CSS + logo di semua halaman, gambar LCP beranda `fetchpriority="high"`.

### Fixed
- **Demo statis**: `search-index.json` kini memakai URL gambar absolut (autocomplete di GitHub Pages sebelumnya memuat gambar 404 root-relative), `window.KOMPRESA.lang` diset per bahasa (pencarian di `/en/` `/zh/` sebelumnya selalu memakai nama ID), RSS demo kini benar-benar tersedia (`feed.xml.html`), dan `og:url` bersih tanpa artefak `index.php`.

## [1.0.3] — 2026-12-17 (RAJAWAL)

### Fixed
- **Penyebab "produk 0 / situs kosong" setelah install (AKAR MASALAH)**: seeding 739 produk dijalankan sinkron tanpa `set_time_limit` dan tanpa transaksi — di shared hosting gampang timeout di tengah jalan. Setelah itu auto-install tidak pernah dipicu lagi (pemicunya hanya "tabel `settings` belum ada"), dan percobaan re-install otomatis berikutnya menabrak `slug UNIQUE` → exception tak tertangkap → halaman 500 permanen.
- **`app/schema.php` — `seed_data()` ditulis ulang menjadi RESUMABLE & anti-gagal**: `set_time_limit(0)` + memory 512M; `INSERT IGNORE` (MySQL) / `INSERT OR IGNORE` (SQLite) sehingga aman dijalankan ulang tanpa duplikat; transaksi dengan commit tiap 100 baris (progres tersimpan walau terputus); bagian yang sudah lengkap dilewati (cek COUNT) agar resume cepat; file seed hilang/JSON rusak dicatat ke log dan bagian lain tetap disemai; mengembalikan statistik (baris tersisip + jumlah final DB + daftar error).
- **`app/bootstrap.php` — self-heal seeding**: flag `seed_done` hanya diset bila SEMUA bagian seeding sukses; kalau belum, request pertama yang lewat otomatis melanjutkan seeding. `install_schema()` dan `migrate_light()` dibungkus try/catch supaya DB setengah terpasang tidak lagi memunculkan halaman 500. Versi dinaikkan ke 1.0.3.
- **`install.php` — halaman "Instalasi Berhasil" kini JUJUR**: menampilkan jumlah produk/merek/artikel terverifikasi dari database (bukan klaim). Kalau 0 produk, tampil peringatan kuning + tautan `cek-kompresa.php?kunci=BUAYA2026` untuk reseeding sekali klik. Installer juga kini `set_time_limit(0)`.
- **Alat diagnostik baru `cek-kompresa.php`** (dilindungi kunci `BUAYA2026`): status PHP/ekstensi, kelengkapan `data/seed/`, jumlah baris per tabel, 15 baris terakhir log error, dan tombol "Jalankan ulang seeding" (resumable, tanpa duplikat).

## [1.0.2] — 2026-12-17 (BUAYA LAUT)

### Fixed
- **cPanel "Permission denied" saat Extract**: bukan bug zip — folder sisa deployment lama tidak bisa ditimpa. Rilis kini menyertakan `PANDUAN-DEPLOY-cPanel.txt` (langkah hapus-dulu-lalu-extract via File Manager, tanpa SSH) + `reset-perms.sh` (sinkronisasi izin 755/644 + opsi `--fresh` reset database).
- **Kompatibilitas handler PHP**: blok `php_flag display_errors off` dihapus dari `.htaccess` (bisa memicu 500 pada PHP-FPM); `display_errors` sepenuhnya dikontrol via `ini_set` di `app/bootstrap.php` — aman untuk Apache mod_php, LiteSpeed, dan PHP-FPM sekaligus.
- **Audit PHP 8.2 selesai**: 45 file PHP di-lint di PHP 8.4 — tanpa `utf8_encode/decode`, tanpa interpolasi `${}` terdeprekasi, tanpa kelas (bebas dynamic properties), installer memvalidasi ekstensi `pdo_sqlite`/`pdo_mysql`/`mbstring`/`gd` sebelum lanjut.

## [Unreleased]

### Added
- **Logo 42 merek lengkap** — unduh resmi (clearbit/Google/Commons/image-search), seragam (trim+resize, alpha), tile galeri putih; merek internal/niche pakai monogram premium seragam.
- **Area layanan pengiriman** (`/area-layanan`): 38 provinsi & 514 kabupaten/kota (pemetaan resmi 4 provinsi baru Papua), pencarian instan client-side, JSON-LD Breadcrumb, i18n penuh, masuk sitemap & footer.
- **Desain "Luxury Light"**: gradasi emas pada judul, tile logo putih premium, stagger reveal, shimmer tombol, garis nav emas, aurora hero transform-only — semua GPU-friendly dan hormati `prefers-reduced-motion`.
- **Demo static GitHub Pages**: snapshot 3 bahasa penuh (id root / en/ /zh/), canonical bersih tanpa `index.php`, FAQ kategori + JSON-LD, keranjang→WA, kontak→WA (mode static), autocomplete via `assets/search-index.json`.
- **Harga disembunyikan storefront — model penawaran WhatsApp (kebijakan PT Sentra Indoklima)**: semua tampilan harga, badge diskon, filter rentang harga, dan sortir termurah/termahal dihapus dari katalog/kartu/detail; JSON-LD Offer price turut dihapus; kolom harga tetap tersimpan untuk internal admin.
- **Widget WhatsApp mengambang** (`views/partials/wa-widget.php`): FAB pulse + panel 3 kontak resmi (Sales/Teknisi/Management), pesan kontekstual per halaman & per bahasa (`wa_context_text()`), jam operasional; tampil di semua halaman storefront, dikecualikan saat print & tidak pernah di-cache service worker.
- **Company profile mewah `/tentang-kami`** (`views/tentang.php`): KOMPRESA sebagai anak usaha PT Sentra Indoklima — badge SK Kemenkumham AHU-028664.AH.01.30.Tahun 2023, NIB OSS-BKPM 1804230062249 (PMDN, 18 April 2023), struktur grup induk→anak, visi-misi, 6 layanan, 6 keunggulan, timeline 2008→2026, chip 42 merek, FAQ + JSON-LD AboutPage/FAQPage; `/halaman/tentang-kami` 301 ke `/tentang-kami`.
- **SEO mesin pencari & AI**: robots.txt membuka 14 crawler AI (GPTBot, OAI-SearchBot, ChatGPT-User, ClaudeBot, anthropic-ai, PerplexityBot/–User, Google-Extended, Applebot-Extended, CCBot, Bytespider, Meta-ExternalAgent, Amazonbot, YouBot, cohere-ai, Diffbot); `llms.txt` kaya (identitas grup, legalitas, rute, kebijakan atribusi); JSON-LD Organization + `parentOrganization` PT Sentra Indoklima (taxID NIB, alamat LTC Glodok), GeoCoordinates, ContactPoint 3 bahasa; meta robots `max-snippet:-1, max-image-preview:large` + geo region/ICBM di semua halaman.
- **Deskripsi produk full lengkap 3 bahasa**: seed diperkaya via `scripts/enrich_descriptions.py` — 151/151 SKU kini 743–1002 karakter (median 856) per bahasa dari data specs/features/kompatibilitas; fallback PHP otomatis mengisi DB lama yang desc-nya < 500 karakter saat migrate.
- **ROADMAP-99** (`docs/ROADMAP-99.md`): 99 langkah konkret (10 fase) menuju website terlengkap — batch 1 terealisasi: security headers, `/status.json`, lazy loading + CLS, gzip/cache, index DB tambahan, **PWA lite** (manifest + service worker cache-first + 4 icon installable).
- **PWA lite**: `assets/manifest.webmanifest` (name, theme #0b1120, shortcuts katalog/kontak), `assets/sw.js` (cache-first aset, network-first HTML, admin tak pernah di-cache), icon 192/512 + maskable dari logo, registrasi SW otomatis di layout (HTTPS only).
- **Health check** `/status.json`: versi CMS, status MySQL, PHP, timestamp — untuk monitoring uptime.
- **Index performa** (migrate otomatis DB lama): `contact_messages.created_at`, `products.updated_at`, `seo_404s.path`.
- **Image Autopilot v1.0.1 — 1 SKU = 3 Ilustrasi Studio**: 453 file WebP baru (151 SKU × utama/detail/samping, 800×800) di `assets/img/products/<kategori>/`, standar nama `<sku>-<slug>-01-utama|02-detail|03-samping.webp`, chip KOMPRESA menggantikan badge lama, banner biru + label "ilustrasi produk" di setiap gambar.
- Wiring katalog: kolom `images` seed kini berisi 3 gambar per SKU → galeri detail produk langsung menampilkan 3 slot; manifest `data/seed/product-images-manifest.csv`.
- `docs/PANDUAN-IMAGE-AUTOPILOT.md`: alur GitHub → hosting, standar penamaan §8, cara mengganti ilustrasi dengan foto asli + log hak penggunaan.

### Changed
- Alt text kartu & galeri produk memuat qualifier "ilustrasi produk" (SEO + kejujuran visual).

### Planned
- Modul keranjang + checkout sederhana (order → invoice → WhatsApp)
- Subbahasa URL opsional (`/en/produk/...`)
- Grafik dashboard 30 hari + export Excel

## [1.0.0] — 2026-12-10 · Codename «GARUDA NUSANTARA» 🦅

Rilis perdana. Gabungan & konversi dari tiga repositori sebelumnya (`bmp`, `komprenusa` Next.js dan `sentra-sagara-klima` PHP) menjadi CMS PHP + MySQL murni untuk shared hosting.

### Added
- **Storefront trilingual** (Indonesia / English / 中文): beranda futuristik, katalog dengan filter facet, detail produk, landing kategori × merek, artikel + markdown, halaman CMS, kontak, 404, maintenance mode.
- **Admin CMS 14 modul**: dashboard, produk, kategori, merek, artikel, halaman, FAQ, testimoni, pesan masuk, media (auto-WebP), pengguna, redirect 301/302, pengaturan, backup SQL.
- **Installer web 4 langkah** ala WordPress — cek persyaratan, uji koneksi MySQL (atau mode SQLite), akun admin, seed data otomatis; terkunci setelah instalasi.
- **SEO 5 lapis**: meta + canonical, Open Graph + Twitter Card, JSON-LD (Store/WebSite/Product/Article/Breadcrumb/FAQPage/ItemList), `sitemap.xml` dinamis dengan hreflang × 3 bahasa, `robots.txt`, RSS `feed.xml`, `llms.txt`.
- **i18n**: 230 kunci UI × 3 bahasa, kolom DB `*_id/_en/_zh` dengan rantai fallback `tf()`, switcher cookie 1 tahun, editor tab 3 bahasa.
- **Design system futuristik** "Deep Space Aurora": glassmorphism, aurora orbs, partikel canvas, scroll-reveal, counter, typing rotator, tilt 3D, magnetic button — vanilla JS ~7 KB, hormat `prefers-reduced-motion`.
- **Seed data**: 151 produk, 42 merek (logo terverifikasi dari komprenusa), 581 foto WebP, 47 artikel (6 flagship penuh 3 bahasa), 8 FAQ, 13 testimoni, 4 halaman CMS — rebrand penuh ke KOMPRESA via kamus domain HVAC.
- Keamanan: PDO prepared statements, CSRF token, XSS escaping, session hardening + throttle login, finfo upload validation, honeypot kontak, `.htaccess` proteksi file sensitif.
- Dokumentasi: README tier-max, TUTORIAL-LENGKAP.md, DEPLOY-CPANEL.md, GIT-PUSH.md.

[Unreleased]: https://github.com/gunaracorp/komprenusa/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/gunaracorp/komprenusa/releases/tag/v1.0.0
