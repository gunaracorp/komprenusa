<a id="atas"></a>
<div align="center">

<img src="assets/img/brand/lencana.png" alt="KOMPRESA — Pusat Sparepart AC & Kompresor AC" width="180" />

# KOMPRESA CMS

**PUSAT SPAREPART AC & KOMPRESOR AC**
*« CMS PHP murni — ringan, elegan, SEO penuh, 3 bahasa, jalan di shared hosting mana pun »*

[![Versi](https://img.shields.io/badge/versi-v1.9.5_RAJAWALI_EMAS-4f46e5?style=for-the-badge&labelColor=1e1b4b)](#-riwayat-rilis)
[![PHP](https://img.shields.io/badge/PHP-8.2-777bb3?style=for-the-badge&logo=php&logoColor=white)](#persyaratan)
[![MySQL](https://img.shields.io/badge/DB-MySQL__utf8mb4-4479a1?style=for-the-badge&logo=mysql&logoColor=white)](#-instalasi-5-menit)
[![Bahasa](https://img.shields.io/badge/i18n-ID_·_EN_·_中文-e4002b?style=for-the-badge)](#-tiga-bahasa)
[![SEO](https://img.shields.io/badge/SEO-5_Lapis-15803d?style=for-the-badge)](#-seo-5-lapis)
[![Hosting](https://img.shields.io/badge/target-Shared_Hosting-b45309?style=for-the-badge)](docs/DEPLOY-CPANEL.md)

**🌐 Situs resmi: [kompresornusa.web.id](https://kompresornusa.web.id) · 📍 Harco Glodok Lt.5 Blok F10, Jl. Hayam Wuruk, Jakarta Barat**

`0 dependensi composer` · `0 build step` · `0 biaya bulanan` · `86 file PHP` · `1 CSS + 1 JS` · `Installer web 4 langkah`

**[🚀 Mulai](#-instalasi-5-menit) · [✨ Fitur](#-fitur) · [🗺️ Peta Kode](#-peta-kode) · [🌍 Tiga Bahasa](#-tiga-bahasa) · [📈 SEO](#-seo-5-lapis) · [🛠️ Admin](#-admin-cms) · [📖 Tutorial](docs/TUTORIAL-LENGKAP.md) · [🚢 Deploy](docs/DEPLOY-CPANEL.md)**

</div>

---

> **KOMPRESA CMS** adalah gabungan & penyempurnaan dari tiga repositori sebelumnya — [gunaracorp/bmp](https://github.com/gunaracorp/bmp), [gunaracorp/komprenusa](https://github.com/gunaracorp/komprenusa), dan [gunaracorp/sentra-sagara-klima](https://github.com/gunaracorp/sentra-sagara-klima) — di-*convert* menjadi **satu sistem CMS PHP + MySQL** yang bisa berjalan di shared hosting standar (cPanel), tanpa Node.js, tanpa Composer, tanpa VPS. CMS-nya "seperti WordPress, tapi bukan WordPress": lebih ringan (satu file CSS + satu file JS + pipeline minify dist), sudah **tiga bahasa** (Indonesia / English / 中文), satu tema terang identitas **ungu-biru** dengan animasi halus yang tetap hormat ke `prefers-reduced-motion`, dan mesin SEO 5 lapis dari pabriknya.

---

## 📑 Daftar Isi

| &nbsp; | &nbsp; | &nbsp; |
|:---|:---|:---|
| [⚙️ Persyaratan](#⚙️-persyaratan) | [🚀 Instalasi 5 Menit](#-instalasi-5-menit) | [✨ Fitur](#-fitur) |
| [🗂️ Peta Kode](#-peta-kode) | [🌍 Tiga Bahasa](#-tiga-bahasa) | [📈 SEO 5 Lapis](#-seo-5-lapis) |
| [🎨 Design System](#-design-system-ungu-biru) | [🛠️ Admin CMS](#-admin-cms) | [🔐 Keamanan](#-keamanan) |
| [🗄️ Database](#-database) | [🧪 Pengujian](#-pengujian) | [📜 Riwayat Rilis](#-riwayat-rilis) |
| [🗺️ Roadmap](#-roadmap) | [🐳 Docker](#-docker-dev) | [📄 Lisensi](#-lisensi) |

---

## ⚙️ Persyaratan

| Item | Nilai | Catatan |
|---|---|---|
| **PHP** | **8.2** — standar yang diuji & disarankan | 8.1/8.3 juga lolos; installer menolak < 8.0 secara keras (halaman 503 trilingual). **Seluruh repo di-lint `php -l` di PHP 8.2 — 86/86 file OK, tanpa fitur PHP 8.3+.** |
| **Ekstensi PHP** | `pdo_mysql` *atau* `pdo_sqlite`, `mbstring`, `gd` (WebP aktif), `json` | Semua default di shared hosting umum; installer memeriksa di Langkah 1 |
| **Database** | MySQL 5.7+ / MariaDB 10.3+ (`utf8mb4`) **atau SQLite** | SQLite = mode demo/dev tanpa server DB |
| **Web server** | Apache + `mod_rewrite` (pretty URL) | Tanpa mod_rewrite pun jalan: mode kompatibilitas `/index.php/produk` |
| **Disk** | ± 64 MB (1.052 foto produk WebP + 85 logo merek + kode) | Folder `data/` writable (755) |

---

## 🚀 Instalasi 5 Menit

> 📖 **Panduan lengkap dengan troubleshooting: [docs/TUTORIAL-LENGKAP.md](docs/TUTORIAL-LENGKAP.md)** — termasuk langkah cPanel, SubdomainManager, Docker, dan push ke GitHub.

```txt
1. Upload ZIP ke hosting (cPanel → File Manager → Extract)
2. Buka  https://domainanda.com/install.php
3. Ikuti 4 langkah: cek server → MySQL/SQLite → akun admin → selesai
4. Admin  : https://domainanda.com/admin/
5. Situs  : https://domainanda.com/   ← 739 produk contoh langsung tampil
```

**Yang dibuat otomatis oleh installer:** 32 tabel (utf8mb4, siap 中文) · 739 produk · 58 merek · 10 kategori · 47 artikel · 4 halaman CMS · 8 FAQ · 13 testimoni · akun admin (super admin + 2 editor) · pengaturan kontak resmi · `config.php` terkunci otomatis.

**Tanpa MySQL?** Pilih *mode SQLite* di langkah 2 — cocok untuk demo/hosting tanpa database. Ingin URL tanpa `mod_rewrite`? Centang opsi kompatibilitas — link otomatis jadi `/index.php/produk` yang jalan di **semua** hosting.

**Dev lokal:** `php -S localhost:8000 router.php` (PHP 8.2) atau **Docker** satu perintah — lihat [🐳 Docker Dev](#-docker-dev).

---

## ✨ Fitur

### 🏪 Storefront (situs publik)
| Halaman | Isi |
|---|---|
| **Beranda** | Hero tema ungu-biru + partikel canvas + typing rotator, counter statistik, 10 kategori (ikon SVG), produk unggulan, promo, marquee 58 merek, keunggulan, artikel, testimoni, FAQ (JSON-LD), CTA WhatsApp 3 kontak |
| **Katalog** | Filter kategori × merek × rentang harga, pencarian + autocomplete, 5 mode sortir, pagination |
| **Detail Produk** | Galeri multi-gambar + lightbox pinch-zoom, spesifikasi teknis, deskripsi markdown, tombol WhatsApp dengan pesan per-produk dalam 3 bahasa, produk terkait, bundling, stok per gudang |
| **Landing Kategori/Merek** | `/kategori/kompresor`, `/merek/daikin` — landing SEO otomatis |
| **Paket Bundling** | `/bundling` — paket 2+ SKU komponen lengkap (unit + sparepart + aksesori), CTA WhatsApp dgn daftar paket otomatis, strip beranda + cross-sell di detail produk (#39) |
| **Portal Reseller** | `/reseller` — registrasi/login pelanggan grosir, aktivasi manual admin, riwayat permintaan penawaran + status (baru→diproses→selesai), pencatatan tanpa harga publik (#97) |
| **Artikel** | 47 insight HVAC + markdown renderer aman + TOC otomatis + tag cloud + terkait |
| **Halaman CMS** | Tentang Kami, Cara Pembelian, S&K, Privasi — bisa tambah halaman baru dari admin |
| **Kontak** | Form pesan → tersimpan ke DB + honeypot anti-spam + peta Google Maps + 3 kontak resmi |
| **Tiga Bahasa** | Switcher `ID · EN · 中文` di header, preferensi tersimpan di cookie 1 tahun |
| **Ikon & Footer** | Sistem ikon SVG inline anti-karakter "???" (v1.9.2) + footer «deep violet» dengan band Legalitas & Kemitraan 4 entitas (v1.9.3) |
| **Zoom & Offline** | Lightbox pinch-zoom di galeri produk (#87) + halaman offline PWA trilingual (#82) + bottom-nav mobile (#81) |

### 🛠️ Admin CMS (`/admin`) — 24 modul
Dashboard (+grafik tren 30 hari + **widget Stok Gudang & peringatan Stok Menipis**) · Produk (duplikasi 1-klik, status ketersediaan, tag bebas, riwayat harga, **QR & label cetak**) · **🎁 Bundling** (paket 2+ SKU, picker SKU, qty per komponen) · Kategori · Merek · Artikel · Halaman · FAQ · Testimoni (foto + moderasi) · Pesan Masuk · **Banner Promo** · Penjualan (penawaran/invoice/faktur PDF) · **🤝 Reseller & Pelanggan** (aktivasi portal grosir + status permintaan) · **Gudang (stok per lokasi + 🔀 transfer antar gudang + 📜 riwayat mutasi)** · Analitik (SVG + CSV + funnel) · **🔥 Heatmap** (halaman & zona klik terpanas, tanpa PII) · SEO Center · Log Aktivitas · Log Error · **Media v2** (album, alt-text 3 bahasa, regenerasi, **aksi massal pilih-banyak**, chip watermark) · Pengguna · Redirect · Pengaturan (+toggle heatmap, catatan staging) · Backup SQL. Semua editor konten punya **tab 3 bahasa** (kosong = fallback otomatis) + **riwayat revisi 5 terakhir** (artikel/halaman).

### ⚡ Kenapa Ringan?
| Aspek | KOMPRESA CMS | WordPress |
|---|---|---|
| File PHP per request | 8–10 include kecil | 50+ plugin hooks |
| CSS | 1 file dist (~57 KB) | tema + plugin (100–500 KB) |
| JS | 1 file vanilla dist (~25 KB) | jQuery + dependensi |
| Database query per halaman | 5–15 prepared statements | 30–100+ |
| Dependensi eksternal | **0** | banyak |

Pipeline minify (#13): layout otomatis memakai `assets/dist/kompresa.min.css` + `.min.js` (di-build dengan esbuild dari source); tanpa dist, fallback ke source utuh — tanpa konfigurasi.

---

## 🗂️ Peta Kode

```txt
komprenusa/
├── index.php               ← front controller storefront + router 3 mode + API
├── install.php             ← installer web 4 langkah (terkunci setelah install)
├── migrate.php             ← CLI migrasi DB (formal, idempoten)
├── router.php              ← untuk dev lokal: php -S localhost:8000 router.php
├── config-sample.php       ← template konfigurasi (installer menulis config.php)
├── .htaccess               ← pretty URL + keamanan + cache + kompresi
├── app/
│   ├── bootstrap.php       ← config, session, PDO MySQL/SQLite, settings, i18n
│   ├── schema.php          ← 32 tabel + index + seeding trilingual
│   ├── migrations.php      ← 15 migrasi formal (idempoten, jalan otomatis)
│   ├── helpers.php         ← e(), slugify, markdown aman, CSRF, upload WebP, WA
│   ├── models.php          ← katalog facet, home, artikel, statistik
│   └── seo.php             ← meta/OG/hreflang/JSON-LD/sitemap/robots/RSS/llms.txt
├── lang/
│   ├── id.php · en.php · zh.php    ← 325 kunci UI × 3 bahasa
│   └── installer.php        ← teks installer × 3 bahasa
├── views/                  ← layout, home, katalog, produk, artikel, kontak, 404
│   └── partials/           ← header, footer, product-card, bottom-nav, wa-widget
├── admin/                  ← front controller + layout + 31 view (24 modul)
├── assets/
│   ├── css/kompresa.css    ← design system «UNGU BIRU» (1 tema terang)
│   ├── css/admin.css       ← panel admin (tema gelap khas admin)
│   ├── css/install.css     ← installer
│   ├── js/kompresa.js      ← reveal, partikel, cart, GA4, heatmap (vanilla)
│   ├── dist/               ← kompresa.min.css + .min.js (hasil build esbuild)
│   ├── img/brand/          ← logo resmi, lencana, favicon, OG image
│   ├── img/products/       ← 1.052 foto produk WebP
│   └── logos/              ← 85 logo merek dunia (PNG)
├── data/                   ← writable: uploads, logs, backup, sqlite (diblok .htaccess)
│   └── seed/               ← 7 file JSON sumber kebenaran (bisa di-seed ulang)
└── docs/                   ← TUTORIAL-LENGKAP · DEPLOY-CPANEL · DOCKER · WORKLOG · ROADMAP-99
```

---

## 🌍 Tiga Bahasa

```php
// switcher URL:  ?lang=id | en | zh   → cookie 1 tahun
// <html lang> + hreflang alternates otomatis di setiap halaman

tf($row, 'name')   // ambil 'name' sesuai bahasa aktif
                   // rantai fallback: bahasa aktif → id → en → zh → tidak pernah kosong
```

- **Konten DB**: kolom `*_id / *_en / *_zh` di tabel produk, artikel, halaman, kategori, merek, FAQ, testimoni.
- **UI**: `t('nav_products')` membaca `lang/{id,en,zh}.php` — 325 kunci × 3 bahasa.
- **Data contoh**: nama produk & ringkasan sudah diterjemahkan via kamus domain HVAC (`Kompresor Daikin Rotary 1 PK R32` → `Daikin Rotary 1 HP Compressor R32` → `大金转子式1匹压缩机 R32`); 6 artikel unggulan ditulis penuh 3 bahasa.
- **Admin**: editor dengan tab 🇮🇩/🇬🇧/🇨🇳 — isi kolom bahasa lain untuk menampilkan konten dalam bahasa itu.

---

## 📈 SEO 5 Lapis

| Lapis | Implementasi |
|---|---|
| 1️⃣ Metadata | Title/description per halaman + template otomatis + canonical + `noindex` untuk halaman pencarian & staging |
| 2️⃣ Structured Data | JSON-LD: `Store` (foundingDate 2007, alamat Harco Glodok, alternateName Kompresor Nusa) · `WebSite`+SearchAction · `Product`+`Offer`+`AggregateRating` · `Article` · `BreadcrumbList` · `FAQPage` · `ItemList` |
| 3️⃣ Discoverability | `sitemap-index.xml` + `sitemap.xml` + sitemap produk multi-file + `sitemap-gambar.xml` dinamis + hreflang × 3 bahasa · `robots.txt` dinamis · `feed.xml` RSS · `llms.txt` untuk mesin jawaban AI |
| 4️⃣ hreflang | `<link rel="alternate" hreflang="id|en|zh-CN|x-default">` di semua halaman |
| 5️⃣ Kualitas Data | Angka resmi (2007 · 7.439 proyek · 38 provinsi · 739 produk) konsisten di metadata, JSON-LD, dan pengaturan |

> Submit `https://domainanda.com/sitemap.xml` ke Google Search Console setelah go-live. Verifikasi GSC bisa ditempel di Admin → Pengaturan.

---

## 🎨 Design System «UNGU BIRU»

| Token | Nilai | Kegunaan |
|---|---|---|
| `--cyan-hi` | `#4F46E5` | Primary — identitas ungu-biru (v1.9.2) |
| `--cyan` | `#4338CA` | Hover / teks kuat |
| `--heading` | `#1E1B4B` | Judul (indigo deep) |
| `--text` | `#1E293B` | Teks utama di latar terang |
| `--bg-0` | `#F7F7FC` | Latar halaman |
| `--panel-solid` | `#FFFFFF` | Kartu & panel |
| `--gold` | `#B45309` | Harga & badge hemat |
| `--wa` | `#0F766E` | Tombol WhatsApp resmi (teal) |
| Footer | `#312E81 → #1E1B4B` | Band legal «deep violet» (v1.9.3) |

Animasi: **scroll-reveal** (IntersectionObserver) · **partikel canvas** dengan garis koneksi · **counter** angka statistik · **typing rotator** · marquee merek · aurora super-lambat · scroll progress bar — semuanya vanilla JS dan **otomatis nonaktif** saat `prefers-reduced-motion`. 19 kombinasi kontras diuji numerik — lulus WCAG 2.2 AA.

---

## 🛠️ Admin CMS

Login di `/admin` — sesi `httponly` + regenerasi ID saat login + *throttle* anti brute-force.

| Modul | Kemampuan |
|---|---|
| 📊 **Dashboard** | Statistik konten, pesan belum dibaca, produk terpopuler, grafik produk per kategori, aksi cepat |
| 📦 **Produk** | CRUD + tab 3 bahasa + spesifikasi `kunci = nilai` + fitur + galeri gambar (upload → WebP otomatis) + harga diskon + badge + meta SEO + **status ketersediaan** (ready/pre-order/habis) + **duplikasi 1-klik** ⧉ + **tag bebas** (many-to-many → kluster `/tag/{slug}`) + **grafik riwayat harga internal** 📉 (sparkline SVG) + **QR & label cetak 88×50 mm** |
| 🗂️ **Kategori / 🏷️ Merek** | CRUD trilingual + icon + logo upload |
| 🎁 **Bundling** | Paket 2+ SKU: picker produk, qty per komponen, halaman publik + strip beranda (#39) |
| 📰 **Artikel / 📄 Halaman** | Editor markdown trilingual + tag + cover + penjadwalan + `in_nav` + **🕓 riwayat revisi 5 terakhir dengan restore 1-klik** (#56) |
| ❓ **FAQ / ⭐ Testimoni** | CRUD trilingual (FAQPage JSON-LD otomatis di beranda) + **foto pelanggan** + gerbang moderasi → `aggregateRating` JSON-LD |
| ✉️ **Pesan Masuk** | Inbox dari form kontak + tombol langsung WhatsApp ke pengirim + baca/hapus + **notifikasi otomatis ke Telegram** |
| 📢 **Banner Promo** | Banner berperiode untuk beranda & katalog: gambar/URL, tautan, rentang tanggal, urutan (#69) |
| 💰 **Penjualan** | Surat Penawaran / Invoice / Faktur Jalan PDF (nomor KN-PEN/INV/SJ otomatis, murni-PHP) |
| 🤝 **Reseller & Pelanggan** | Aktivasi portal reseller, status permintaan penawaran (baru→diproses→selesai), catatan admin (#97) |
| 🏭 **Gudang** | Stok per lokasi (Glodok & Timur), 🔀 transfer antar gudang atomic, 📜 riwayat mutasi berfilter (#95) |
| 📈 **Analitik** | Grafik SVG 30 hari (pageview/pesan/404), export CSV, konten terpopuler 7 hari, funnel internal |
| 🔥 **Heatmap** | Halaman & zona klik terpanas — self-hosted, tanpa PII (#67) |
| 🖼️ **Media v2** | Upload JPG/PNG → otomatis WebP max 1600px, album, alt-text 3 bahasa, regenerasi, aksi massal (#52) |
| 👥 **Pengguna** | Admin/Editor, `password_hash`, proteksi hapus akun sendiri |
| ↪️ **Redirect** | 301/302 manager — penting saat migrasi dari situs lama |
| ⚙️ **Pengaturan** | Identitas trilingual, 3 kontak WhatsApp, sosial/marketplace, GA4/Meta Pixel, statistik resmi, maintenance mode, **toggle notifikasi Telegram**, catatan staging |
| 🧭 **Log Aktivitas** | Audit trail semua aksi admin/editor + filter aksi/entitas/tanggal (#6) |
| 🚀 **SEO Center** | Skor on-page ala RankMath, verifikasi GSC/Bing/Yandex, robots.txt anti-bot + crawl-delay, ping sitemap, monitor 404, validator hreflang |
| 💾 **Backup** | Export dump SQL semua tabel + backup berkala via cron |

---

## 🔐 Keamanan

- PDO **prepared statement** di semua query (anti SQL injection)
- `htmlspecialchars` di seluruh output (anti XSS) + markdown renderer yang escape dulu, format kemudian
- Token **CSRF** di semua form + verifikasi `hash_equals`
- Session `httponly + samesite=Lax` + `session_regenerate_id` saat login + delay progresif anti brute-force
- **Idle timeout panel admin 60 menit** (config `admin_idle_minutes`) + audit `logout-idle` (#5)
- Upload divalidasi via **finfo** (bukan ekstensi file) → dikonversi WebP via GD, **maks 5 MB**, PHP engine mati di folder uploads (#8)
- Handler Pengaturan memakai **whitelist kunci** — POST liar tidak bisa menyuntik setting
- **Secrets env-file**: kredensial DB bisa dipindah ke file di luar webroot (#74)
- Honeypot + time-trap anti-spam di form kontak & portal reseller
- Heatmap & API rate-limit **tanpa menyimpan IP/PII** (#67)
- robots.txt memblokir 9 scraper SEO agresif + crawl-delay opsional (#9)
- `config.php`, `data/`, `app/`, `lang/` diblok dari web via `.htaccess`
- Password disimpan `password_hash` (bcrypt) — tidak pernah plaintext
- Installer **terkunci otomatis** setelah instalasi (`installed => true`)
- Security headers lengkap (CSP ringan, X-Frame-Options, Referrer-Policy) + health check `cek-kompresa.php`

---

## 🗄️ Database

32 tabel MySQL InnoDB `utf8mb4_unicode_ci` (kompatibel penuh 中文): `settings`, `users`, `categories`, `brands`, `products`, `articles`, `pages`, `faqs`, `testimonials`, `contact_messages`, `contact_rate`, `redirects`, `media`, `audit_log`, `view_stats`, `seo_404s`, `documents` (penjualan), `api_rate`, `migrations`, `tags` + `product_tags` (#38), `revisions` (#56), `banners` (#69), `price_history` (#37), `branches` + `product_stock` (#95), `bundles` + `bundle_items` (#39), `stock_moves` (mutasi gudang), `heat_events` (heatmap-lite #67), `customers` + `customer_quotes` (portal reseller #97). Kolom konten memakai pasangan `*_id / *_en / *_zh`. Index performa di katalog siap tumbuh 20.000+ produk. **Migrasi formal** (`app/migrations.php` — 15 migrasi + `php migrate.php`) berjalan otomatis tiap request — DB lama otomatis dapat tabel & kolom baru saat update kode.

---

## 🧪 Pengujian

- **Lint**: 86 file PHP di-lint `php -l` di **PHP 8.2** — semua OK; tanpa fitur PHP 8.3+ (scan `json_validate`, `#[\Override]`, dll bersih).
- **Smoke test resmi**: 17 rute storefront/API di server `php -S router.php` (PHP 8.2 + SQLite) — semua 200/302 benar, log error bersih.
- **QA visual**: beranda, katalog, detail produk, artikel, admin — di-screenshot desktop 1440px & mobile 390px dengan browser sungguhan.
- **CI**: `.github/workflows/lint.yml` menjalankan lint PHP 8.2 di setiap push.
- Alat bantu: `cek-kompresa.php` (diagnosa mandiri), `scripts/uptime_monitor.py` (monitor uptime).

---

## 🧬 Evolusi Merek

```mermaid
timeline
    title Dari 3 repo → KOMPRESA CMS
    bmp (Next.js 620 produk) ──┐
    komprenusa (Next.js 620 produk + 42 logo) ──┤── panen data + aset
    sentra-sagara-klima (PHP CMS pola arsitektur) ──┘
    → KOMPRESA CMS v1.0 «GARUDA NUSANTARA» — PHP murni + MySQL, 3 bahasa, shared hosting
```

Data & aset dipanen lalu diperluas terus-menerus: kini **739 produk**, **85 logo merek**, **1.052 foto WebP**, **47 artikel**, 8 FAQ, 13 testimoni — semuanya di-rebrand ke KOMPRESA (kompresornusa.web.id). Repo lama **tidak diubah sama sekali**.

---

## 📜 Riwayat Rilis

| Versi | Codename | Tanggal | Ringkasan |
|---|---|---|---|
| v1.9.5 | 🪁 **RAJAWALI EMAS** | 2026-12-24 | Semua klik wa.me (CTA WA & penawaran) membuka **pemilih 3 akun WhatsApp resmi** dengan pesan asli dipertahankan; nama kontak digelar lengkap (**Tn. H. Gugun Gunara, S.E. · Mr. Aceng Kurnia · Mr. Jajang Sutiyana**); FAQ janji "ganti 2x lipat" dihapus (terlalu berat) — via migrasi DB + seed |
| v1.9.4 | 🦅 **ELANG EMAS** | 2026-12-24 | Fix tampilan menyeluruh: dist CSS/JS usang di-build ulang (akar masalah ikon SVG raksasa & layout kacau), header 1 baris s/d 1600px, deskripsi produk render markdown, kontras badge merek, bottom-nav 1 baris; README/WORKLOG di-refresh penuh; **standarisasi PHP 8.2** (Docker, CI, semua panduan) |
| v1.9.3 | 💜 **UNGU BIRU** | 2026-12-24 | Footer «deep violet» + band Legalitas & Kemitraan 4 entitas (PT Sentra Indoklima sejak 2007 · digiman.id · juraganwebsite.web.id · pusatperizinan.com) + branding Kompresor Nusa di JSON-LD & llms.txt + audit SEO penuh |
| v1.9.2 | 💜 **UNGU BIRU** | 2026-12-24 | Rebrand 1 tema terang ungu-biru (#4F46E5) — mode gelap dihapus; sistem ikon SVG anti-"??"; header v2 satu baris; 19 kombinasi kontras lulus WCAG AA; fix tombol kartu & token CSS |
| v1.9.0 | 🕊️ **CAMAR EMAS** | 2026-12-18 | Batch 11 Portal Reseller, Analitik & Staging: portal reseller pencatatan tanpa harga publik, heatmap-lite self-hosted TANPA PII, GA4 ecommerce events tanpa harga, staging environment (deploy.sh v3 --staging + noindex otomatis) + 4 bugfix |
| v1.8.0 | 🦅 **ALAP-ALAP EMAS** | 2026-12-18 | Batch 10 Bundling & Gudang Lanjutan: paket bundling 2+ SKU end-to-end, transfer stok antar gudang atomic + mutasi + riwayat, aksi massal media, widget dashboard stok gudang, rollback 1-klik (deploy.sh v2 + rollback.sh) + 2 bugfix |
| v1.7.0 | 🦜 **RANGKONG EMAS** | 2026-12-18 | Batch 9 Ops & Alat: QR per produk murni-PHP (diverifikasi ZXing) + label cetak 88×50 mm, media library v2, laporan mingguan email cron, Docker dev environment, multi-gudang stok + 5 bugfix |
| v1.6.0 | 🦚 **MERAK EMAS** | 2026-12-18 | Batch 8 Konten Skala & Growth: tag produk bebas + kluster `/tag/`, riwayat revisi + restore, grafik riwayat harga (sparkline), banner promo berperiode, testimoni foto + aggregateRating, notifikasi Telegram + 3 bugfix |
| v1.5.0 | 🦜 **NURI HIJAU** | 2026-12-18 | Katalog & integrasi: facet spesifikasi, perbandingan produk, import/export CSV, bulk edit, jadwal publikasi, migrasi formal + CLI, API publik v1, OpenAPI 3.1, TOC artikel, PWA shortcuts + 10 bugfix |
| v1.4.0 | 🦜 **JALAK BALI** | 2026-12-18 | Keamanan & fondasi: viewer audit, session hardening, analitik internal SVG+CSV, status ketersediaan, duplikasi 1-klik, dark mode, offline PWA, zoom galeri, pull-to-refresh, UTM WA, robots anti-bot, secrets env, installer PHP gate + 6 bugfix |
| v1.3.0 | 🐦 **MURAI BATU** | 2026-12-17 | Paket Penjualan (penawaran/invoice/faktur jalan PDF murni-PHP), backup cron, smoke test, CI lint, uptime monitor, error log terpusat |
| v1.2.0 | 🐦 **CENDERAWASIH** | 2026-12-17 | Batch 7 SEO dominan: sitemap index 20k, image sitemap, LocalBusiness, VideoObject, validator hreflang, redirect manager, title pattern, Telegram, check-links, minify, thumb WebP, cache beranda |
| v1.1.0 | 🦅 **ELANG** | 2026-12-17 | Batch 6 UX: wishlist, baru dilihat, share, skeleton, bottom-nav mobile, preload + build-demo statis |
| v1.0.3 | 🕊️ **RAJAWAL** | 2026-12-17 | Seeding anti-gagal resumable + self-heal bootstrap + installer jujur |
| v1.0.2 | 🐊 **BUAYA LAUT** | 2026-12-17 | Fix cPanel Permission denied + PHP 8.2 hardening |
| v1.0.0 | 🦅 **GARUDA NUSANTARA** | 2026-12-10 | Rilis perdana: CMS PHP+MySQL trilingual, installer web, SEO 5 lapis, admin 14 modul |

Detail: [CHANGELOG.md](CHANGELOG.md) — format Keep a Changelog. Catatan kerja per sesi: [docs/WORKLOG.md](docs/WORKLOG.md).

---

## 🗺️ Roadmap — 99 Langkah Menuju Website Terlengkap

Rencana lengkap ada di **[docs/ROADMAP-99.md](docs/ROADMAP-99.md)** — 10 fase × 99 langkah konkret (dengan status ✅/⬜ yang selalu diperbarui setiap rilis):

| Fase | Fokus | Langkah |
|---|---|---|
| 1 | Fondasi & Keamanan (headers, rate-limit, backup cron, audit) | 1–10 |
| 2 | Performa (lazy loading, gzip/cache, sitemap index 20k, CLS) | 11–20 |
| 3 | SEO Lanjutan (redirect manager, LocalBusiness, image sitemap, GSC API) | 21–30 |
| 4 | Katalog & Produk (CSV bulk, compare, riwayat harga, QR code) | 31–40 |
| 5 | Konversi & UX (keranjang→WA, invoice PDF, wishlist, autocomplete) | 41–50 |
| 6 | Konten & Bahasa (URL /en/ /zh/, media library, AI alt-text) | 51–60 |
| 7 | Analitik & Growth (grafik 30 hari, GA4 events, banner promo) | 61–70 |
| 8 | DevOps (smoke test, staging, rollback, CI lint) | 71–80 |
| 9 | Mobile & PWA lanjutan (bottom nav, offline, push, share) | 81–88 |
| 10 | Ekosistem (API publik, Merchant Center, Telegram bot, AI Copilot) | 89–99 |

**✅ Selesai: 87/99 langkah + 4 paket penjualan** — terakhir **v1.9.0 «CAMAR EMAS»**: #97 (portal reseller pencatatan tanpa harga publik), #67 (heatmap-lite self-hosted tanpa PII), #62 (GA4 ecommerce events tanpa harga), #72 (staging environment). Sebelumnya v1.8.0 «ALAP-ALAP EMAS»: #39 (paket bundling 2+ SKU end-to-end), #73 (rollback 1-klik), lanjutan #52 (aksi massal media), #61 (widget stok gudang di dashboard), #95 (transfer antar gudang + riwayat mutasi). Sebelumnya v1.7.0 «RANGKONG EMAS»: #40 (QR per produk + label cetak, diverifikasi ZXing), #52 (media library v2), #68 (laporan mingguan email), #76 (Docker dev), #95 (multi-gudang stok). Sebelumnya v1.6.0 «MERAK EMAS»: #37 (riwayat harga internal + sparkline), #38 (tag produk bebas + kluster `/tag/`), #56 (riwayat revisi + restore), #59 (testimoni foto + aggregateRating), #69 (banner promo manager), #93 (notifikasi Telegram). Sebelumnya v1.5.0 «NURI HIJAU»: #31 #32 #34 #35 #53 #54 #80 #84 #85 #89 #98. Sebelumnya v1.4.0 «JALAK BALI»: #5 #6 #8 #9, #33 #36, #46, #61 #63 #64 #65 #66, #74 #75, #82 #87 #88. Sebelumnya v1.0.1: security headers, health check, lazy loading + CLS, gzip, cache aset, index DB, PWA lite.

---

## 🐳 Docker Dev

```bash
cd komprenusa
docker compose up -d --build   # PHP 8.2 + Apache + MySQL 8 + phpMyAdmin
# CMS   : http://localhost:8080  (installer tampil bila config.php belum ada)
# PMA   : http://localhost:8081  (user kompresa / kompresa_dev)
```

Panduan lengkap: [docs/PANDUAN-DOCKER.md](docs/PANDUAN-DOCKER.md) · instalasi MySQL manual: [docs/PANDUAN-MYSQL-INSTALL.md](docs/PANDUAN-MYSQL-INSTALL.md).

---

## 📄 Lisensi

**Proprietary — © 2026 KOMPRESA · kompresornusa.web.id.** Kode & konten untuk penggunaan internal KOMPRESA. Logo merek pihak ketiga milik pemiliknya masing-masing (digunakan untuk identifikasi produk).

---

<div align="center">

<sub><b>KOMPRESA</b> · PUSAT SPAREPART AC & KOMPRESOR AC · Harco Glodok Lt.5 Blok F10, Jl. Hayam Wuruk, Jakarta Barat</sub><br>
<sub>💬 <b>Gugun Gunara</b> 0813-1651-6524 · <b>Mr. Aceng Kurnia</b> 0821-8211-060 · <b>Mr. Jajang Sutiyana</b> 0811-900-857</sub><br>
<sub><code>v1.9.5 «RAJAWALI EMAS»</code> · PHP 8.2 · dibangun dengan ❄️ dinginnya refrigeran & ⚡ hangatnya pelayanan, di Jakarta</sub>

<a href="#atas">⬆ kembali ke atas</a>

</div>
