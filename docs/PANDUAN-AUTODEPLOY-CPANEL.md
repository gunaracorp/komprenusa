# PANDUAN AUTODEPLOY — GitHub → cPanel (KOMPRESA CMS)

> Status repo: **pull deployment** (di-clone dari GitHub di cPanel).
> Setelah `.cpanel.yml` ada di repo, mesin deploy cPanel siap bekerja —
> tinggal memilih cara pemicunya (3 tier di bawah, saling melengkapi).

---

## Tier 0 — Aktivasi pertama (WAJIB, sekali saja, ± 1 menit)

Deploy butuh file `.cpanel.yml` sudah ada di repo **di dalam cPanel**.
File ini baru ditambahkan ke GitHub, jadi:

1. cPanel → **Git Version Control** → repo kamu → **Manage**.
2. Tab **Pull or Deploy** → klik **Update from Remote** (menarik commit terbaru dari GitHub).
3. Klik **Deploy HEAD Commit** → pesan sukses = CMS ter-copy ke `public_html`.

**Verifikasi:** File Manager → `public_html/.last-deploy.txt` berisi catatan
`KOMPRESA deploy ... | commit xxxx`. Setelah ini, Tier 1/2 bisa jalan.

> Catatan aman: deploy **tidak pernah** menyentuh `config.php`, database
> SQLite, `data/uploads/`, dan `data/logs/` — instalasi produksi kamu tetap utuh.

## Tier 1 — Deploy manual (tombol hijau)

Setiap kali ingin deploy langsung tanpa menunggu: **Update from Remote** → **Deploy HEAD Commit**. Selesai.

## Tier 2 — Autodeploy berkala (cron, ± 2 menit setup)

cPanel → **Cron Jobs** → Add New Cron Job → pilih *Once Per 15 Minutes* →
Command (ganti sesuai **Repository Path** yang tertera di Git Version Control):

```
/bin/bash /home/USER/repositories/komprenusa/.cpanel/autopull.sh
```

Cara kerja: tiap 15 menit cek GitHub → ada commit baru → tarik + deploy otomatis;
sudah sinkron → skip. Email notifikasi cron bisa diaktifkan di halaman yang sama.

## Tier 3 — Autodeploy INSTAN (GitHub Actions, ± 3 menit setup)

Setiap push ke `main` langsung memicu deploy tanpa menunggu cron.
File workflow sudah ada: `.github/workflows/cpanel-deploy.yml`.
Isi 4 secret di GitHub repo → **Settings → Secrets and variables → Actions → New repository secret**:

| Secret | Isi | Contoh |
|---|---|---|
| `CPANEL_HOST` | Domain hosting (port cPanel 2083 aktif) | `kompresornusa.web.id` |
| `CPANEL_USER` | Username login cPanel | `gunara` |
| `CPANEL_TOKEN` | cPanel → **Security → Manage API Tokens** → Create (simpan token!) | `PSH1XK...` |
| `CPANEL_REPO_ROOT` | Repository Path lengkap dari Git Version Control | `/home/USER/repositories/komprenusa` |

Jika port cPanel bukan 2083, sesuaikan angka port di workflow file.
Secret belum diisi? Workflow **skip dengan aman** — tidak error, cron Tier 2 tetap jalan.
Uji manual: tab **Actions** → pilih *cPanel Autodeploy* → **Run workflow**.

---

## Lampiran — apa saja yang di-deploy & dilindungi

- **Di-deploy**: `index.php`, `install.php`, `.htaccess`, `app/`, `admin/`, `assets/`, `data/` (termasuk `data/seed/` untuk installer), `lang/`.
- **Dilindungi (tidak pernah ditimpa/hapus)**: `config.php`, `data/kompresa.sqlite*`, `data/uploads/`, `data/logs/`, `data/backup/`, `.git/`.
- **Tidak di-deploy** (tidak relevan di produksi): `docs/`, `.github/`, `.cpanel/`, `README.md`.
- **Tanda deploy sukses**: file tersembunyi `public_html/.last-deploy.txt`.

## Lampiran — troubleshooting

| Gejala | Penyebab umum | Solusi |
|---|---|---|
| Tombol Deploy tidak muncul | `.cpanel.yml` belum ada di clone cPanel | Jalankan Tier 0 langkah 2 dulu |
| Deploy gagal `rsync` tidak ada | Hosting tanpa rsync | Otomatis pindah ke mode `cp-fallback` (lihat log deploy di cPanel) |
| Halaman error 500 setelah deploy | `config.php` belum ada (CMS belum di-install) | Buka `install.php` dulu, atau pakai mode SQLite |
| Cron tidak jalan | Path salah / Repository Path berubah | Salin ulang Repository Path dari Git Version Control |
| Actions gagal `cPanel menolak trigger` | Token expired / Repo Root salah / port bukan 2083 | Buat token baru, cek Repository Path & port |
