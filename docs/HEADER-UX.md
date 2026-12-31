# KOMPRESA Signature Header — UX & Implementation Notes

## Tujuan

Membuat header storefront yang cepat dipahami, tidak padat, dan konsisten untuk katalog kompresor AC/sparepart. Navigasi dibagi menurut kebutuhan pembeli: masuk katalog, mempersempit kategori/merek/paket, membaca konten, menemukan informasi perusahaan, atau menghubungi sales.

## Struktur desktop

1. Utility rail berwarna navy: tagline brand dan akses langsung ke Area Kirim.
2. Bar utama: logo resmi, Beranda, mega-menu Katalog, Artikel, menu Informasi dari halaman CMS yang ditandai tampil di navigasi, dan Kontak.
3. Aksi kanan: pencarian katalog, keranjang penawaran, favorit, bahasa ID/EN/ZH, dan CTA WhatsApp.

Mega-menu Katalog menyediakan:
- Semua Produk — `/produk`
- Kategori — `/kategori`
- Merek — `/merek`
- Paket Bundling — `/bundling`
- Area Kirim — `/area-layanan`

## Tablet dan mobile

Di bawah 1280px navigasi desktop berubah menjadi tombol menu agar label tidak dipadatkan atau terpotong. Drawer menyediakan pencarian, navigasi utama, shortcut katalog, halaman CMS dinamis, keranjang, favorit, bahasa, dan WhatsApp.

## Interaksi dan aksesibilitas

- Desktop memakai native `details/summary` sehingga menu bisa dibuka dengan keyboard.
- Hanya satu dropdown desktop terbuka pada satu waktu.
- Klik di luar dan Escape menutup dropdown; Escape mengembalikan fokus ke pemicu.
- Drawer mobile memakai `aria-modal` dan `aria-hidden`, fokus awal ke pencarian, focus trap dengan Tab/Shift+Tab, Escape, scrim, dan scroll lock.
- Semua link dan kontrol mempunyai focus-visible.
- Animasi dibatasi ketika `prefers-reduced-motion: reduce` aktif.
- Navigasi dasar tidak bergantung pada JavaScript; JavaScript hanya mengatur dropdown dan drawer.

## Kompatibilitas fitur

ID hook berikut sengaja dipertahankan karena dipakai oleh JavaScript storefront:
- Search autocomplete: `#dq`, `#suggest`
- Cart count: `#cartBadge`
- Favorites count: `.fav-badge`
- Mobile drawer: `#burger`, `#mobileNav`, `#navScrim`
- Sticky header: `#siteHeader`

Semua link mempertahankan helper URL, terjemahan, dan daftar halaman dinamis dari CMS.

## Breakpoints

- Desktop: mulai 1280px.
- Tablet: 981–1279px, nav diganti drawer tetapi pencarian dan quick actions tetap tersedia.
- Mobile: sampai 980px, pencarian/header action berpindah ke drawer.
- Small mobile: sampai 420px, ukuran logo dan target kontrol disesuaikan.

## QA yang harus dijalankan sebelum rilis

- PHP lint seluruh repo.
- `node --check` source dan dist JavaScript.
- CI regression checks.
- Browser E2E pada lebar 1440, 1366, 1280, 1180, 1024, 820, 768, 390, dan 360px.
- Uji dropdown keyboard, klik luar, Escape, drawer focus trap, link close, scroll lock, language switch, autocomplete, cart/favorites, WhatsApp.
- Pastikan screenshot desktop, tablet, mobile, drawer terbuka, dan state scrolled.
- Uji staging dulu sebelum deploy produksi.
