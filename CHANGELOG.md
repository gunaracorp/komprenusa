# Changelog — KOMPRESA CMS

Format: [Keep a Changelog 1.1.0](https://keepachangelog.com/id/1.1.0/) · SemVer 2.0.0 · zona waktu Asia/Jakarta.

## [Unreleased]

### Added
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
