# KOMPRESA UPGRADE MASTER PLAN
## Edisi shared hosting / cPanel — PHP 8.2, HTML, CSS, JavaScript, MySQL

> **Status: DI TERIMA SEBAGAI ROADMAP RESMI (1 Januari 2027, v1.25.0 «CENDRAWASIH EMAS»).** Dokumen ini adalah tahap lanjutan [ROADMAP-99](ROADMAP-99.md) (87/99 langkah selesai). Setiap klaim fakta di bagian 2 diverifikasi ulang terhadap repo: **seluruh path file, folder, dan tabel yang disebut ada** (65 path diperiksa; `data/backup/` dibuat saat runtime; `assets/vendor/`, `composer.json` memang belum ada). Eksekusi tetap bertahap seperti bagian 6 — jangan memasang 20 proyek sekaligus.

## Status eksekusi (diperbarui setiap rilis)

| Fase | Isi | Status |
|---|---|---|
| 0 — Kunci baseline & keamanan | smoke test, guard akses unggahan, deploy + rollback, staging | 🟡 Sebagian — smoke 23 cek, `tools/check_upload_access.php`, `.cpanel/deploy.sh` (rsync + snapshot + `rollback.sh`, `--staging`) sudah ada; PHP produksi teramati 8.2.37 (LiteSpeed). Baseline Lighthouse/screenshot belum disimpan. |
| 1 — Tes yang dapat diulang | PHPUnit, PHPStan, Playwright | 🟡 Playwright **✅ v1.25.0** — `tests/e2e/` (133 pemeriksaan) + `.github/workflows/e2e.yml` berjalan tiap push. PHPUnit & PHPStan ⬜ berikutnya. |
| 2 — UX admin | Tabulator, Flatpickr, Tom Select, Floating UI | ⬜ Belum dimulai |
| 3 — Storefront | Swiper, PhotoSwipe, GSAP, Leaflet | ⬜ Belum dimulai |
| 4 — Excel, email, PDF | PhpSpreadsheet, PHPMailer, Dompdf | ⬜ Belum dimulai |
| 5 — Analitik & pencarian | ECharts, Fuse.js, DOMPurify | ⬜ Belum dimulai |
| 6 — Audit kualitas | Lighthouse, OWASP ZAP | ⬜ Belum dimulai |

**Repository yang ditinjau:** https://github.com/gunaracorp/komprenusa  
**Branch:** `main`  
**Snapshot audit:** 31 Desember 2026  
**Versi aplikasi yang terdeteksi:** `1.24.3 (KASUARI EMAS IV)` dari `VERSION` dan konstanta di `app/bootstrap.php`.

> Dokumen ini adalah rencana perubahan, bukan klaim bahwa integrasi sudah dipasang. Status tiap fase diperbarui di tabel berikut setiap rilis.

---

# 1. Keputusan arsitektur yang tidak boleh dilanggar

KOMPRESA tetap berjalan sebagai aplikasi **PHP 8.2 + HTML + CSS + JavaScript + MySQL/MariaDB di shared hosting/cPanel**. SQLite tetap dipertahankan untuk demo/pengembangan sesuai rancangan saat ini.

**Tidak ada VPS. Tidak ada service daemon. Tidak ada Redis/Valkey, Elasticsearch/Meilisearch, Node-RED, n8n, Chatwoot self-hosted, Superset, Docker, atau proses Node.js yang harus hidup di server produksi.**

Aturan implementasi:

1. Semua library browser disimpan lokal di `assets/vendor/`; jangan membuat website bergantung pada CDN untuk fitur inti.
2. Semua library PHP yang dipakai saat runtime disertakan sebagai file rilis di `vendor/` atau paket sumber yang diperlukan. Jangan mengandalkan Composer harus tersedia di cPanel.
3. Composer boleh dipakai **di komputer developer atau GitHub Actions** untuk menyusun dependensi PHP. Hasil runtime yang dibutuhkan harus sudah ikut dalam paket deployment.
4. Node.js hanya boleh menjadi alat uji/build di komputer developer atau GitHub Actions, bukan syarat menjalankan website.
5. Jangan mengimpor framework admin besar baru. Admin KOMPRESA sudah memiliki shell sendiri, tema Light/Dark/Auto, navigasi, command palette, Kanban, todo, dashboard, tabel, dan JavaScript vanilla.
6. Jangan memuat semua library di setiap halaman. Load hanya pada halaman yang memerlukannya.
7. Jangan mengubah skema database untuk library yang hanya mengubah tampilan atau cara pengujian.
8. Semua perubahan harus lewat staging, backup file + database, tes penerimaan, baru deploy produksi.

## Yang sengaja tidak dipakai

| Proyek / pendekatan | Keputusan | Alasan |
|---|---|---|
| Meilisearch / Elasticsearch | Tidak dipakai | Memerlukan service pencarian terpisah. Optimalkan pencarian PHP/MySQL yang sudah ada. |
| Redis / Valkey | Tidak dipakai | Memerlukan service cache terpisah. Gunakan cache file/PHP yang kompatibel dengan hosting. |
| n8n / Node-RED | Tidak dipakai | Memerlukan proses service yang berjalan terus-menerus. Integrasi sederhana dilakukan dengan PHP + cPanel Cron. |
| Chatwoot self-hosted | Tidak dipakai | Bukan komponen PHP yang dapat ditempel ke shared hosting biasa. Gunakan kanal customer service yang sudah tersedia atau layanan eksternal secara terpisah. |
| Apache Superset | Tidak dipakai | Server BI tersendiri; gunakan dashboard KOMPRESA berbasis PHP dan grafik JavaScript. |
| Uptime Kuma | Tidak dipakai | Membutuhkan service monitoring sendiri. Gunakan cron/check eksternal atau fitur monitoring hosting. |
| Tabler / AdminLTE sebagai pengganti total admin | Tidak dipakai | Admin KOMPRESA sudah mempunyai desain dan perilaku sendiri; transplantasi UI penuh berisiko merusak tema, navigasi, dan alur yang telah diuji. |

---

# 2. Hasil pemeriksaan struktur kode saat ini

## 2.1 Peta folder aktual

```text
komprenusa/
├── .github/workflows/
│   ├── lint.yml                  # PHP lint, JS/JSON check, regression guards
│   └── cpanel-deploy.yml         # workflow deployment cPanel
├── .cpanel/
│   ├── autopull.sh
│   ├── deploy.sh                 # deploy + backup release + rollback
│   └── rollback.sh
├── admin/
│   ├── index.php                 # front controller/routing + handler admin
│   ├── layout.php                # shell admin
│   └── views/
│       ├── dashboard.php
│       ├── analitik.php
│       ├── list.php
│       ├── form-product.php
│       ├── media.php
│       ├── import-produk.php
│       ├── gudang.php
│       ├── gudang-transfer.php
│       ├── gudang-mutasi.php
│       ├── penjualan.php
│       ├── penjualan-form.php
│       └── ...
├── app/
│   ├── bootstrap.php             # config, session, PDO, logging, migrations
│   ├── schema.php                # schema awal dan seeding
│   ├── migrations.php            # migration registry
│   ├── helpers.php               # escaping, CSRF, Markdown, upload GD/WebP
│   ├── models.php                # query katalog, produk, gudang, statistik, cache
│   ├── admin_widgets.php         # data widget dashboard admin
│   ├── svg_charts.php            # grafik SVG saat ini
│   ├── pdf.php                   # MiniPDF murni PHP
│   ├── docs_pdf.php              # penawaran, invoice, faktur jalan
│   ├── qrcode.php                # QR murni PHP
│   └── ...
├── views/
│   ├── layout.php                # layout storefront
│   ├── home.php
│   ├── catalog.php
│   ├── product.php
│   ├── area.php
│   ├── contact.php
│   └── partials/
│       ├── header.php
│       ├── footer.php
│       └── product-card.php
├── assets/
│   ├── css/kompresa.css
│   ├── css/admin.css
│   ├── js/kompresa.js
│   ├── js/admin.js
│   ├── js/seo-analyzer.js
│   ├── js/tag-chips.js
│   ├── dist/kompresa.min.css
│   ├── dist/kompresa.min.js
│   ├── data/wilayah.json
│   ├── sw.js                      # service worker / PWA
│   └── ...
├── data/
│   ├── seed/                      # seed produk/kategori/merek/konten
│   ├── uploads/                   # file runtime, dipertahankan saat deploy (.htaccess v1.24.3: gambar publik)
│   ├── .htaccess                   # v1.24.3: hanya gambar uploads/ yang dilayani
│   ├── logs/                      # log runtime
│   └── backup/                    # backup runtime
├── tools/
│   ├── minify.php
│   ├── smoke_test.php
│   ├── check_upload_access.php
│   ├── check_links.php
│   ├── backup_cron.php
│   └── weekly_report.php
├── tests/e2e/                    # (v1.25.0) uji browser Playwright — dev/CI saja, tidak ke hosting
│   ├── e2e.mjs
│   ├── bootstrap.php
│   ├── seed.php
│   └── package.json
├── docs/
│   ├── SECURITY.md
│   ├── DEPLOY-CPANEL.md
│   ├── PANDUAN-OPS.md
│   └── ...
├── index.php / router.php / install.php / migrate.php
└── README.md / VERSION / CHANGELOG.md
```

Catatan: `assets/vendor/`, `composer.json`, dan `composer.lock` belum ada di repository (usulan baru). `tests/` **sudah ada sejak v1.25.0** (`tests/e2e/`: e2e Playwright, seed, bootstrap — hanya alat pengembang/CI, tidak dijalankan di hosting).

## 2.2 Fondasi yang sudah tersedia — jangan dibuat ulang

| Area | Yang sudah ada |
|---|---|
| Runtime | PHP 8.2, PDO MySQL/SQLite, session, konfigurasi, error handler terpusat di `app/bootstrap.php`. |
| Database | 32 tabel disebut di README; tabel inti termasuk `products`, `categories`, `brands`, `articles`, `media`, `audit_log`, `view_stats`, `tags`, `product_tags`, `branches`, `product_stock`, `stock_moves`, `bundles`, `customers`, `customer_quotes`, `visits`, `admin_todos`, dan ledger `migrations`. |
| Migrasi | `app/migrations.php` mempunyai registry migrasi idempoten; dipanggil otomatis saat aplikasi bootstrap dan dapat dijalankan melalui `migrate.php`. |
| Produk | Katalog, facet, pencarian, 1–7 gambar, WebP, thumbnail, kompatibilitas/spesifikasi, perbandingan, tag, bundling, jadwal tayang, CSV import/export. |
| Media | `image_save_upload()` di `app/helpers.php` memakai `finfo`, GD, WebP, resize maks. sekitar 1600 px, thumbnail, dan folder `data/uploads/`. Media Hub mempunyai pencarian, bulk action, sinkronisasi, dan progress upload. |
| Gudang | Multi-gudang, stok per cabang, transfer stok, mutasi, serta riwayat. |
| Penjualan | Penawaran, invoice, faktur jalan, Kanban status; PDF saat ini dibuat oleh `MiniPDF` murni PHP. |
| Grafik | Grafik SVG server-side melalui `app/svg_charts.php`; data dashboard melalui `app/admin_widgets.php` dan `app/models.php`. |
| Cache | Sudah ada helper cache file/PHP yang dipakai beberapa query, termasuk ringkasan gudang, tag, banner, dan data agregat. Jangan menambah cache layer baru sebelum cache yang ada diaudit. |
| Frontend | Vanilla JS; `assets/js/kompresa.js` sekitar 977 baris dan `assets/js/admin.js` sekitar 41 KB. Ada IntersectionObserver, scroll reveal, partikel, counter, pencarian/autocomplete, PWA, serta perilaku admin. |
| Keamanan | CSRF helper, prepared statements, validasi upload MIME memakai `finfo`, session, log, guard CI, dan aturan `.htaccess`. |
| Uji | `tools/smoke_test.php`, `tools/check_upload_access.php`, `tools/check_links.php`; GitHub Actions lint PHP, syntax JS/JSON, dan regression guards. |
| Deploy | cPanel deploy menjaga `config.php`, SQLite, uploads, logs, backup; ada backup release dan rollback. |

## 2.3 Risiko struktur yang harus diatasi sebelum penambahan fitur

1. `admin/index.php` adalah front controller sekaligus kumpulan handler besar. Jangan terus menambah logika fitur kompleks di sana. Handler baru sebaiknya dipisah ke file modul/service dan dipanggil dari route yang sudah ada.
2. `tools/minify.php` saat ini membangun `assets/dist/kompresa.min.css` dan `assets/dist/kompresa.min.js` dari satu file sumber storefront. Jangan menggabungkan vendor ke file itu secara otomatis tanpa perubahan pipeline dan pengujian.
3. `assets/sw.js` mempunyai cache version. Setiap penambahan aset yang perlu dicache harus menaikkan cache key dan menguji purge cache lama.
4. `.cpanel/deploy.sh` mempunyai jalur `rsync` dan jalur fallback `cp`. Bila nanti menggunakan PHP `vendor/`, jalur fallback wajib diperbarui karena daftar item saat ini belum mencakup `vendor/`. (v1.25.0: rsync mengecualikan `tests/` agar suite uji tidak pernah terpasang di hosting.)
5. `data/uploads/` dan `.htaccess` di area `data/` pernah menjadi sumber regresi akses gambar. Jangan mengubah aturan akses folder ini tanpa menjalankan `tools/check_upload_access.php` serta smoke test URL gambar.
6. README menyatakan zero Composer/Node sebagai karakteristik deployment. Jangan mengubahnya menjadi syarat server produksi. Bila library Composer ditambahkan, dependensi runtime harus sudah dibundel ke release.
7. README menyebut beberapa pengujian browser, tetapi tree repository (saat audit) belum memperlihatkan suite `tests/` yang bisa dijalankan ulang. **✅ Ditangani v1.25.0:** `tests/e2e/e2e.mjs` (133 pemeriksaan Playwright), `tests/e2e/bootstrap.php` (DB SQLite uji + akun uji), `tests/e2e/seed.php`, dan workflow `e2e.yml` — hasil uji browser kini tes tersimpan, bukan klaim. `tests/` tidak ikut ke hosting (dikecualikan `deploy.sh`; skrip PHP-nya menolak dijalankan lewat web).

---

# 3. Daftar 20 proyek GitHub yang sesuai shared hosting

**Arti status:**
- **P1 — prioritas:** bernilai tinggi dan layak dikerjakan lebih awal.
- **P2 — kondisional:** dikerjakan bila modul terkait memang membutuhkan fitur tersebut.
- **P3 — opsional:** hanya bila ada kebutuhan nyata; jangan dipasang demi jumlah.
- **DEV — alat pengembangan/CI:** tidak ikut berjalan di cPanel produksi.

Semua file JavaScript/CSS browser harus disimpan lokal dan di-load per halaman. Tidak ada vendor CDN sebagai ketergantungan utama.

## 3.1 Frontend dan admin UI

| No. | Proyek | Status dan fungsi | Penempatan file yang diusulkan | File/modul KOMPRESA yang dipetakan | Dependensi dan database | Risiko utama | Tes penerimaan |
|---:|---|---|---|---|---|---|---|
| 1 | [GSAP](https://github.com/greensock/GSAP) | P2 — animasi premium untuk hero, section reveal khusus, atau angka/statistik. Bukan mengganti seluruh CSS animation. | `assets/vendor/gsap/gsap.min.js`; `assets/js/modules/home-motion.js` | `views/home.php`, `views/layout.php`, `assets/js/kompresa.js`, `assets/css/kompresa.css` | File JS lokal; tidak ada DB. Ikuti Standard No-Charge License GreenSock, bukan asumsi MIT. | Animasi berlebihan, CLS, CPU ponsel, elemen hilang saat JS gagal. | Tanpa JS semua konten terlihat; `prefers-reduced-motion` dihormati; tidak ada layout shift baru; uji Android kelas menengah dan desktop. |
| 2 | [Swiper](https://github.com/nolimits4web/swiper) | P2 — carousel banner, merek, produk unggulan atau rekomendasi. | `assets/vendor/swiper/swiper-bundle.min.js`, `.css`; `assets/js/modules/swiper-init.js` | `views/home.php`, `views/product.php`, `views/partials/product-card.php` | JS + CSS; tidak ada DB. | Konflik dengan swipe/drag galeri yang sudah ada; duplikasi inisialisasi; bundle global terlalu besar. | Swipe sentuh, navigasi keyboard, ukuran 360/390/768/1440 px; jika JS mati, item tetap berupa daftar/grid yang dapat dibaca. |
| 3 | [PhotoSwipe](https://github.com/dimsemenov/photoswipe) | P2 — lightbox galeri produk dengan zoom, keyboard, dan gesture. Tambahkan hanya bila galeri yang ada belum memenuhi uji aksesibilitas/zoom. | `assets/vendor/photoswipe/`; `assets/js/modules/product-gallery.js` | `views/product.php`, `admin/views/form-product.php` hanya bila preview admin memang perlu; `assets/css/kompresa.css` | JS/CSS lokal; tanpa DB. MIT menurut proyek. | Konflik dengan thumbnail/gallery handler saat ini; ukuran file gambar besar; caption/alt tidak cocok. | 1–7 gambar; buka/tutup Esc; panah kiri/kanan; zoom sentuh; alt benar; fallback gambar biasa berfungsi. |
| 4 | [Apache ECharts](https://github.com/apache/echarts) | P2 — dashboard analitik lebih kaya; SVG saat ini tetap menjadi fallback. | `assets/vendor/echarts/echarts.min.js`; `assets/js/modules/admin-charts.js` | `admin/views/analitik.php`, `admin/views/dashboard.php`, `app/admin_widgets.php`, `app/svg_charts.php` | JS lokal; gunakan data statistik yang sudah ada (`view_stats`, `visits`, `heat_events`, `contact_messages`, `documents`); tanpa DB baru. | Grafik berat, data mismatch, grafik kosong tanpa JS, kebocoran nilai bisnis. | Angka chart sama dengan query sumber; 7/30 hari konsisten; fallback SVG masih tampil; tidak ada request ke API pihak ketiga. |
| 5 | [Tabulator](https://github.com/olifolkerd/tabulator) | P1/P2 — tabel admin dengan filter, sorting, column visibility, dan pagination server-side. | `assets/vendor/tabulator/`; `assets/js/modules/admin-tables.js`; opsional `assets/css/vendor/tabulator.min.css` | `admin/views/list.php`, `admin/views/gudang.php`, `admin/views/gudang-mutasi.php`, `admin/views/penjualan.php`, `admin/views/pelanggan.php` | JS/CSS; gunakan tabel dan query yang sudah ada. **Jangan kirim 20.000 SKU sekaligus ke browser.** Endpoint JSON baru di `app/admin_api/` bila diperlukan; tanpa DB baru. | Membebani shared hosting/browser jika semua baris dimuat; data admin bocor bila endpoint lupa auth/role; tabel lama rusak. | Pagination server-side; maksimal 50–100 baris per request; prepared statement; role check; search/sort tetap benar; export tidak mengubah data. |
| 6 | [Tom Select](https://github.com/orchidjs/tom-select) | P2 — select searchable untuk merek, kategori, cabang, filter yang panjang. | `assets/vendor/tom-select/`; `assets/js/modules/select-enhance.js` | `admin/views/form-product.php`, `admin/views/form-generic.php`, `admin/views/gudang-transfer.php`, `views/catalog.php` secara selektif | JS/CSS; tidak ada DB. Native `<select>` tetap menjadi sumber nilai. | Mengganggu submit form, keyboard, atau field trilingual; enhancement tidak perlu pada dropdown kecil. | Pilihan tersimpan tepat; keyboard accessible; tanpa JS select biasa tetap bisa dipakai; nilai GET filter katalog tetap sama. |
| 7 | [Flatpickr](https://github.com/flatpickr/flatpickr) | P2 — date/time picker untuk jadwal produk, banner, dan dokumen. | `assets/vendor/flatpickr/`; `assets/js/modules/date-fields.js` | `admin/views/form-product.php`, `admin/views/banner-form.php` bila form tersebut digunakan, `admin/views/penjualan-form.php`, `admin/layout.php` | JS/CSS; gunakan kolom yang sudah ada: `products.published_at`, `articles.published_at`, `banners.start_at/end_at`, `documents.tanggal`. Tidak perlu migrasi baru. | Format tanggal lokal salah, timezone berubah, data string lama tidak terbaca. | Simpan ISO yang konsisten; uji Asia/Jakarta; tanggal lampau/masa depan; native input tetap fallback; tidak mengubah data existing. |
| 8 | [SortableJS](https://github.com/SortableJS/Sortable) | P3 — alternatif drag-sort untuk galeri atau urutan banner. **Jangan langsung mengganti** drag-and-drop native yang sudah ada. | `assets/vendor/sortablejs/Sortable.min.js`; `assets/js/modules/sortable-media.js` | `admin/views/form-product.php`, `admin/views/media.php`, `admin/views/banner.php` | JS lokal; urutan galeri saat ini disimpan dalam JSON kolom `products.images`; urutan lain memakai kolom `sort` yang sudah ada. Tidak perlu DB baru. | Doble handler dengan native drag; urutan file upload dan token `{{upload:N}}` berubah; touch conflict. | Drag/reorder + file upload multi-select tetap sesuai urutan; file invalid di tengah antrean tidak menggeser index; simpan dan reload menghasilkan urutan sama. |
| 9 | [Leaflet](https://github.com/Leaflet/Leaflet) | P3 — peta area layanan/cabang jika data koordinat sudah valid. | `assets/vendor/leaflet/`; `assets/js/modules/service-map.js`; opsional `assets/data/coverage.geojson` | `views/area.php`, `views/contact.php`, `admin/views/gudang.php` | JS/CSS + data GeoJSON statis. Awal tidak perlu DB; koordinat cabang bisa direncanakan sebagai migrasi kemudian bila memang dibutuhkan. Tile map berasal dari penyedia eksternal; bukan dari VPS KOMPRESA. | Tile provider memiliki kebijakan/limit; koordinat salah; peta gagal saat koneksi lemah. Jangan bergantung pada server tile publik gratis untuk traffic besar. | Peta hanya muncul bila koordinat tersedia; daftar alamat tetap terlihat tanpa peta; tile provider terdokumentasi; tidak menampilkan alamat/cabang fiktif. |
| 10 | [DOMPurify](https://github.com/cure53/DOMPurify) | P1 bila menambah rich-text HTML atau merender HTML dari AJAX; selain itu belum perlu dipasang. | `assets/vendor/dompurify/purify.min.js`; `assets/js/modules/safe-html.js` | `assets/js/admin.js`, `assets/js/kompresa.js`, preview artikel/produk yang benar-benar memakai HTML dinamis | JS lokal; tidak ada DB. Tetap gunakan `e()` dan sanitasi server-side. | Salah menganggap sanitasi browser menggantikan escaping server-side; konfigurasi allow-list terlalu longgar. | Payload XSS uji tidak dieksekusi; output server tetap escaped; Markdown renderer yang sudah ada tidak diganti tanpa tes. |
| 11 | [Floating UI](https://github.com/floating-ui/floating-ui) | P3 — tooltip/popover yang posisi dan collision handling-nya lebih baik pada form admin. | `assets/vendor/floating-ui/`; `assets/js/modules/admin-popovers.js` | `admin/layout.php`, `admin/views/form-product.php`, `admin/views/settings.php`, `assets/css/admin.css` | Bundle browser lokal; tidak ada DB. | Tooltip menutup kontrol penting, tidak keyboard-accessible, atau menutupi layar ponsel. | Fokus keyboard dan Escape; posisi tidak keluar viewport; sentuh mobile; isi tooltip tersedia juga sebagai teks/label. |
| 12 | [Fuse.js](https://github.com/krisk/Fuse) | P3 — pencarian fuzzy untuk daftar lokal kecil, misalnya navigasi, kategori, atau daftar pilihan yang telah dimuat. Bukan mesin pencari 20K SKU. | `assets/vendor/fuse/fuse.min.js`; `assets/js/modules/local-fuzzy-search.js` | `admin/layout.php`, `admin.js`, `views/catalog.php` hanya untuk subset lokal | JS lokal; tanpa DB. Endpoint pencarian produk PHP/MySQL yang ada tetap menjadi sumber utama. | Mengunduh indeks 20K produk membuat halaman berat dan data stale. | Batasi dataset lokal (misalnya daftar kecil yang memang sudah dirender); pencarian utama tetap server-side; hasil tidak berubah saat JavaScript dimatikan. |

## 3.2 Library PHP untuk shared hosting

| No. | Proyek | Status dan fungsi | Penempatan file yang diusulkan | File/modul KOMPRESA yang dipetakan | Dependensi dan database | Risiko utama | Tes penerimaan |
|---:|---|---|---|---|---|---|---|
| 13 | [PhpSpreadsheet](https://github.com/PHPOffice/PhpSpreadsheet) | P1 untuk XLSX; tambah kemampuan Excel tanpa menghapus CSV yang sudah berjalan. | `app/integrations/excel.php`; `admin/views/import-produk-xlsx.php`; `vendor/` hasil build | `admin/index.php` route import/export, `admin/views/import-produk.php`, `app/models.php` hanya untuk query data | PHP 8.2+ pada versi terbaru; Composer dependencies dibundel saat release. Cek ekstensi PHP/ZIP/XML di cPanel. Gunakan tabel `products`, `brands`, `categories`; tidak perlu DB baru. | Pemakaian RAM tinggi; file xlsx berbahaya; `post_max_size`; batas waktu proses shared hosting. | CSV lama tetap lulus; XLSX kecil dan menengah import/export benar; validasi per baris; batching; rollback batch gagal; cap ukuran file; uji file rusak dan formula. |
| 14 | [PHPMailer](https://github.com/PHPMailer/PHPMailer) | P1 bila KOMPRESA perlu SMTP autentik dan email transaksional/reports yang dapat diandalkan. | `app/integrations/mailer.php`; `vendor/phpmailer/` atau sumber paket; template email di `app/email-templates/` | `admin/views/settings.php`, `admin/views/messages.php`, `tools/weekly_report.php`, handler form `views/contact.php` | SMTP eksternal (layanan email), PHP + OpenSSL. Tidak memerlukan VPS. Simpan secret di `config.php` yang tidak masuk Git atau file konfigurasi di luar webroot. **Jangan simpan password SMTP di tabel `settings`.** | Password SMTP bocor; email gagal akibat host/port/egress hosting; pengiriman sinkron timeout; spam. | TLS/STARTTLS berhasil; email ID/EN/ZH terbaca; header injection ditolak; secret tak muncul di log/database/repo; pesan kontak tetap tersimpan walau SMTP gagal. |
| 15 | [Dompdf](https://github.com/dompdf/dompdf) | P2 — PDF berbasis HTML untuk dokumen yang butuh tabel kompleks, font Unicode, atau layout multibahasa. Jangan mengganti MiniPDF saat ini. | `app/integrations/pdf_html.php`; template di `app/pdf-templates/`; temp/font cache di lokasi privat | `app/pdf.php`, `app/docs_pdf.php`, `admin/views/penjualan-form.php`, route PDF di `admin/index.php` | PHP, ext-dom, mbstring; GD untuk image processing; direktori temp/font harus writable. Dependensi Composer dibundel. Tidak ada DB baru. | Penggunaan RAM/CPU tinggi; remote image/font menjadi SSRF; HTML/CSS tidak seluruhnya didukung; Chinese font harus disediakan. | PDF 1 dan multi-halaman; ID/EN/ZH; tabel panjang; tidak memuat URL luar yang tidak diizinkan; PDF lama MiniPDF tetap tersedia sebagai fallback. |

## 3.3 Quality engineering — hanya komputer developer/GitHub Actions, bukan server produksi

| No. | Proyek | Status dan fungsi | Penempatan file yang diusulkan | File/modul KOMPRESA yang dipetakan | Dependensi dan database | Risiko utama | Tes penerimaan |
|---:|---|---|---|---|---|---|---|
| 16 | [PHPUnit](https://github.com/sebastianbergmann/phpunit) | P1 — unit/integration test untuk helper, query, migrasi, dan service PHP. | `tests/bootstrap.php`; `tests/Unit/`; `tests/Integration/`; `phpunit.xml` | `app/helpers.php`, `app/models.php`, `app/migrations.php`, `app/pdf.php`, `app/docs_pdf.php`, `tools/` | Composer dev dependency atau PHAR di CI; SQLite sementara untuk test DB; tidak dipasang ke runtime produksi. | Test menulis ke DB produksi; test tergantung waktu/timezone; assertion palsu karena mock terlalu banyak. | Semua test memakai DB sementara; tidak pernah menyentuh `config.php` produksi; jalankan pada PHP 8.2; uji migrasi idempoten dua kali. |
| 17 | [PHPStan](https://github.com/phpstan/phpstan) | P1 — static analysis untuk bug type, null, array shape dan alur kode PHP. | `phpstan.neon`; baseline awal bila diperlukan; workflow `lint.yml` | Awal: `app/`, `tools/`, `admin/` bertahap; jangan langsung level tertinggi pada seluruh legacy code. | PHAR atau Composer dev dependency di CI; tidak ada DB/runtime dependency. | Noise terlalu banyak jika level langsung terlalu tinggi; baseline menyembunyikan bug baru bila tidak dikontrol. | Mulai level 3 atau konfigurasi konservatif; temuan baru tidak bertambah; baseline hanya berisi temuan existing yang disetujui dan punya issue. |
| 18 | [Playwright](https://github.com/microsoft/playwright) | P1 — browser E2E untuk storefront dan admin sesungguhnya. | `tests/e2e/`; `playwright.config.js`; `tests/e2e/package.json` atau konfigurasi root yang terisolasi | `/`, `/produk`, detail produk, bahasa ID/EN/ZH, `/admin/login`, produk, media, gudang, penjualan, mobile drawer | Node/browser hanya di komputer developer atau GitHub Actions. Test staging menggunakan akun tes khusus dari GitHub Secrets; bukan akun admin produksi. | Test mengubah data produksi; timing/flaky; browser tidak tersedia di shared hosting. | Tes dijalankan terhadap staging/test DB; alur login/role/CSRF/CRUD/galeri/CSV/penawaran; viewport 390 px; console error dan PHP log tidak bertambah. |
| 19 | [Lighthouse](https://github.com/GoogleChrome/lighthouse) | P2 — audit performa, accessibility, SEO, best practices. | `tests/performance/` atau workflow `lighthouse.yml`; hasil JSON/HTML sebagai artifact CI | `views/home.php`, `views/catalog.php`, `views/product.php`, `views/article.php`, `views/layout.php`, `assets/css/kompresa.css`, `assets/js/kompresa.js` | Browser/Node pada CI atau komputer developer. Tidak ada DB. | Skor berubah karena jaringan, GA4, cache, atau lokasi runner; jangan mengejar skor dengan menghilangkan fitur penting. | Baseline tersimpan untuk 3 halaman utama; target awal Performance ≥85, Accessibility ≥95, SEO ≥95 pada kondisi CI yang konsisten; LCP/CLS dibandingkan baseline. |
| 20 | [OWASP ZAP](https://github.com/zaproxy/zaproxy) | P1 — baseline DAST keamanan pada staging yang dimiliki KOMPRESA. | `.github/workflows/zap-baseline.yml`; `tests/security/` untuk konfigurasi dan pengecualian | `.htaccess`, `app/bootstrap.php`, `app/helpers.php`, `admin/index.php`, API publik, upload, login, form kontak | Dijalankan di GitHub Actions atau komputer developer. Tidak ada runtime dependency produksi. | Jangan scan produksi secara agresif; false positive; akun admin atau data sensitif masuk laporan. | Baseline scan hanya staging; tidak ada temuan High/Critical yang belum ditangani; login/upload/API diuji; report dibatasi aksesnya. |

---

# 4. File baru dan perubahan yang diperlukan

## 4.1 Struktur tambahan yang direkomendasikan

```text
assets/
├── vendor/                       # vendor JS/CSS lokal, versi dipin
│   ├── gsap/
│   ├── swiper/
│   ├── photoswipe/
│   ├── echarts/
│   ├── tabulator/
│   ├── tom-select/
│   ├── flatpickr/
│   ├── sortablejs/
│   ├── leaflet/
│   ├── dompurify/
│   ├── floating-ui/
│   └── fuse/
└── js/modules/                   # initializer KOMPRESA, bukan salinan upstream
    ├── home-motion.js
    ├── swiper-init.js
    ├── product-gallery.js
    ├── admin-charts.js
    ├── admin-tables.js
    ├── select-enhance.js
    ├── date-fields.js
    ├── sortable-media.js
    ├── service-map.js
    ├── safe-html.js
    ├── admin-popovers.js
    └── local-fuzzy-search.js

app/
├── integrations/
│   ├── excel.php                 # wrapper PhpSpreadsheet
│   ├── mailer.php                # wrapper PHPMailer
│   └── pdf_html.php              # wrapper Dompdf (opsional)
└── admin_api/                    # endpoint JSON admin baru bila diperlukan
    └── ...

tests/
├── e2e/                      # ✅ v1.25.0 (e2e.mjs, bootstrap.php, seed.php, package.json)
├── bootstrap.php              # ⬜ PHPUnit (Fase 1 berikutnya)
├── Unit/                      # ⬜
├── Integration/               # ⬜
├── performance/               # ⬜
└── security/                   # ⬜

phpunit.xml
phpstan.neon
composer.json                     # hanya bila PHP runtime packages benar-benar disetujui
composer.lock
THIRD-PARTY-LICENSES.md
```

## 4.2 Perubahan file yang sudah ada

| File sekarang | Perubahan yang diizinkan | Yang jangan dilakukan |
|---|---|---|
| `views/layout.php` | Tambahkan loader aset halaman secara kondisional; tambah script vendor hanya untuk halaman yang menggunakan. | Jangan memuat 12 vendor JS di semua halaman; jangan menghapus meta SEO, JSON-LD, PWA, atau script config KOMPRESA. |
| `admin/layout.php` | Tambah stylesheet/script per route; pertahankan tema Light/Dark/Auto, nav, command palette, data `kaData`, dan progressive enhancement. | Jangan ganti shell admin dengan framework lain; jangan menghapus script yang mengelola fungsi admin. |
| `assets/js/kompresa.js` | Panggil modul per halaman secara defensif atau biarkan initializer terpisah. | Jangan menumpuk semua library dan semua inisialisasi ke satu file besar. |
| `assets/js/admin.js` | Integrasi komponen admin melalui modul terpisah. | Jangan menghilangkan pola `store(fn)` yang mengisolasi error fitur; satu modul gagal tidak boleh mematikan seluruh admin. |
| `assets/css/kompresa.css` / `admin.css` | Tambahkan CSS adapter KOMPRESA yang kecil dan scoped. | Jangan menimpa variabel warna, breakpoints, focus state, dan style tema yang sudah ada dari library global. |
| `tools/minify.php` | Pertahankan build saat ini; jika diperlukan, tambahkan minifikasi file milik KOMPRESA satu per satu. | Jangan minify vendor dengan regex yang menghapus komentar lisensi; jangan mengubah format JS vendor. |
| `assets/sw.js` | Tambahkan aset vendor ke cache hanya jika offline use memang dibutuhkan; naikkan cache key. | Jangan mempertahankan cache key lama setelah mengganti nama/versi aset. |
| `app/bootstrap.php` | Tambahkan loader Composer secara malas/terkontrol bila PHP package disetujui; jika SMTP secrets diperlukan, perluas pemuatan konfigurasi rahasia dari luar webroot. | Jangan menginisialisasi semua dependensi PHP di tiap request bila route tidak membutuhkannya; jangan mencatat secret ke error log. |
| `app/migrations.php` | Hanya tambah migrasi idempoten bila benar-benar ada field/tabel baru. | Jangan ubah ID migrasi yang sudah dirilis; jangan menambah tabel untuk library JS. |
| `admin/index.php` | Tambah route tipis yang mendelegasikan ke modul baru; endpoint JSON wajib auth, role-check, validasi input, dan prepared statements. | Jangan terus memperpanjang file ini dengan parser Excel/PDF dan logika kompleks. |
| `.cpanel/deploy.sh` | Jika `vendor/` ditambahkan, masukkan `vendor/` ke daftar item pada jalur fallback `cp`; cek hasil `rsync` dan fallback. (✅ v1.25.0: `tests/` dikecualikan dari rsync; `data/uploads/.htaccess` ikut disalin sejak v1.24.3.) | Jangan menimpa `config.php`, `data/uploads/`, `data/logs/`, `data/backup/`, atau database runtime. |
| `.gitignore` | Tentukan satu strategi eksplisit untuk dependensi runtime (`vendor/` dibundel dalam release atau dibangun sebagai artifact). | Jangan sampai release production kehilangan `vendor/autoload.php`. |
| `.htaccess` dan `data/.htaccess` | Tambah aturan perlindungan untuk `vendor/`, direktori temp, dan file test bila diperlukan. | Jangan menghalangi akses publik yang sah ke `data/uploads` dan thumbnail produk. |

---

# 5. Perubahan database

## 5.1 Migrasi yang tidak diperlukan

Untuk GSAP, Swiper, PhotoSwipe, ECharts, Tabulator, Tom Select, Flatpickr, SortableJS, Leaflet berbasis GeoJSON statis, DOMPurify, Floating UI, Fuse.js, PHPUnit, PHPStan, Playwright, Lighthouse, dan ZAP: **tidak perlu tabel atau kolom baru**.

Untuk PhpSpreadsheet, PHPMailer, dan Dompdf: **tidak perlu tabel baru untuk versi pertama**. Gunakan tabel produk/media/pesan/dokumen yang sudah ada dan log yang sudah tersedia. Jika kelak perlu antrean email atau histori pengiriman terstruktur, baru ajukan migrasi terpisah.

## 5.2 Indeks SQL hanya berdasarkan bukti

Tabulator tidak boleh mengunduh seluruh data. Endpoint harus membaca halaman data melalui query PHP/MySQL. Sebelum menambah indeks:

1. Identifikasi query filter/sort paling berat dari `admin/index.php` dan `app/models.php`.
2. Jalankan `EXPLAIN` di salinan database staging.
3. Tambah indeks hanya bila query plan membuktikan scan/tabel besar yang tidak perlu.
4. Ukur waktu query sebelum dan sesudah.
5. Tambah indeks melalui migrasi baru di `app/migrations.php`, id format `YYYYMMDDNNNN-nama` dan fungsi harus idempoten.

Jangan menambah indeks spekulatif ke `products`, `product_stock`, atau `visits`; indeks berlebihan membuat proses insert/update lebih berat.

---

# 6. Rencana implementasi bertahap

## Fase 0 — Kunci baseline dan keamanan (wajib sebelum fitur baru)

**File:** `docs/UPGRADE-BASELINE.md` (baru), `tools/smoke_test.php`, `.github/workflows/lint.yml`, `tools/check_upload_access.php`, `.cpanel/deploy.sh`.

Pekerjaan:
- Catat versi PHP production, ekstensi aktif, `memory_limit`, `max_execution_time`, `upload_max_filesize`, `post_max_size`, dan versi MySQL/MariaDB dari cPanel.
- Ambil backup file, database, dan `data/uploads/`.
- Catat URL dan hasil smoke test saat ini.
- Simpan baseline screenshot storefront desktop/mobile dan admin.
- Buat branch upgrade; jangan commit langsung ke `main`.
- Pastikan deploy cPanel dan rollback berfungsi pada staging.

**Lulus bila:** semua smoke tests yang ada lulus; gambar upload tidak 403; login admin normal; tidak ada PHP fatal di `data/logs`; rollback terbukti; data produksi aman.

## Fase 1 — Bangun tes yang dapat diulang

**Proyek:** PHPUnit, PHPStan, Playwright.  
**File:** `tests/`, `phpunit.xml`, `phpstan.neon`, `tests/e2e/`, `.github/workflows/lint.yml`.

Urutan:
1. PHPUnit: uji `e()`, `slugify()`, `csrf_check()`, tanggal, helper media dan MiniPDF pada unit test.
2. Migration tests: jalankan schema/migration pada SQLite sementara; jalankan migration registry dua kali dan pastikan tidak gagal.
3. PHPStan: mulai dari helper, models, tools, lalu admin; jangan memaksa level maksimal pada kode legacy di hari pertama.
4. ✅ Playwright (v1.25.0): 133 pemeriksaan tersimpan di `tests/e2e/e2e.mjs` + workflow `e2e.yml` — storefront, bahasa ID/EN/ZH, login, role editor, todo/CSRF API, palet perintah, Kanban, kotak masuk, ponsel 390px, tanpa-JS, sapuan rute admin, indeks kategori/merek, statistik hero, daftar isi artikel, 108 tautan internal beranda. Belum tercakup di CI: media upload, CSV import, gudang, dan PDF.
5. Semua test berjalan pada PHP 8.2; Node hanya digunakan di CI untuk Playwright.

**Lulus bila:** test dapat dijalankan dari workflow yang tersimpan di repository; staging test tidak menyentuh data produksi; regresi yang ditemukan menghentikan workflow.

## Fase 2 — Perbaiki UX admin yang memiliki manfaat terukur

**Proyek:** Tabulator, Flatpickr, Tom Select, Floating UI.  
**File:** `admin/layout.php`, `admin/views/list.php`, `admin/views/form-product.php`, `admin/views/penjualan-form.php`, `assets/vendor/`, `assets/js/modules/`, `assets/css/admin.css`.

Urutan:
1. Flatpickr di tanggal jadwal produk/banner/dokumen dengan format penyimpanan ISO yang telah digunakan saat ini.
2. Tom Select hanya pada dropdown yang panjang; native select tetap fallback.
3. Tabulator hanya pada tabel yang benar-benar membutuhkan filter/sort/kolom. Pagination tetap server-side.
4. Floating UI pada bantuan form yang kompleks; jangan membuat setiap label menjadi tooltip.

**Lulus bila:** form simpan/ubah tidak berubah; role editor tetap terbatas; list 20K SKU tidak di-load sekaligus; tampilan tanpa JS tetap dapat digunakan.

## Fase 3 — Tingkatkan storefront tanpa mengganggu SEO/performa

**Proyek:** Swiper, PhotoSwipe, GSAP, Leaflet (kondisional).  
**File:** `views/home.php`, `views/product.php`, `views/area.php`, `views/layout.php`, `assets/js/modules/`, `assets/css/kompresa.css`, `assets/sw.js`.

Urutan:
1. Swiper untuk satu carousel yang jelas manfaatnya, bukan semua section.
2. PhotoSwipe hanya jika galeri existing perlu perbaikan zoom/accessibility.
3. GSAP untuk hero/section yang memang membutuhkan animasi lanjutan; pertahankan 10 animasi dan 10 interaksi yang sudah ada bila berfungsi.
4. Leaflet hanya setelah data koordinat cabang/wilayah diverifikasi dan penyedia tile dipilih.

**Lulus bila:** metadata SEO, structured data, canonical, hreflang, internal links dan konten server-render tetap ada; mobile tidak lag; reduced motion dihormati; tanpa JS konten tidak hilang.

## Fase 4 — Excel, email, dan dokumen profesional

**Proyek:** PhpSpreadsheet, PHPMailer, Dompdf.  
**File:** `app/integrations/`, `admin/index.php` route tipis, `admin/views/import-produk.php`, `tools/weekly_report.php`, `app/docs_pdf.php`, `app/pdf.php`.

Urutan:
1. PhpSpreadsheet: tambah XLSX sebagai pilihan tambahan. CSV 30.000 baris tetap jalur bulk utama kecuali hasil benchmark menunjukkan sebaliknya.
2. PHPMailer: SMTP test route khusus admin super-admin; pindahkan credential ke konfigurasi rahasia di luar repository dan idealnya di luar webroot.
3. Dompdf: pilot hanya pada dokumen yang membutuhkan Unicode/multibahasa atau HTML table lebih kompleks; MiniPDF tetap fallback.
4. PHP packages dibangun dan diuji pada PHP 8.2 yang sama dengan hosting. Paket runtime yang dibutuhkan ikut release.

**Lulus bila:** paket deployment bekerja tanpa menjalankan Composer di cPanel; tidak ada file vendor hilang; XLSX tidak menghabiskan memory berlebihan; SMTP TLS aktif; PDF lama tetap dapat dibuat.

## Fase 5 — Analitik dan pencarian lokal

**Proyek:** ECharts, Fuse.js, DOMPurify.  
**File:** `admin/views/analitik.php`, `admin/views/dashboard.php`, `app/admin_widgets.php`, `assets/js/modules/`, `views/layout.php`.

Urutan:
1. ECharts hanya di route analitik; gunakan data existing dan pertahankan SVG fallback.
2. Fuse.js hanya untuk subset yang kecil dan sudah dimuat, bukan indeks penuh 20K SKU.
3. DOMPurify hanya untuk konten HTML dinamis yang akan masuk melalui `innerHTML`; server-side escaping tetap wajib.

**Lulus bila:** chart konsisten dengan angka di DB; tidak ada request pihak ketiga; no-JS fallback berfungsi; XSS test tidak berjalan.

## Fase 6 — Audit kualitas dan deployment akhir

**Proyek:** Lighthouse, OWASP ZAP, keseluruhan test pipeline.  
**File:** `.github/workflows/`, `tests/performance/`, `tests/security/`, `docs/UPGRADE-RESULTS.md`.

**Lulus bila:** tidak ada High/Critical ZAP yang belum ditangani; Lighthouse memenuhi target baseline yang disepakati; smoke test 23+ tetap lulus; foto upload tetap dapat diakses; rollback telah diuji; laporan hasil tersimpan.

---

# 7. Standar penerimaan global sebelum produksi

Setiap rilis upgrade wajib lulus checklist berikut:

## Fungsional
- [ ] Homepage, katalog, kategori, merek, artikel, halaman, kontak, dan detail produk merespons benar.
- [ ] Bahasa Indonesia, English, dan Mandarin tetap berjalan.
- [ ] Pencarian dan filter produk tetap menggunakan query backend yang sudah ada; tidak bergantung pada indeks browser besar.
- [ ] WhatsApp CTA, keranjang penawaran, compare, favorit, reseller, dan bundling tetap bekerja.
- [ ] Admin login, role admin/editor, CSRF, audit log, todo, media manager, import/export, gudang, dan penjualan tetap bekerja.
- [ ] Invoice/penawaran/faktur PDF lama tetap dapat dibuat.

## Keamanan
- [ ] Tidak ada kredensial, token, SMTP password, atau konfigurasi live dalam commit.
- [ ] Endpoint AJAX/JSON admin memiliki autentikasi dan pemeriksaan role.
- [ ] Semua perubahan data memakai CSRF dan prepared statements.
- [ ] File upload tetap memeriksa MIME dengan `finfo`, batas ukuran, ekstensi aman, dan output path.
- [ ] Direktori temp/cache/vendor tidak dapat diakses sebagai file sensitif dari HTTP.
- [ ] ZAP staging tidak mempunyai temuan High/Critical yang belum ditangani.

## Performa dan aksesibilitas
- [ ] Vendor hanya di-load di halaman yang menggunakannya.
- [ ] Tidak mengirim daftar 20.000 produk ke browser sebagai satu payload.
- [ ] Konten utama tetap tersedia saat JavaScript gagal.
- [ ] `prefers-reduced-motion` dihormati.
- [ ] Navigasi keyboard, focus state, label form, alt text, dan ukuran mobile diuji.
- [ ] Cache service worker diperbarui saat file vendor berubah.

## Deployment
- [ ] Backup database dan file selesai.
- [ ] Staging memakai konfigurasi dan database terpisah.
- [ ] `.cpanel/deploy.sh` jalur rsync dan fallback diuji.
- [ ] `config.php`, SQLite, `data/uploads/`, `data/logs/`, dan `data/backup/` tidak tertimpa.
- [ ] `vendor/` ikut terdeploy bila PHP library runtime digunakan.
- [ ] `tests/` **tidak** ikut terdeploy — suite uji bukan aset situs.
- [ ] `tools/smoke_test.php` lulus setelah deploy.
- [ ] Rollback terbukti dapat mengembalikan release sebelumnya.

---

# 8. Keputusan yang saya rekomendasikan

Jangan memasang 20 proyek sekaligus. Untuk KOMPRESA saat ini, urutan dengan manfaat dan risiko paling masuk akal adalah:

**Tahap pertama:** PHPUnit + PHPStan + Playwright. Amankan kualitas kode dan buat regresi bisa dideteksi otomatis.

**Tahap kedua:** Flatpickr + Tom Select + Tabulator secara terbatas pada modul admin. Pertahankan tabel server-side dan semua form yang sudah ada.

**Tahap ketiga:** Swiper + PhotoSwipe; GSAP hanya untuk beberapa section pilihan. Jangan merombak seluruh storefront.

**Tahap keempat:** PhpSpreadsheet jika XLSX benar-benar diperlukan; PHPMailer jika SMTP email transaksional menjadi kebutuhan; Dompdf hanya jika MiniPDF tidak memenuhi kebutuhan Unicode/layout.

**Tahap kelima:** ECharts untuk analitik lanjutan; Leaflet, Fuse.js, DOMPurify, Floating UI, dan SortableJS hanya bila kebutuhan spesifiknya sudah terbukti.

Jadi, dari 20 proyek ini, **prioritas implementasi awal bukan animasi**. Yang paling penting adalah tes otomatis, keamanan, dan kestabilan deploy. KOMPRESA sudah memiliki banyak fitur; tantangan berikutnya adalah menjaga fitur itu tidak rusak saat dikembangkan.

---

# 9. Referensi teknis utama

## File KOMPRESA yang ditinjau
- [README.md](https://github.com/gunaracorp/komprenusa/blob/main/README.md)
- [VERSION](https://github.com/gunaracorp/komprenusa/blob/main/VERSION)
- [app/bootstrap.php](https://github.com/gunaracorp/komprenusa/blob/main/app/bootstrap.php)
- [app/schema.php](https://github.com/gunaracorp/komprenusa/blob/main/app/schema.php)
- [app/migrations.php](https://github.com/gunaracorp/komprenusa/blob/main/app/migrations.php)
- [app/helpers.php](https://github.com/gunaracorp/komprenusa/blob/main/app/helpers.php)
- [app/models.php](https://github.com/gunaracorp/komprenusa/blob/main/app/models.php)
- [admin/index.php](https://github.com/gunaracorp/komprenusa/blob/main/admin/index.php)
- [admin/layout.php](https://github.com/gunaracorp/komprenusa/blob/main/admin/layout.php)
- [views/layout.php](https://github.com/gunaracorp/komprenusa/blob/main/views/layout.php)
- [assets/js/kompresa.js](https://github.com/gunaracorp/komprenusa/blob/main/assets/js/kompresa.js)
- [assets/js/admin.js](https://github.com/gunaracorp/komprenusa/blob/main/assets/js/admin.js)
- [tools/smoke_test.php](https://github.com/gunaracorp/komprenusa/blob/main/tools/smoke_test.php)
- [tools/minify.php](https://github.com/gunaracorp/komprenusa/blob/main/tools/minify.php)
- [docs/SECURITY.md](https://github.com/gunaracorp/komprenusa/blob/main/docs/SECURITY.md)
- [.cpanel/deploy.sh](https://github.com/gunaracorp/komprenusa/blob/main/.cpanel/deploy.sh)
- [.github/workflows/lint.yml](https://github.com/gunaracorp/komprenusa/blob/main/.github/workflows/lint.yml)

## Dokumen KOMPRESA terkait
- [ROADMAP-99](ROADMAP-99.md) — rencana 99 langkah yang mendahului dokumen ini (87/99 selesai)
- [SECURITY.md](SECURITY.md) · [DEPLOY-CPANEL.md](DEPLOY-CPANEL.md) · [PANDUAN-OPS.md](PANDUAN-OPS.md)
- `tests/e2e/README.md` — cara menjalankan uji browser di komputer pengembang

## Dokumentasi/proyek pendukung
- [GSAP Standard License](https://gsap.com/standard-license)
- [PhpSpreadsheet — persyaratan PHP 8.2 dan format Excel](https://phpspreadsheet.readthedocs.io/en/master/)
- [PHPMailer](https://github.com/PHPMailer/PHPMailer)
- [Dompdf requirements](https://github.com/dompdf/dompdf/wiki/Requirements)
- [PhotoSwipe license](https://photoswipe.com/)
- [Swiper license](https://github.com/nolimits4web/swiper/blob/master/LICENSE)

**Catatan lisensi:** sebelum menambahkan file library ke repository proprietary, catat versi, lisensi, copyright, dan file LICENSE setiap komponen di `THIRD-PARTY-LICENSES.md`. GSAP mempunyai Standard No-Charge License, bukan MIT. PhpSpreadsheet menggunakan MIT; Dompdf menggunakan LGPL-2.1; PHPMailer menggunakan LGPL-2.1. Pastikan distribusi mematuhi syarat lisensi masing-masing. Dokumen ini bukan opini hukum.
