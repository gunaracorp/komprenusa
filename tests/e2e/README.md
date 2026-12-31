# Uji End-to-End KOMPRESA (Playwright)

Uji browser nyata (Chromium headless) terhadap CMS yang berjalan di `php -S` + SQLite. Terhitung **133 pemeriksaan** (132 perilaku + 1: log error PHP kosong):

- Storefront: beranda, katalog, indeks kategori/merek (ID/EN/ZH), daftar isi artikel, statistik hero, **108 tautan internal beranda tidak boleh 404**, dan halaman admin tanpa JS.
- Konsol admin: dasbor & Kesehatan Sistem, tema terang/gelap/aksen, mode rail, palet perintah Ctrl/⌘+K, panel kanan, alat kartu + localStorage, tugas lewat API (CSRF 419, teks kosong 422), Kotak Masuk, Kanban seret-letakkan, peran editor, ponsel 390 px, dan sapuan 37 rute admin.
- Di akhir: `data/logs/app.log` wajib kosong.

**Ini alat pengembang/CI.** Node.js dan Playwright tidak dijalankan di hosting produksi — situs tetap PHP + HTML/CSS/JS. Rencana induknya: [`docs/UPGRADE-MASTER-PLAN.md`](../../docs/UPGRADE-MASTER-PLAN.md) (Fase 1).

## Menjalankan di komputer pengembang

Prasyarat: PHP 8.2 CLI (`pdo_sqlite`, `gd`, `mbstring`, `fileinfo`), Node.js 20+.

```bash
# 1) dependensi uji (sekali) + Chromium untuk Playwright
cd tests/e2e && npm install && npx playwright install chromium && cd ../..

# 2) basis data uji: config.php SQLite + skema + seed + akun uji
#    (menolak berjalan bila config.php sudah memakai MySQL produksi)
php tests/e2e/bootstrap.php --fresh

# 3) hidupkan server pengembangan
php -d memory_limit=512M -d upload_max_filesize=64M -d post_max_size=64M -S 127.0.0.1:8080 router.php

# 4) di terminal lain — smoke test lalu e2e (dari root repo)
php tools/smoke_test.php --base=http://127.0.0.1:8080
node tests/e2e/e2e.mjs
```

`node tests/e2e/e2e.mjs` keluar dengan kode 0 hanya jika 133/133 lolos dan `data/logs/app.log` kosong.

- Basis/alamat lain: `node tests/e2e/e2e.mjs http://127.0.0.1:9000` atau env `E2E_BASE`.
- Binari PHP khusus (mis. beralih `php.ini`): env `PHP=/path/ke/php`.
- Lewati seed data uji: env `E2E_SKIP_SEED=1`.

Akun uji (hanya di basis data SQLite uji): `admin@dev.local` dan `editor@dev.local`, kata sandi `Kompresa-Dev-2026!`.

## GitHub Actions

`.github/workflows/e2e.yml` menjalankan langkah yang sama di atas pada setiap push: PHP 8.2 + SQLite, smoke test, e2e, lalu memastikan `data/logs/app.log` kosong. `tests/` tidak ikut ke hosting (dikecualikan `.cpanel/deploy.sh`), dan skrip PHP di folder ini menolak dijalankan lewat web.
