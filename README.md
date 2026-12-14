# Tema OpenSID Sukasetia

Tema custom untuk website [OpenSID](https://opendesa.id) Desa Sukasetia, Kecamatan Cisayong, Kabupaten Tasikmalaya. Dibuat oleh KKN Kelompok 46 Universitas Siliwangi (Periode I TA 2026/2027) berbasis tema bawaan **Natra**, dengan arah desain modern terinspirasi website Desa Mekarwangi.

Lisensi: GPL-3.0-or-later, mengikuti OpenSID.

## Desain

- Palet: biru `#0E7FB8`, cyan `#1BB6D9`, emerald `#07966B`, aksen amber `#F5A623`, latar biru-abu sangat muda, footer navy gelap.
- Font: Plus Jakarta Sans.
- Beranda full-width tanpa sidebar: header kapsul melayang, hero foto Curug Badak Hanoman dengan gradien biru-cyan, ticker info terkini, kartu akses cepat, seksi tentang desa, aparatur, galeri, dan berita.
- Mobile: header ringkas dengan hamburger, kartu akses cepat dua kolom, navigasi bawah ala aplikasi.

## Struktur

```
assets/               CSS, JS, font, dan gambar tema
resources/views/      Template Blade (layout, partial, widget)
config.json           Pengaturan tema yang tampil di panel admin
composer.json         Metadata tema
catatan_rilis.md      Catatan perubahan tema
```

File yang paling sering diubah untuk UI/UX:

- `assets/css/custom.css` — gaya custom utama tema ini.
- `resources/views/partials/` — potongan tampilan (header, footer, artikel, galeri, dll.).
- `resources/views/widgets/` — tampilan widget sidebar halaman dalam.
- `resources/views/layouts/` — kerangka halaman.

## Cara pasang di OpenSID

1. Salin isi repo ini ke folder `desa/themes/sukasetia` pada instalasi OpenSID.
2. Masuk panel admin, buka **Admin Web > Tema**, klik **Pindai** agar tema terdeteksi.
3. Aktifkan tema **Sukasetia**.

## Kerja bareng (kolaborasi)

- Clone repo ini, edit file CSS/Blade/aset, lalu push ke branch `main`.
- Push ke GitHub **tidak** otomatis mengubah website yang jalan. Tema terbaru ditarik dan dipasang ke instance OpenSID oleh Ahmad/Muse setelah push, jadi kabari setelah push besar.
- Konten dan data (artikel, menu, widget, logo, data penduduk, pengaturan) **tidak** ada di repo ini — semuanya diatur lewat panel admin OpenSID dan tersimpan di database.
- Jangan commit file konfigurasi server, password, token, atau data penduduk ke repo ini.
