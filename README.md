# Tema OpenSID Sukasetia — Titik Awal Default (Natra)

Repo ini berisi **tema Natra default OpenSID** apa adanya, sebagai titik awal
bersama untuk mengerjakan UI/UX website Desa Sukasetia, Kecamatan Cisayong,
Kabupaten Tasikmalaya. Belum ada modifikasi tampilan di sini — silakan mulai
dari nol.

Versi tema custom sebelumnya (gaya biru-cyan) masih tersimpan di riwayat
commit repo ini dan bisa dikembalikan kapan saja.

## Cara pasang di OpenSID

1. Salin isi repo ini ke folder `desa/themes/sukasetia` di instalasi OpenSID.
2. Masuk panel admin, buka **Admin Web > Tema**, klik **Pindai** agar tema
   terdeteksi.
3. Aktifkan temanya dari daftar tema.

## Cara kerja bareng

- Ubah file tema (CSS di `assets/css/`, tampilan di `resources/views/`,
  aset di `assets/`), lalu push ke branch `main`.
- Push ke GitHub **tidak otomatis** mengubah website yang jalan. Tema hasil
  push dipasang ke instance OpenSID secara terpisah (minta Muse/Ahmad
  menarik dan memasangnya, sekalian dicek tidak ada yang rusak).
- Konten dan data (artikel, menu, galeri, perangkat, penduduk) **tidak ada
  di repo ini** — itu diatur dari panel admin OpenSID dan tersimpan di
  database.

## Lisensi

Tema Natra adalah bagian dari OpenSID (OpenDesa), berlisensi GPL v3.
