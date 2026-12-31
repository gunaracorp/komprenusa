<a id="atas"></a>
<div align="center">

<img src="assets/img/brand/lencana.png" alt="KOMPRESA — Pusat Sparepart AC & Kompresor AC" width="180" />

# KOMPRESA CMS

**PUSAT SPAREPART AC & KOMPRESOR AC**
*« CMS PHP murni — ringan, elegan, animasi penuh, SEO penuh, 3 bahasa, jalan di shared hosting mana pun »*

[![Versi](https://img.shields.io/badge/versi-v1.25.0_CENDRAWASIH_EMAS-4f46e5?style=for-the-badge&labelColor=1e1b4b)](#-riwayat-rilis)
[![PHP](https://img.shields.io/badge/PHP-8.2-777bb3?style=for-the-badge&logo=php&logoColor=white)](#persyaratan)
[![MySQL](https://img.shields.io/badge/DB-MySQL__utf8mb4-4479a1?style=for-the-badge&logo=mysql&logoColor=white)](#-instalasi-5-menit)
[![Bahasa](https://img.shields.io/badge/i18n-ID_·_EN_·_中文-e4002b?style=for-the-badge)](#-tiga-bahasa)
[![SEO](https://img.shields.io/badge/SEO-5_Lapis-15803d?style=for-the-badge)](#-seo-5-lapis)
[![WA](https://img.shields.io/badge/WhatsApp-2_Akun_Resmi-0f766e?style=for-the-badge&logo=whatsapp&logoColor=white)](#-sistem-whatsapp-dari-hulu-ke-hilir)
[![Hosting](https://img.shields.io/badge/target-Shared_Hosting-b45309?style=for-the-badge)](docs/DEPLOY-CPANEL.md)

**🌐 Situs resmi: [kompresornusa.web.id](https://kompresornusa.web.id) · 📍 Harco Glodok Lt.5 Blok F10, Jl. Hayam Wuruk, Jakarta Barat**

`0 dependensi composer` · `0 build step wajib` · `0 biaya bulanan` · `93 file PHP` · `1 CSS + 1 JS` (storefront) + `1 CSS + 1 JS` konsol admin · `10 animasi @keyframes + 10 interaksi JS` · `Installer web 4 langkah`

**[🚀 Mulai](#-instalasi-5-menit) · [✨ Fitur](#-fitur-dari-hulu-ke-hilir) · [💬 Sistem WhatsApp](#-sistem-whatsapp-dari-hulu-ke-hilir) · [🎬 Animasi](#-animasi--interaksi-lengkap) · [🗺️ Peta Kode](#-peta-kode) · [🌍 Tiga Bahasa](#-tiga-bahasa) · [📈 SEO](#-seo-5-lapis) · [🛠️ Admin](#-admin-cms) · [📖 Tutorial](docs/TUTORIAL-LENGKAP.md) · [🚢 Deploy](#-devops-dari-git-ke-situs-live)**

</div>

---

> **KOMPRESA CMS** adalah gabungan & penyempurnaan dari tiga repositori sebelumnya — [gunaracorp/bmp](https://github.com/gunaracorp/bmp), [gunaracorp/komprenusa](https://github.com/gunaracorp/komprenusa), dan [gunaracorp/sentra-sagara-klima](https://github.com/gunaracorp/sentra-sagara-klima) — di-*convert* menjadi **satu sistem CMS PHP + MySQL** yang bisa berjalan di shared hosting standar (cPanel), tanpa Node.js, tanpa Composer, tanpa VPS. CMS-nya "seperti WordPress, tapi bukan WordPress": lebih ringan (satu file CSS + satu file JS + pipeline minify dist), sudah **tiga bahasa** (Indonesia / English / 中文), satu tema terang identitas **biru-hijau KompresorNusa** (v1.18.0 — disarikan dari logo resmi via sampling piksel), serta navigasi storefront **KOMPRESA Signature** (v1.21.1 — pemulihan ke header stabil dengan menu katalog, pencarian, keranjang, dan drawer aksesibel; isi beranda tidak diubah) dengan **10 animasi @keyframes + 10 interaksi JavaScript** yang tetap hormat ke `prefers-reduced-motion`, mesin SEO 5 lapis dari pabriknya, panel admin **tema cerah + mode gelap** (v1.14.0) dengan **Media Manager drag & drop**, **draf otomatis anti mati lampu**, **pencari produk global**, dan **nama file gambar SEO otomatis**, dan **sistem WhatsApp 2 akun resmi** yang mengalir dari klik tombol mana pun sampai pesan kontekstual per produk masuk ke WA sales.

---

## 📑 Daftar Isi

| &nbsp; | &nbsp; | &nbsp; |
|:---|:---|:---|
| [⚙️ Persyaratan](#⚙️-persyaratan) | [🚀 Instalasi 5 Menit](#-instalasi-5-menit) | [✨ Fitur Hulu → Hilir](#-fitur-dari-hulu-ke-hilir) |
| [💬 Sistem WhatsApp](#-sistem-whatsapp-dari-hulu-ke-hilir) | [🎬 Animasi & Interaksi](#-animasi--interaksi-lengkap) | [🗂️ Peta Kode](#-peta-kode) |
| [🌍 Tiga Bahasa](#-tiga-bahasa) | [📈 SEO 5 Lapis](#-seo-5-lapis) | [🎨 Design System](#-design-system-ungu-biru) |
| [🛠️ Admin CMS](#-admin-cms) | [🔌 API Publik](#-api-publik) | [🔐 Keamanan](#-keamanan) |
| [🗄️ Database](#-database) | [⚡ Performa](#-performa-kenapa-ringan) | [🚢 DevOps & Deploy](#-devops-dari-git-ke-situs-live) |
| [🧪 Pengujian](#-pengujian) | [🧬 Evolusi Merek](#-evolusi-merek) | [📜 Riwayat Rilis](#-riwayat-rilis) |
| [🗺️ Roadmap](#-roadmap--99-langkah) | [🐳 Docker](#-docker-dev) | [📄 Lisensi](#-lisensi) |

---

## ⚙️ Persyaratan

| Item | Nilai | Catatan |
|---|---|---|
| **PHP** | **8.2** — standar yang diuji & disarankan | 8.1/8.3 juga lolos; installer menolak < 8.0 secara keras (halaman 503 trilingual). **Seluruh repo di-lint `php -l` di PHP 8.2 — 93/93 file OK, tanpa fitur PHP 8.3+.** |
| **Ekstensi PHP** | `pdo_mysql` *atau* `pdo_sqlite`, `mbstring`, `gd` (WebP aktif), `json` | Semua default di shared hosting umum; installer memeriksa di Langkah 1 |
| **Database** | MySQL 5.7+ / MariaDB 10.3+ (`utf8mb4`) **atau SQLite** | SQLite = mode demo/dev tanpa server DB |
| **Web server** | Apache + `mod_rewrite` (pretty URL) | Tanpa mod_rewrite pun jalan: mode kompatibilitas `/index.php/produk` |
| **Disk** | ± 64 MB (1.058 foto produk WebP + 86 logo merek + kode) | Folder `data/` writable (755) |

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

**Yang dibuat otomatis oleh installer:** 32 tabel (utf8mb4, siap 中文) · 739 produk · 58 merek · 10 kategori · 47 artikel · 4 halaman CMS · 7 FAQ · 13 testimoni · akun admin (super admin + 2 editor) · 2 kontak WhatsApp resmi · pengaturan kontak & SEO · `config.php` terkunci otomatis.

**Tanpa MySQL?** Pilih *mode SQLite* di langkah 2 — cocok untuk demo/hosting tanpa database. Ingin URL tanpa `mod_rewrite`? Centang opsi kompatibilitas — link otomatis jadi `/index.php/produk` yang jalan di **semua** hosting.

**Dev lokal:** `php -S localhost:8000 router.php` (PHP 8.2) atau **Docker** satu perintah — lihat [🐳 Docker Dev](#-docker-dev).

**Setelah go-live:** update lewat Git tidak butuh install ulang — migrasi DB berjalan otomatis tiap request (lihat [🗄️ Database](#-database)) dan pipeline deploy ada di [🚢 DevOps](#-devops-dari-git-ke-situs-live).

---

## ✨ Fitur (dari hulu ke hilir)

> Alur lengkap sistem, dari input admin di hulu sampai pengunjung & Google di hilir. Semua nomor terverifikasi langsung dari database & filesystem.

```mermaid
flowchart LR
    subgraph HULU["🏞️ HULU — Pengelolaan"]
        A["🛠️ Admin CMS<br/>24 modul, 3 bahasa"] --> B["🗄️ MySQL/SQLite<br/>32 tabel trilingual"]
        B --> C["🖼️ Media<br/>JPG/PNG → WebP ≤1600px<br/>+ nama file SEO otomatis"]
    end
    subgraph HILIR["🌊 HILIR — Pengunjung & Mesin"]
        B --> D["🏪 Storefront<br/>18+ rute publik"]
        B --> E["💬 WhatsApp<br/>2 akun resmi"]
        B --> F["📈 SEO 5 lapis<br/>sitemap · JSON-LD · RSS · llms.txt"]
        D --> G["📊 Analitik & Heatmap<br/>self-hosted, tanpa PII"]
    end
    C --> B
    G -.-> A
```

### 🏪 Storefront (18+ rute publik)

| Halaman / Rute | Isi |
|---|---|
| **Beranda** `/` | Hero ungu-biru + partikel canvas + typing rotator, counter statistik, 10 kategori (ikon SVG), produk unggulan, deal & banner promo berperiode, marquee 58 merek, keunggulan, artikel, testimoni (JSON-LD `aggregateRating`), FAQ (JSON-LD `FAQPage`), strip bundling, CTA WhatsApp 2 kontak |
| **Katalog** `/produk` | Filter kategori × merek × rentang harga, pencarian + autocomplete (`/api/search`), 5 mode sortir, pagination, facet spesifikasi `kunci = nilai`, skeleton loading |
| **Detail Produk** `/produk/{slug}` | Galeri 1–7 gambar (drag & drop, slot ★ UTAMA) + lightbox pinch-zoom, spesifikasi teknis, deskripsi markdown, tombol WhatsApp dengan pesan per-produk 3 bahasa, stok per gudang, produk terkait + cross-sell bundling, JSON-LD `Product`+`Offer` |
| **Landing Kategori** `/kategori/{slug}` & **Merek** `/merek/{slug}` | Landing SEO otomatis + intro trilingual + produk terfilter |
| **Kluster Tag** `/tag/{slug}` | Kumpulan produk lintas kategori dari tag bebas (many-to-many) |
| **Paket Bundling** `/bundling` & `/bundling/{slug}` | Paket 2+ SKU komponen lengkap (unit + sparepart + aksesori), harga paket, CTA WhatsApp dengan daftar paket otomatis (#39) |
| **Artikel** `/artikel` + `/artikel/{slug}` | 47 insight HVAC, markdown renderer aman, TOC otomatis, tag cloud, artikel terkait, penjadwalan publikasi |
| **Halaman CMS** `/halaman/{slug}` | Tentang Kami, Cara Pembelian, S&K, Privasi — bisa tambah halaman baru dari admin |
| **Keranjang Penawaran** `/keranjang` | Susun daftar produk → **pilih 1 dari 2 akun WA** → pesan terpasang otomatis (localStorage, tanpa login) (#41) |
| **Favorit** `/favorit` | Wishlist localStorage + badge header + halaman khusus (#46) |
| **Perbandingan** `/bandingkan` | Banding hingga 4 produk berdampingan + bar visual (#35) |
| **Portal Reseller** `/reseller` + `/reseller/portal` + `/reseller/permintaan` | Registrasi/login pelanggan grosir (bcrypt + aktivasi manual admin), riwayat permintaan penawaran + status (baru→diproses→selesai), pencatatan tanpa harga publik (#97) |
| **Area Layanan** `/area-layanan` | Cakupan 38 provinsi + respon penawaran per area |
| **Kontak** `/kontak` | Form pesan → tersimpan ke DB + honeypot anti-spam + peta Google Maps + kartu 2 kontak WA + email |
| **API Docs** `/api-docs` | Dokumentasi API publik v1 live + tautan `openapi.yaml` |
| **Utility** | `/sitemap*.xml` · `/robots.txt` · `/feed.xml` (RSS) · `/llms.txt` · `/status.json` (health check) · `/manifest.webmanifest` (PWA) · `/openapi.yaml` · 404 kustom trilingual + saran produk |

### ⚙️ Subsistem transversal

| Subsistem | Detail |
|---|---|
| 🗼 **Bottom-nav mobile** | Bar navigasi 4 ikon bawah (Beranda · Katalog · Keranjang · Favorit), label 1 baris (v1.9.3), aman `safe-area` iOS |
| 📴 **Offline PWA** | Service worker + halaman offline trilingual + shortcuts "Katalog" & "Keranjang" (#82) |
| 🔤 **Ikon SVG inline** | Sistem ikon `icon_svg()` — 45 ikon vektor, nol emoji-hilang, nol font ikon, anti karakter "???" (v1.9.1) |
| 🦶 **Footer «deep violet»** | 4 kolom identitas/tautan/kontak/WA + **band Legalitas & Kemitraan 4 entitas**: PT Sentra Indoklima (sejak 2007) · digiman.id · juraganwebsite.web.id · pusatperizinan.com (v1.9.2) |
| 🌐 **Switcher bahasa** | `ID · EN · 中文` di header, cookie 1 tahun, `<html lang>` + hreflang otomatis di semua halaman |
| 🧮 **Keranjang & favorit** | LocalStorage (tanpa cookie server), badge animasi, sinkron antar tab, GA4 ecommerce events tanpa harga (#62) |
| 🔥 **Heatmap-lite** | Scroll depth + klik per halaman → `/api/heat` (rate-limit), render zona panas di admin — self-hosted, **tanpa IP/PII** (#67) |
| 📊 **GA4 + Meta Pixel** | Kunci pengaturan, event ecommerce tanpa harga, `utm_source=wa` pada semua link WA (#63) |

---

## 💬 Sistem WhatsApp (dari hulu ke hilir)

Sistem konversi terpenting CMS ini — diatur penuh dari pengaturan admin sampai pesan yang diterima sales:

1. **Hulu — Pengaturan**: 2 kontak di Admin → Pengaturan (`wa_name_1..2` + `wa_number_1..2` + `wa_role_1..2`). Nama resmi: **Tn. H. Gugun Gunara, S.E. · Mr. Aceng Kurnia** (2 kontak resmi sejak v1.9.6).
2. **Helper**: `wa_link()` (normalisasi `62…`, pesan `rawurlencode`, UTM `utm_source=wa&utm_medium=web&utm_campaign={route}`), `wa_order_text()` (pesan per-produk trilingual + SKU + stok), `wa_context_text()` (pesan kontekstual per halaman — produk/kategori/artikel).
3. **Pemilih akun (v1.9.4; 2 kontak sejak v1.9.6)**: widget WA melayang di semua halaman menampilkan panel kontak resmi. **Semua** link `wa.me` di storefront di-intercept: pesan asli CTA disalin ke semua kontak, lalu panel terbuka — pengunjung memilih akun, pesan tidak hilang. Keranjang penawaran punya pemilih akunnya sendiri (2 tombol + isi keranjang otomatis).
4. **Hilir — GA4**: setiap pilihan terkirim sebagai event `whatsapp_click` dengan label halaman (tanpa data pribadi).

```mermaid
sequenceDiagram
    participant P as 👤 Pengunjung
    participant B as 🌐 Browser (intercept v1.9.4)
    participant W as 📱 Widget WA (2 akun)
    participant S as 💬 WhatsApp sales
    P->>B: klik CTA "Minta Penawaran" (halaman produk)
    B->>B: tangkap pesan asli CTA<br/>"Halo KOMPRESA, saya tertarik produk: … (SKU …)"
    B->>W: buka panel 2 kontak (pesan disalin ke semua)
    W-->>P: Tn. H. Gugun Gunara, S.E. · Mr. Aceng Kurnia
    P->>S: pilih akun → chat WA terbuka dgn pesan lengkap
    S-->>P: penawaran resmi, stok terkonfirmasi
```

---

## 🎬 Animasi & Interaksi (lengkap)

Semua animasi **vanilla JS + CSS murni** (tanpa GSAP/AOS/jQuery), di-setel lewat token `--dur-*`, dan **otomatis nonaktif** saat `prefers-reduced-motion: reduce` (guard `matchMedia` di JS + media query di CSS).

### 10 animasi `@keyframes` (`assets/css/kompresa.css`)

| Keyframe | Efek | Dipakai di |
|---|---|---|
| `aurora` | Gradasi latar hero bergerak super-lambat (siklus ±30 dtk) — hidup tapi tidak mengganggu | Hero beranda |
| `floaty` | Mengapung naik-turun lembut | Ikon dekoratif, badge WA |
| `marquee` | Baris logo merek berjalan terus, pause saat hover | Strip 58 merek beranda |
| `caret` | Kursor typing berkedip | Typing rotator hero (3 bahasa bergantian) |
| `shimmer` | Kilau highlight teks/CTA | Judul aksi, tombol glow |
| `skShimmer` | Skeleton loading sebelum konten gambar/daftar siap | Katalog, kartu produk |
| `spin` | Indikator loading memutar | Lightbox, tombol async |
| `wa-pop` | Panel WhatsApp muncul pop-scale dengan easing back | Panel pemilih 2 akun WA |
| `wa-pulse` | Denyut ring pada tombol WA melayang — penunjuk konversi | FAB WhatsApp |
| `drift` | Partikel latar bergerak drift pelan | Latar hero canvas |

### 10 interaksi JavaScript (`assets/js/kompresa.js`, 44,5 KB sumber / 32,1 KB dist)

| Interaksi | Cara kerja |
|---|---|
| **Scroll-reveal** | `IntersectionObserver` (5 instance) — elemen `.reveal` fade-slide berurutan (`transition-delay` berjenjang per anak) |
| **Partikel canvas** | 40 titik + garis koneksi antar-titik yang mendekat, di-setel ke `requestAnimationFrame` (6 siklus rAF di seluruh JS) — berhenti saat tab tidak aktif |
| **Counter statistik** | Angka 2007 · 7.439 proyek · 38 provinsi menghitung naik saat masuk viewport |
| **Typing rotator** | Kata bergantian per bahasa dengan ketik-hapus dan caret berkedip |
| **Tombol magnetik** | `.magnetic` — tombol CTA bergerak mengikuti kursor maks ±6px (transform, bukan top/left — tanpa reflow) |
| **Scroll progress bar** | Bar tipis di atas halaman mengikuti progres baca |
| **Header pintar** | Menyusut saat scroll turun, transparan di atas, bayangan saat menempel |
| **Parallax ringan** | Latar hero bergeser 0,3× kecepatan scroll |
| **Lightbox pinch-zoom** | Galeri produk: klik/sentuh → overlay, zoom pinch dua jari + drag satu jari (#87) |
| **Pull-to-refresh** | Gaya mobile-native di katalog (#88) |

### Micro-interaksi lain

`toast()` global (aksen ungu) · badge keranjang/favorit memantul saat bertambah · hover kartu produk terangkat + zoom foto · fokus ring `a11y` di semua elemen interaktif · skeleton shimmer sebelum gambar · transisi tema halus di semua komponen · `wa-pop` saat panel dibuka dari CTA mana pun (v1.9.4) · marquee pause-on-hover · vibrate navigator di aksi mobile tertentu.

---

## 🗂️ Peta Kode

```txt
komprenusa/
├── index.php               ← front controller storefront + router 3 mode + API publik
├── install.php             ← installer web 4 langkah (terkunci setelah install)
├── migrate.php             ← CLI migrasi DB (formal, idempoten)
├── router.php              ← untuk dev lokal: php -S localhost:8000 router.php
├── config-sample.php       ← template konfigurasi (installer menulis config.php)
├── cek-kompresa.php        ← diagnostik instalasi CLI-only (tidak bisa dibuka via web)
├── .htaccess               ← pretty URL + keamanan + cache + kompresi
├── app/
│   ├── bootstrap.php       ← config, session, PDO MySQL/SQLite, settings, i18n, v1.9.4
│   ├── schema.php          ← 32 tabel + index + seeding trilingual
│   ├── migrations.php      ← 21 migrasi formal (idempoten, jalan otomatis tiap request)
│   ├── helpers.php         ← e(), slugify, markdown aman, CSRF, upload WebP, wa_link/wa_order_text/wa_context_text
│   ├── models.php          ← katalog facet, home, artikel, statistik
│   ├── admin_widgets.php    ← data widget dasbor (tren, audit, dokumen, jadwal, kalender, kesehatan, tugas, notifikasi) — v1.24.0, hanya admin
│   ├── svg_charts.php       ← grafik SVG sisi server (sparkline, area, donat, gauge) tanpa library — v1.24.0
│   ├── seo.php             ← meta/OG/hreflang/JSON-LD/sitemap/robots/RSS/llms.txt
│   ├── pdf.php + docs_pdf.php ← penawaran/invoice/faktur PDF murni-PHP
│   └── qrcode.php          ← QR per produk murni-PHP (diverifikasi ZXing)
├── lang/
│   ├── id.php · en.php · zh.php    ← 325 kunci UI × 3 bahasa (sama persis)
│   └── installer.php        ← teks installer × 3 bahasa
├── views/                  ← 21 view storefront + 5 partial (header, footer, product-card, bottom-nav, wa-widget)
├── admin/                  ← front controller + layout konsol (treeview, rail, ⌘K, panel kanan) + 32 view (25 modul)
├── assets/
│   ├── css/kompresa.css    ← design system «UNGU BIRU» (72,6 KB sumber — 10 keyframes)
│   ├── css/admin.css       ← konsol admin (v1.24.0 «KASUARI EMAS») — tema terang default + gelap/otomatis, 8 warna aksen (token --acc-rgb)
│   ├── js/admin.js         ← konsol admin vanilla: treeview, rail, cari menu, dropdown, panel kanan, toast, alat kartu, palet ⌘K, kanban, tugas
│   ├── js/kompresa.js      ← reveal, partikel, cart, GA4, heatmap, intercept WA (44,5 KB sumber)
│   ├── dist/               ← kompresa.min.css (66,5 KB) + .min.js (32,1 KB) — hasil build
│   ├── img/brand/          ← logo resmi, lencana, favicon, OG image
│   ├── img/products/       ← 1.058 foto produk WebP
│   └── logos/              ← 86 logo merek dunia (PNG)
├── data/                   ← writable: uploads, logs, backup, sqlite (diblok .htaccess)
│   └── seed/               ← 7 file JSON sumber kebenaran + manifest gambar + CSV siap-import 20K (seed/import/)
├── data/lists/             ← master list Excel (20.096 SKU v3.0) + dataset historis
├── tools/                  ← minify · smoke_test · check_links · check_upload_access · build-demo · build_splash · backup_cron · weekly_report
├── tests/e2e/              ← uji browser Playwright 133 pemeriksaan (v1.25.0) — alat dev/CI, tidak ikut ke hosting
└── docs/                   ← TUTORIAL-LENGKAP · DEPLOY-CPANEL · AUTODEPLOY · DOCKER · MYSQL · OPS · IMAGE-AUTOPILOT · GIT-PUSH · WORKLOG · ROADMAP-99 · openapi.yaml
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
- **UI**: `t('nav_products')` membaca `lang/{id,en,zh}.php` — **325 kunci × 3 bahasa** (terverifikasi sama persis).
- **Data contoh**: nama produk & ringkasan sudah diterjemahkan via kamus domain HVAC (`Kompresor Daikin Rotary 1 PK R32` → `Daikin Rotary 1 HP Compressor R32` → `大金转子式1匹压缩机 R32`); 6 artikel unggulan ditulis penuh 3 bahasa.
- **Admin**: editor dengan tab 🇮🇩/🇬🇧/🇨🇳 — isi kolom bahasa lain untuk menampilkan konten dalam bahasa itu.
- **WhatsApp**: pesan CTA per produk ikut 3 bahasa (`wa_order_text`) — pengunjung versi 中文 mendapat pesan WA berbahasa Mandarin.

---

## 📈 SEO 5 Lapis

| Lapis | Implementasi |
|---|---|
| 1️⃣ Metadata | Title/description per halaman + template otomatis + canonical + `noindex` untuk halaman pencarian & staging |
| 2️⃣ Structured Data | JSON-LD: `Store` (foundingDate 2007, alamat Harco Glodok, alternateName Kompresor Nusa) · `WebSite`+SearchAction · `Product`+`Offer`+`AggregateRating` · `Article` · `BreadcrumbList` · `FAQPage` · `ItemList` |
| 3️⃣ Discoverability | `sitemap-index.xml` + `sitemap.xml` (produk inline ≤45.000 + chunk otomatis) + `sitemap-gambar.xml` dinamis + hreflang × 3 bahasa · `robots.txt` dinamis · `feed.xml` RSS · `llms.txt` untuk mesin jawaban AI |
| 4️⃣ hreflang | `<link rel="alternate" hreflang="id|en|zh-CN|x-default">` di semua halaman |
| 5️⃣ Kualitas Data | Angka resmi (2007 · 7.439 proyek · 38 provinsi · 739 produk ter-seed) konsisten di metadata, JSON-LD, dan pengaturan — katalog siap 20.096 SKU via import CSV |

> Submit `https://domainanda.com/sitemap.xml` ke Google Search Console setelah go-live. Verifikasi GSC bisa ditempel di Admin → Pengaturan.

---

## 🎨 Design System «UNGU BIRU»

| Token | Nilai | Kegunaan |
|---|---|---|
| `--cyan-hi` | `#4F46E5` | Primary — identitas ungu-biru (v1.9.1) |
| `--cyan` | `#4338CA` | Hover / teks kuat |
| `--heading` | `#1E1B4B` | Judul (indigo deep) |
| `--text` | `#1E293B` | Teks utama di latar terang |
| `--bg-0` | `#F7F7FC` | Latar halaman |
| `--panel-solid` | `#FFFFFF` | Kartu & panel |
| `--gold` | `#B45309` | Harga & badge hemat |
| `--wa` | `#0F766E` | Tombol WhatsApp resmi (teal) |
| Footer | `#312E81 → #1E1B4B` | Band legal «deep violet» (v1.9.2) |

Satu tema terang untuk storefront (mode gelap dihapus sejak v1.9.1 demi konsistensi merek). **Panel admin punya identitas sendiri: tema CERAH default + mode gelap opsional via toggle ☀️/🌙 (v1.14.0)** — preferensi diingat per browser, diterapkan tanpa kedipan. **19 kombinasi kontras diuji numerik — lulus WCAG 2.2 AA (7,7–16,0:1).** Seluruh detail animasi ada di [🎬 Animasi & Interaksi](#-animasi--interaksi-lengkap).

---

## 🛠️ Admin CMS

Login di `/admin` — sesi `httponly` + regenerasi ID saat login + *throttle* anti brute-force + idle timeout 60 menit. **25 modul**, **konsol admin v1.24.0 «KASUARI EMAS»** (pola AdminLTE 4 + Gentelella v4: menu berkelompok + mode rail, breadcrumb, dropdown notifikasi/akun, panel kanan Preferensi/Tugas/Pintasan, palet perintah Ctrl+K, alat kartu, toast, warna aksen — semua vanilla & progressive enhancement), tema **cerah default + terang/gelap/otomatis ☀️/🌙** (v1.14.0, v1.24.0), **pencari produk global ⌕ di topbar** (v1.16.0 — ketik nama/SKU dari halaman mana pun → langsung ke halaman edit), **tombol 🚀 Publish Sekarang + toggle tayang cepat di produk** (v1.17.0), semua editor konten punya **tab 3 bahasa** (kosong = fallback otomatis) + **riwayat revisi 5 terakhir** (artikel/halaman):

| Modul | Kemampuan |
|---|---|
| 📊 **Dashboard** | **Kartu KPI + sparkline, grafik area 7/30 hari & donat SVG, feed aktivitas, pesan, tugas (todo), kalender jadwal, Kesehatan Sistem** (v1.24.0), widget Stok Gudang & peringatan Stok Menipis, aksi cepat; panel bisa dilipat/diperbesar |
| 📦 **Produk** | CRUD + tab 3 bahasa + spesifikasi `kunci = nilai` + fitur + **Media Manager galeri 1–7 gambar ala WordPress** (thumbnail grid, drag & drop reorder, slot 1 berbadge ★ UTAMA, pratinjau upload instan, paste URL, draf otomatis anti mati lampu 💾) + **nama file otomatis SEO `{slug}-kompresornusa-01..07`** + harga diskon + badge + meta SEO + **status ketersediaan** (ready/pre-order/habis) + **duplikasi 1-klik** ⧉ + **tag bebas** (many-to-many → kluster `/tag/{slug}`) + **grafik riwayat harga internal** 📉 (sparkline SVG) + **QR & label cetak 88×50 mm** + **import/export CSV & bulk edit** (#31 #32 #34 — import kini 30.000 baris, commit per 500) + **filter status Live/Draft/Terjadwal** + **guard 413/419 ramah** + penjadwalan publikasi + diagnostik "Cari Produk" di `cek-kompresa.php` |
| 🗂️ **Kategori / 🏷️ Merek** | CRUD trilingual + icon + logo upload |
| 🎁 **Bundling** | Paket 2+ SKU: picker produk, qty per komponen, halaman publik + strip beranda (#39) |
| 📰 **Artikel / 📄 Halaman** | Editor markdown trilingual + tag + cover + penjadwalan + `in_nav` + **🕓 riwayat revisi 5 terakhir dengan restore 1-klik** (#56) |
| ❓ **FAQ / ⭐ Testimoni** | CRUD trilingual (FAQPage JSON-LD otomatis di beranda) + **foto pelanggan** + gerbang moderasi → `aggregateRating` JSON-LD |
| ✉️ **Pesan Masuk** | Kotak masuk dengan folder Semua/Belum dibaca/Sudah dibaca + tandai semua + balas WA (v1.24.0), tombol WhatsApp ke pengirim + baca/hapus + **notifikasi otomatis ke Telegram** |
| 📢 **Banner Promo** | Banner berperiode untuk beranda & katalog: gambar/URL, tautan, rentang tanggal, urutan (#69) |
| 💰 **Penjualan** | Surat Penawaran / Invoice / Faktur Jalan PDF (nomor KN-PEN/INV/SJ otomatis, murni-PHP) + **Papan Kanban seret-letakkan per status** (v1.24.0) |
| 🤝 **Reseller & Pelanggan** | Aktivasi portal reseller, status permintaan penawaran (baru→diproses→selesai), catatan admin (#97) |
| 🏭 **Gudang** | Stok per lokasi (Glodok & Timur), 🔀 transfer antar gudang atomic, 📜 riwayat mutasi berfilter (#95) |
| 📈 **Analitik** | Grafik SVG 30 hari (pageview/pesan/404), export CSV, konten terpopuler 7 hari, funnel internal |
| 🔥 **Heatmap** | Halaman & zona klik terpanas — self-hosted, tanpa PII (#67) |
| 🖼️ **Media v2** | Upload JPG/PNG → otomatis WebP max 1600px, album, alt-text 3 bahasa, regenerasi, **aksi massal pilih-banyak** (#52) |
| 👥 **Pengguna** | Admin/Editor, `password_hash`, proteksi hapus akun sendiri, meter kekuatan sandi + sortir kolom |
| ↪️ **Redirect** | 301/302 manager — penting saat migrasi dari situs lama |
| ⚙️ **Pengaturan** | Identitas trilingual, **2 kontak WhatsApp (nama/nomor/peran)**, sosial/marketplace, GA4/Meta Pixel, statistik resmi, maintenance mode, **toggle notifikasi Telegram**, catatan staging |
| 🧭 **Log Aktivitas** | Audit trail semua aksi admin/editor + filter aksi/entitas/tanggal (#6) |
| 🚀 **SEO Center** | Skor on-page ala RankMath, verifikasi GSC/Bing/Yandex, robots.txt anti-bot + crawl-delay, ping sitemap, monitor 404, validator hreflang |
| 💾 **Backup** | Export dump SQL semua tabel + backup berkala via cron + laporan mingguan email (#68) |

---

## 🔌 API Publik

| Endpoint | Isi |
|---|---|
| `GET /api/produk` | Daftar produk: filter `q`, `kategori`, `merek`, `page` — JSON meta+items |
| `GET /api/search?q=` | Autocomplete katalog (nama, SKU, merek) |
| `GET /produk/{slug}.json` | Detail produk lengkap trilingual (nama, spesifikasi, stok, gambar) |
| `GET /api/heat` | Endpoint heatmap-lite (rate-limit, tanpa PII) |
| `GET /openapi.yaml` | Spesifikasi **OpenAPI 3.1** lengkap — halaman `/api-docs` merendernya live |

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
- `config.php`, `data/`, `app/`, `lang/` dan skrip maintenance CLI diblok dari web via `.htaccess`
- Password disimpan `password_hash` (bcrypt) — tidak pernah plaintext
- Installer **terkunci otomatis** setelah instalasi (`installed => true`)
- Security headers + diagnostik CLI-only `cek-kompresa.php`; pemulihan izin CLI-only `fix-kompresa.php`; tidak ada endpoint purge web.

---

## 🗄️ Database

32 tabel MySQL InnoDB `utf8mb4_unicode_ci` (kompatibel penuh 中文): `settings`, `users`, `categories`, `brands`, `products`, `articles`, `pages`, `faqs`, `testimonials`, `contact_messages`, `contact_rate`, `redirects`, `media`, `audit_log`, `view_stats`, `seo_404s`, `documents` (penjualan), `api_rate`, `migrations`, `tags` + `product_tags` (#38), `revisions` (#56), `banners` (#69), `price_history` (#37), `branches` + `product_stock` (#95), `bundles` + `bundle_items` (#39), `stock_moves` (mutasi gudang), `heat_events` (heatmap-lite #67), `customers` + `customer_quotes` (portal reseller #97). Kolom konten memakai pasangan `*_id / *_en / *_zh`. Index performa di katalog siap tumbuh 20.000+ produk.

**Migrasi formal** (`app/migrations.php` — **21 migrasi** + CLI `php migrate.php`) berjalan otomatis tiap request — DB lama otomatis dapat tabel & kolom baru saat update kode, tanpa SQL manual. Migrasi terakhir `202612310003-admin-todos`: tabel `admin_todos` untuk tugas pribadi per pengguna di dasbor admin (v1.24.0). Sebelumnya `202612300001`: upsert idempoten produk unggulan **Copeland ZR250KCE-TWD-522 20PK** (6 foto unit asli) — harga & riwayat tidak disentuh.

---

## ⚡ Performa (kenapa ringan?)

| Aspek | KOMPRESA CMS | WordPress |
|---|---|---|
| File PHP per request | 8–10 include kecil | 50+ plugin hooks |
| CSS | 1 file dist **66,5 KB** | tema + plugin (100–500 KB) |
| JS | 1 file vanilla dist **32,1 KB** | jQuery + dependensi |
| Database query per halaman | 5–15 prepared statements | 30–100+ |
| Dependensi eksternal | **0** | banyak |

Pipeline minify (#13): layout otomatis memakai `assets/dist/kompresa.min.css` + `.min.js` dengan cache-busting `KOMPRESA_ASSET_VER` (v1.9.4); tanpa dist, fallback ke source utuh — tanpa konfigurasi. Ditambah: lazy loading gambar + `width/height` anti-CLS, gzip + cache header `.htaccess`, WebP semua foto, cache beranda, index DB katalog.

---

## 🚢 DevOps (dari Git ke situs live)

```mermaid
flowchart LR
    G["💻 git push origin main"] --> GH["🐙 GitHub Actions<br/>Lint PHP 8.2 + cPanel Autodeploy"]
    GH -->|hijau| CR["⏰ Cron cPanel Tier 2<br/>(≤15 menit) git pull + deploy"]
    CR --> MG["🧬 migrasi otomatis<br/>21 migrasi idempoten"]
    MG --> DST["📦 dist cache-busting<br/>ASSET_VER bump"]
    DST --> LIVE["🌐 kompresornusa.web.id<br/>/status.json health"]
    G -.->|deploy.sh --staging| STG["🕶️ Staging<br/>noindex otomatis"]
    LIVE -.->|masalah| RB["↩️ rollback.sh 1-klik"]
```

- **CI**: `.github/workflows/lint.yml` — lint 93 file PHP di PHP 8.2 + guard regresi admin & akses unggahan tiap push; `.github/workflows/e2e.yml` — 133 pemeriksaan browser (Playwright) di PHP 8.2 + SQLite tiap push; `.github/workflows/cpanel-deploy.yml` — autodeploy best-effort (WAF hosting bisa menantang UAPI GitHub — makanya ada **cron Tier 2** sebagai jalur utama, terbukti deploy ≤15 menit).
- **Health**: `GET /status.json` → `{"version":"1.16.0","codename":"BEO EMAS","database":"ok","php":"8.2.37"}`.
- **Staging**: `deploy.sh --staging` → subdomain staging dengan `noindex` otomatis (#72).
- **Rollback**: `rollback.sh` 1-klik ke rilis sebelumnya (#73).
- **Monitoring**: `scripts/uptime_monitor.py` + laporan mingguan email cron (#68) + backup SQL berkala.

---

## 🧪 Pengujian

- **Lint**: 93 file PHP di-lint `php -l` di **PHP 8.2** — semua OK; tanpa fitur PHP 8.3+ (scan `json_validate`, `#[\Override]`, dll bersih).
- **Smoke test resmi**: 23 cek storefront/API (+1 "Gambar unggahan" bila situs memuat unggahan) di server `php -S router.php` (PHP 8.2 + SQLite) — semua 200/302 benar, log error bersih.
- **QA visual**: beranda, katalog, detail produk, artikel, admin — di-screenshot desktop 1440px & mobile 390px dengan browser sungguhan.
- **Uji interaksi WA**: headless — klik CTA WA produk → panel 2 akun terbuka, pesan produk asli tersalin ke kedua kontak (2 kontak resmi sejak v1.9.6).
- **Uji v5 (headless, browser asli)**: upload 2 file galeri → tersimpan 2 gambar urut benar (fix token `{{upload:N}}`); draf otomatis → reload → panel "Pulihkan" mengembalikan seluruh field + urutan galeri; pencari global `?q=copeland` → 8 kandidat → klik → `/admin/produk/edit/{id}`; import 20.096 baris CSV → 2 detik, 0 ditolak; slug kapital → 301.
- **CI**: `.github/workflows/lint.yml` menjalankan lint PHP 8.2 + JS/JSON + guard keamanan, storefront, **konsol admin**, dan **akses gambar unggahan** (`php tools/check_upload_access.php`) di setiap push.
- **Uji konsol admin v1.24.0 (headless, browser asli)**: 108 pemeriksaan end-to-end — menu/rail/tema/aksen, alat kartu + persistensi, panel kanan, tugas via API (CSRF), palet ⌘K, Kanban seret-letakkan, kotak masuk, peran editor, ponsel 390px, tanpa-JavaScript, sapuan 37 rute admin — semua lolos, log error PHP kosong.
- **Uji browser tersimpan di repo (v1.25.0)**: `tests/e2e/e2e.mjs` — 133 pemeriksaan Playwright (132 perilaku + 1: `data/logs/app.log` kosong) terhadap `php -S` + SQLite; dijalankan GitHub Actions (`e2e.yml`) pada setiap push: dasbor & Kesehatan Sistem, tema/aksen/rail, palet perintah, panel kanan, alat kartu, tugas via API (CSRF 419/422), Kotak Masuk, Kanban, peran editor, ponsel 390px, tanpa-JS, sapuan 37 rute admin, dan storefront (indeks kategori/merek, daftar isi artikel, statistik hero, 108 tautan beranda).
- **Uji storefront v1.24.1–v1.24.3 (headless)**: total 132 pemeriksaan end-to-end — +24: indeks kategori (10 kartu) & merek (58 logo) dalam ID/EN/ZH, **seluruh 108 tautan internal beranda bukan 404/5xx**, daftar isi artikel = jumlah heading & anchor cocok, statistik hero (dengan JS dianimasikan ke nilai benar; tanpa-JS tampil utuh, HTML mentah memuat angka asli); smoke 23/23; log error PHP kosong.
- Alat bantu: `tests/e2e/` (Playwright) · `tools/smoke_test.php` · `tools/check_links.php` · `tools/check_upload_access.php` · `cek-kompresa.php` (diagnosa mandiri) · `scripts/uptime_monitor.py` (monitor uptime).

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

Data & aset dipanen lalu diperluas terus-menerus: kini **739 produk ter-seed + master list 20.096 SKU** (CSV siap-import), **86 logo merek**, **1.058 foto WebP**, **47 artikel**, 7 FAQ, 13 testimoni — semuanya di-rebrand ke KOMPRESA (kompresornusa.web.id). Repo lama **tidak diubah sama sekali**.

---

## 📜 Riwayat Rilis

> 🔢 **Peta penomoran ulang (31-12-2026, permintaan pemilik demi kesinambungan):** `v5.0.0→v1.14.0 · v5.1.0→v1.15.0 · v5.2.0→v1.16.0` dan `v1.9.2→v1.9.1 · v1.9.3→v1.9.2 · … · v1.9.9→v1.9.8` (v1.9.1 lama tidak pernah dirilis). Commit git sebelum titik ini menyimpan nomor asli — tidak ada riwayat yang diubah, hanya label yang diselaraskan.

| Versi | Codename | Tanggal | Ringkasan |
|---|---|---|---|
| v1.25.0 | 🐦 **CENDRAWASIH EMAS** | 2027-01-01 | **Rencana Induk Upgrade + tes yang dapat diulang** — `docs/UPGRADE-MASTER-PLAN.md` (20 proyek, 6 fase, status diverifikasi) masuk ke roadmap; `tests/e2e/` (133 pemeriksaan Playwright, bootstrap & seed SQLite) + workflow `e2e.yml` tiap push; `tests/` tidak ikut ke hosting. |
| v1.24.3 | 🦤 **KASUARI EMAS IV** | 2026-12-31 | **Perbaikan penting — semua gambar unggahan 403** — `data/.htaccess` menolak seluruh `data/` termasuk `data/uploads/` (sejak v1.4.0); kini allow-list gambar unggahan + `Require all granted` di folder unggahan, deploy menyalin `.htaccess` unggahan. **Kesehatan Sistem** kini memeriksa akses gambar unggahan; guard CI + smoke test ditambah. |
| v1.24.2 | 🦤 **KASUARI EMAS III** | 2026-12-31 | **Perbaikan statistik hero beranda** — "Tahun Pengalaman" kini = tahun berjalan − tahun berdiri (dulu tampil "2.008" karena tahun diformat pemisah ribuan); angka statistik dirender server sehingga tanpa-JS/mesin pencari melihat nilai asli (dulu "0"), JS menganimasikan dari 0; e2e 130. |
| v1.24.1 | 🦤 **KASUARI EMAS II** | 2026-12-31 | **Perbaikan storefront** — tautan menu "Kategori" & "Merek" yang 404 kini membuka halaman indeks kategori & merek (trilingual, masuk sitemap), daftar isi artikel yang tak pernah tampil diperbaiki; smoke 23 cek, e2e 124. Tanpa perubahan header/CSS/JS. |
| v1.24.0 | 🦤 **KASUARI EMAS** | 2026-12-31 | **Konsol Admin** — pola AdminLTE 4 + Gentelella v4 (MIT) diadopsi ke panel admin: menu berkelompok + mode rail + cari menu, breadcrumb, dropdown notifikasi/akun, panel kanan Preferensi/Tugas/Pintasan, palet perintah Ctrl+K, alat kartu, toast, tema terang/gelap/otomatis, 8 warna aksen; dasbor baru (KPI + sparkline, grafik/donat SVG, feed, tugas, kalender, **Kesehatan Sistem**); Papan Kanban penjualan seret-letakkan; kotak masuk berfolder. Fix: dasbor 500 bila ada dokumen, dan halaman Pengunjung 500 sejak v1.17.0 (tanpa `?d=`). Hanya panel admin — storefront tak tersentuh. |
| v1.23.0 | 🐦 **JALAK EMAS** | 2026-12-31 | Tombol 🛠 Perbaiki Izin File (chmod massal sekali klik), regen tidak mengunci ulang file, satu konfirmasi hapus, progress upload jujur |
| v1.22.0 | 🐦 **MURAI EMAS** | 2026-12-31 | Fix gambar upload 403 di storefront (chmod setelah tulis), anti gambar duplikat (sha1), anti produk duplikat (SKU) |
| v1.21.2 | 🐦 **KUCIAK EMAS II** | 2026-12-31 | **Patch kritis Media Picker** — modal tidak lagi muncul sendiri menutupi form edit produk (benturan `[hidden]` vs `display:flex`) + perbaikan SyntaxError JS picker; alur pilih-gambar→galeri diverifikasi browser. |
| v1.21.1 | ◈ **SIGNATURE RECOVERY** | 2026-12-31 | **Pemulihan storefront header** — mengembalikan template, CSS dan JavaScript header ke versi stabil 1.19.1 setelah laporan beranda putih; aset minified dibangun ulang, cache dinaikkan, isi beranda dan fitur non-header tidak disentuh. |
| v1.21.0 | ◈ **NUSA SIGNATURE REFINED** | 2026-12-31 | **Redesain menyeluruh header storefront** — information ribbon branding bergerak, satu mega-menu katalog terpadu (Produk/Kategori/Merek/Bundling/Area Kirim + halaman CMS dinamis), nav desktop tertata, dan side drawer mobile/tablet; kontras brand dan reduced-motion dijaga. |
| v1.20.0 | 🐦 **KUCIAK EMAS** | 2026-12-31 | **Bug gambar produk tuntas + Media Hub v3** — anti "path hantu" (alasan gagal upload selalu terlihat), sanitasi galeri, sinkron otomatis seluruh gambar produk & disk ke Media Library, upload multi 24 file, badge "dipakai di N konten", 🖼️ Media Picker di form produk. |
| v1.19.1 | ✦ **NUSA SIGNATURE FLEX** | 2026-12-31 | **Header lebih ringkas & responsif** — ikon favorit dan tombol WhatsApp dikeluarkan dari header/drawer; mega-menu desktop dipertahankan, katalog serta informasi CMS menjadi dropdown accordion di tablet/mobile; pencarian, keranjang, bahasa, dan semua route tetap tersedia. |
| v1.19.0 | ✦ **NUSA SIGNATURE** | 2026-12-31 | **Header Signature** — utility rail identitas, katalog mega-menu (Produk/Kategori/Merek/Bundling/Area Kirim), menu Informasi dinamis, search dan quick actions lebih proporsional; drawer tablet/mobile dengan focus management, focus trap, Esc, scrim, scroll lock; cache aset + service worker diperbarui. |
| v1.18.0 | 🪶 **CENDERAWASIH EMAS** | 2026-12-31 | **Header standar internasional** — logo resmi KompresorNusa (webp 34KB), nav berikon, drawer mobile penuh fitur (search/nav/bahasa/WA + scrim + Esc + scroll-lock), palet situs dimigrasi ke biru-hijau brand hasil sampling logo, kontras WCAG AA terverifikasi. |
| v1.17.0 | 🦢 **KUNTUL EMAS** | 2026-12-31 | **Sistem pengunjung first-party** — tanpa IP & identitas (unik, referrer, perangkat/browser, jam tersibuk, pengunjung aktif live, modul 👥 Pengunjung, badge footer 🔴/👥, retensi 180 hari, DNT dihormati) + tombol **🚀 Publish Sekarang** di CMS produk & toggle tayang cepat di daftar. |
| v1.16.2 | 🛡️ **PENGAWAL EMAS** | 2026-12-31 | **Tuntaskan sweep keamanan** — sisa kunci lama di 3 berkas dibersihkan (`install.php`, panduan autodeploy, panduan v1.0.3); guard CI kini benar-benar menegakkan (bug `!`+`set -e` diperbaiki, pemindaian diperluas seluruh repo); arahan installer & panduan diganti instruksi CLI sesuai SECURITY.md. |
| v1.16.1 | 🦅 **GARDA EMAS** | 2026-12-31 | **Patch keamanan kritis** — `cek-kompresa.php` dan `fix-kompresa.php` hanya CLI; kunci statis dihapus; mode purge HTTP dihapus; aturan `.htaccess` menolak akses web; CI memeriksa regresi; panduan cPanel diperbarui. |
| v1.16.0 | 🦜 **BEO EMAS** | 2026-12-31 | **Pencari produk global di topbar** — ketik nama/SKU/slug dari halaman admin mana pun → dropdown 8 kandidat (pratinjau gambar + status Live/Draft/Terjadwal) → langsung ke halaman edit; navigasi keyboard ↑↓ Enter Esc; endpoint JSON `/admin/cari-produk` |
| v1.15.0 | 🐦 **KUCICA EMAS** | 2026-12-31 | **Rilis perbaikan tanpa lompatan** — fix urutan galeri melompat bila ada file ditolak server di tengah antrean (token `{{upload:N}}` kini dipetakan ke index input via `__upload_map`); audit ulang 25 rute GET + 11 handler simpan + alur publik di skala 20K SKU: semua bersih 0 warning |
| v1.14.0 | 🦅 **GARUDA EMAS** | 2026-12-31 | **Tema CMS cerah default + toggle ☀️/🌙** (palet putih-indigo profesional, seluruh komponen ikut: sidebar, tabel, form, flash, media manager, login, SEO Analyzer; preferensi diingat, anti-kedip) + **nama file gambar SEO otomatis** `{slug-produk}-kompresornusa-01..07` (anti-timpa, batas 80 karakter, konsisten WebP/fallback/thumb) |
| v1.13.0 | 🐦 **KEPODANG JAWA** | 2026-12-30 | **Draf otomatis anti mati lampu** (localStorage per produk: autosave saat mengetik & saat tab ditutup, panel "Pulihkan" dengan urutan galeri + pratinjau file, buang otomatis bila server lebih baru / simpan sukses) + **fix kritis v1.11.0**: file galeri dari browser tak pernah terkirim (input dikosongkan setelah pratinjau → token tanpa file) — kini disinkronkan via `DataTransfer` saat submit, urutan drag dihormati; file sah tanpa token tak lagi dibuang |
| v1.12.0 | 🐦 **JALAK SUREN** | 2026-12-30 | **Audit full-power 20K SKU** — fix ±45 bacaan `$_POST` tanpa null-guard (warning "Undefined array key" + nilai diam-diam salah di seluruh handler admin: produk, banner, merek, kategori, artikel, halaman, area) via helper `post_str()`/`post_int()`; **slug kapital 301** ke slug kanonik (tautan WhatsApp/UGC `/produk/Copeland-…` tidak lagi 404); **filter status Live/Draft/Terjadwal** di daftar produk admin; fix ternary double-read `availability` & `place`; guard 413 `post_max_size` + 419 CSRF ramah; import CSV 30K baris; diagnostik "Cari Produk" di cek-kompresa |
| v1.11.0 | 🦅 **ELANG JAWA** | 2026-12-30 | **Media Manager galeri ala WordPress** (thumbnail grid, drag & drop reorder, badge ★ UTAMA slot 1, pratinjau upload instan, paste URL, token `{{upload:N}}` — urutan drag dihormati server); **simpan produk tak bisa gagal diam-diam** (placeholder otomatis + peringatan per file); status pill Live/Draft/Terjadwal; import CSV 2.000→30.000 baris (commit per 500) + kolom `price`/`compare_at`; diagnostik "Cari Produk"; master list 20.096 SKU + CSV siap-import; migrasi produk Copeland ZR250KCE-TWD-522 6 foto asli |
| v1.10.0 | 🦜 **KAKATUA MALUKU** | 2026-12-30 | **Galeri produk 1–7 gambar** (upload multiple + URL per baris, wajib 1 / maks 7, slot bernomor, potong otomatis di form & import CSV) + **metadata SEO penuh** (OG multi-gambar 4, `og:image:alt/width/height`, `twitter:image:alt`, `article:published/modified_time`, JSON-LD Product ekspor seluruh galeri, `dateModified` artikel dari `updated_at`) + fix bug URL ganda gambar eksternal (`image_abs()`), upload multiple gagal senyap, `trim(null)` PHP 8.1 |
| v1.9.8 | 🦜 **CENDRAWASIH EMAS** | 2026-12-24 | **Tag kini diinput satu-per-satu** (chips ×, Enter/koma, saran tag lama + tag populer 1-klik) di form produk & artikel; tombol ⚡ slug otomatis; guard "perubahan belum disimpan"; tombol salin URL produk; fix 4 bug tampilan (cmp-bar kontras, badge favorit/bottom-nav, var `--text-muted`) + file VERSION dimutakhirkan |
| v1.9.7 | 🕊️ **PERKUTUT EMAS** | 2026-12-24 | Fix SEO dari laporan GSC: sitemap hanya 127 URL padahal katalog 743 produk — **semua URL produk kini inline di `/sitemap.xml`** (874 URL, lastmod per produk, hreflang utuh); robots.txt + deklarasi `sitemap-gambar.xml`; chunk #18 tetap kompatibel (inline ≤45.000 produk) |
| v1.9.6 | 🐦 **MURAI EMAS** | 2026-12-24 | Kontak WA resmi kini **2 orang** (Tn. H. Gugun Gunara, S.E. · Mr. Aceng Kurnia) sesuai arahan pemilik — kontak ke-3 dihapus seluruhnya (settings DB via migrasi `202612240002-wa-2-kontak`, seed, installer, form admin, widget WA, keranjang penawaran, dokumentasi) |
| v1.9.5 | 🐦 **WALET EMAS** | 2026-12-24 | Audit CMS "tidak ada fitur yang tidak bisa diklik": fix **Simpan FAQ → 500** (input slug pada tabel tanpa kolom slug — kini hanya tampil untuk entitas berkolem slug + filter kolom sesuai skema di handler) dan **redirect duplikat → 500** (kini flash ramah + catch terakhir semua kegagalan simpan); 60+ rute GET & 12 alur POST diverifikasi runtime — 100% OK |
| v1.9.4 | 🪁 **RAJAWALI EMAS** | 2026-12-24 | Semua klik wa.me (CTA WA & penawaran) membuka **pemilih akun WhatsApp resmi** dengan pesan asli dipertahankan; nama kontak digelar lengkap (**Tn. H. Gugun Gunara, S.E. · Mr. Aceng Kurnia**); FAQ janji "ganti 2x lipat" dihapus (terlalu berat) — via migrasi DB + seed |
| v1.9.3 | 🦅 **ELANG EMAS** | 2026-12-24 | Fix tampilan menyeluruh: dist CSS/JS usang di-build ulang (akar masalah ikon SVG raksasa & layout kacau), header 1 baris s/d 1600px, deskripsi produk render markdown, kontras badge merek, bottom-nav 1 baris; README/WORKLOG di-refresh penuh; **standarisasi PHP 8.2** (Docker, CI, semua panduan) |
| v1.9.2 | 💜 **UNGU BIRU** | 2026-12-24 | Footer «deep violet» + band Legalitas & Kemitraan 4 entitas (PT Sentra Indoklima sejak 2007 · digiman.id · juraganwebsite.web.id · pusatperizinan.com) + branding Kompresor Nusa di JSON-LD & llms.txt + audit SEO penuh |
| v1.9.1 | 💜 **UNGU BIRU** | 2026-12-24 | Rebrand 1 tema terang ungu-biru (#4F46E5) — mode gelap dihapus; sistem ikon SVG anti-"??"; header v2 satu baris; 19 kombinasi kontras lulus WCAG AA; fix tombol kartu & token CSS |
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
| v1.0.1 | 🤖 **IMAGE AUTOPILOT** | 2026-12-10 | 1 SKU = 3 ilustrasi studio — 453 WebP baru (151 SKU × utama/detail/samping, 800×800), standar nama `<sku>-<slug>-01-utama|02-detail|03-samping.webp`, chip KOMPRESA, manifest `product-images-manifest.csv`, alt text qualifier "ilustrasi produk" + panduan `docs/PANDUAN-IMAGE-AUTOPILOT.md` |
| v1.0.0 | 🦅 **GARUDA NUSANTARA** | 2026-12-10 | Rilis perdana: CMS PHP+MySQL trilingual, installer web, SEO 5 lapis, admin 14 modul |

Detail: [CHANGELOG.md](CHANGELOG.md) — format Keep a Changelog. Catatan kerja per sesi: [docs/WORKLOG.md](docs/WORKLOG.md).

---

## 🗺️ Roadmap — 99 Langkah Menuju Website Terlengkap

Rencana lengkap ada di **[docs/ROADMAP-99.md](docs/ROADMAP-99.md)** — 10 fase × 99 langkah konkret (dengan status ✅/⬜ yang selalu diperbarui setiap rilis):

**Lanjutan setelah Roadmap-99 — Rencana Induk Upgrade 2027** ([docs/UPGRADE-MASTER-PLAN.md](docs/UPGRADE-MASTER-PLAN.md), diterima 1 Januari 2027): 20 proyek GitHub yang cocok untuk shared hosting, 6 fase, tanpa VPS/daemon. Urutan yang disepakati: **Fase 1 tes yang dapat diulang** (✅ Playwright masuk repo di v1.25.0; PHPUnit & PHPStan berikutnya) → Fase 2 UX admin (Tabulator, Flatpickr, Tom Select) → Fase 3 storefront (Swiper, PhotoSwipe, GSAP terbatas) → Fase 4 (PhpSpreadsheet, PHPMailer, Dompdf bila perlu) → Fase 5–6 (ECharts, Lighthouse, ZAP). Jangan memasang 20 proyek sekaligus.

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

**✅ Selesai: 87/99 langkah + 4 paket penjualan** — v1.14.0–v1.16.0 melampaui Roadmap-99 atas permintaan pemilik: **v1.16.0 «BEO EMAS»** pencari produk global topbar · **v1.15.0 «KUCICA EMAS»** fix urutan galeri · **v1.14.0 «GARUDA EMAS»** tema cerah + nama file gambar SEO · **v1.13.0 «KEPODANG JAWA»** draf otomatis anti mati lampu · **v1.12.0 «JALAK SUREN»** audit 20K SKU · **v1.11.0 «ELANG JAWA»** Media Manager drag & drop. Sebelumnya **v1.9.6 «MURAI EMAS»**: kontak WA resmi dirampingkan menjadi 2 orang sesuai arahan pemilik. Sebelumnya **v1.9.5 «WALET EMAS»**: audit CMS penuh — semua tombol & alur simpan admin diverifikasi runtime, 2 bug 500 diperbaiki. Sebelumnya **v1.9.4 «RAJAWALI EMAS»**: penyempurnaan alur konversi WhatsApp (pemilih akun resmi di semua CTA + nama gelar lengkap) sesuai arahan pemilik. Sebelumnya **v1.9.0 «CAMAR EMAS»**: #97 (portal reseller pencatatan tanpa harga publik), #67 (heatmap-lite self-hosted tanpa PII), #62 (GA4 ecommerce events tanpa harga), #72 (staging environment). Sebelumnya v1.8.0 «ALAP-ALAP EMAS»: #39 (paket bundling 2+ SKU end-to-end), #73 (rollback 1-klik), lanjutan #52 (aksi massal media), #61 (widget stok gudang di dashboard), #95 (transfer antar gudang + riwayat mutasi). Sebelumnya v1.7.0 «RANGKONG EMAS»: #40 (QR per produk + label cetak, diverifikasi ZXing), #52 (media library v2), #68 (laporan mingguan email), #76 (Docker dev), #95 (multi-gudang stok). Sebelumnya v1.6.0 «MERAK EMAS»: #37 (riwayat harga internal + sparkline), #38 (tag produk bebas + kluster `/tag/`), #56 (riwayat revisi + restore), #59 (testimoni foto + aggregateRating), #69 (banner promo manager), #93 (notifikasi Telegram). Sebelumnya v1.5.0 «NURI HIJAU»: #31 #32 #34 #35 #53 #54 #80 #84 #85 #89 #98. Sebelumnya v1.4.0 «JALAK BALI»: #5 #6 #8 #9, #33 #36, #46, #61 #63 #64 #65 #66, #74 #75, #82 #87 #88. Sebelumnya v1.0.1: security headers, health check, lazy loading + CLS, gzip, cache aset, index DB, PWA lite.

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
<sub>💬 <b>Tn. H. Gugun Gunara, S.E.</b> 0813-1651-6524 · <b>Mr. Aceng Kurnia</b> 0821-8211-060</sub><br>
<sub><code>v1.25.0 «CENDRAWASIH EMAS»</code> · PHP 8.2 · dibangun dengan ❄️ dinginnya refrigeran & ⚡ hangatnya pelayanan, di Jakarta</sub>

<a href="#atas">⬆ kembali ke atas</a>

</div>
