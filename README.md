# Tema OpenSID Sukasetia — Modern Formal Navy-Teal

Repo ini berisi tema publik OpenSID untuk website Desa Sukasetia, Kecamatan
Cisayong, Kabupaten Tasikmalaya. Basisnya tema Natra bawaan OpenSID, yang
sedang diubah bertahap menjadi gaya **modern formal navy-teal** oleh tim
KKN Kelompok 46 Universitas Siliwangi (PIC Website: Bunga Rylla
Octaramadhany, bersama Devlin-A).

Inti gaya barunya ada di `assets/css/modern.css` yang dimuat paling akhir
sehingga menimpa gaya bawaan, ditambah penyesuaian kerangka halaman
(header, menu, footer, artikel) di `resources/views/`.

## Status saat ini (15 Desember 2026)

- Beranda, artikel, header, menu, dan footer sudah bergaya navy-teal.
- Isi banyak halaman modul (pemerintahan, galeri, pengaduan, statistik,
  lapak, dan lainnya) masih memakai panel dan kartu gaya Natra bawaan.
  Daftar file yang perlu diubah, urut prioritas, ada di dokumen
  "Daftar File Tema Sukasetia Untuk Diubah" yang dibagikan ke tim.
- `assets/css/glass.css` adalah sisa tema glassmorphism sebelumnya dan
  sudah tidak dimuat di mana pun — silakan dihapus.
- Website utama sementara tetap memakai tema Natra bawaan. Tema dari repo
  ini aktif di website preview untuk dinilai dulu sebelum dipasang ke
  website utama.

## Preview otomatis

Setiap push ke branch mana pun dan setiap update pull request otomatis
terpasang ke website preview OpenSID Sukasetia:

https://8081-agq6cib6jim3gwdbxsa6o7u6gm.instabox.tech

Catatan: preview hanya menjawab selama server InstaBox menyala. Kalau
server sedang suspend saat push, pengiriman webhook bisa gagal — buka
Settings > Webhooks > Recent Deliveries di repo ini lalu klik
**Redeliver**, atau minta Ahmad/Muse memasangnya manual.

Push ke repo ini **tidak pernah** mengubah website utama secara otomatis.
Tema naik ke website utama hanya setelah hasil preview dinilai dan Ahmad
setuju, dipasang sebagai tema terpisah tanpa menimpa Natra bawaan.

## Cara kerja bareng

1. Buat branch per kelompok pekerjaan, misalnya `tema-modul-pemerintahan`.
2. Ubah file tema: CSS di `assets/css/`, tampilan halaman di
   `resources/views/partials/`, widget di `resources/views/widgets/`,
   aset di `assets/`.
3. Push branch, lalu cek hasilnya di website preview dari HP dan desktop.
   Periksa halaman satu-satu: beranda, artikel, pemerintahan, galeri,
   pengaduan, statistik, lapak, profil, pencarian, halaman tidak ditemukan.
4. Buat pull request ke `main` setelah preview terlihat benar.
5. Jangan mengubah file di luar folder tema. Tampilan **layanan mandiri**
   dan **panel admin** adalah inti OpenSID, tidak ada di repo ini, dan
   tidak bisa diubah lewat tema publik.
6. Konten dan data (artikel, menu, galeri, perangkat, penduduk) tidak ada
   di repo ini — itu diatur dari panel admin OpenSID dan tersimpan di
   database.

## Cara pasang manual di OpenSID

1. Salin isi repo ini ke folder tema terpisah di instalasi OpenSID,
   misalnya `desa/themes/sukasetia-glass`. Jangan menimpa folder tema
   Natra bawaan.
2. Masuk panel admin, buka **Admin Web > Tema**, klik **Pindai** agar tema
   terdeteksi.
3. Aktifkan temanya dari daftar tema, lalu bersihkan cache bila perlu.

## Lisensi

Tema Natra adalah bagian dari OpenSID (OpenDesa), berlisensi GPL v3.

## Tema Minimalis Gelap (minimal.css)

`assets/css/minimal.css` dimuat setelah `modern.css`: hero tanpa kotak (judul besar kiri, penjelasan dan tombol kanan), menu berupa teks, artikel berupa daftar bergaris tipis, statistik dan artikel tanpa foto memakai ikon Font Awesome, border dikurangi. Untuk kembali ke gaya sebelumnya, hapus baris `minimal.css` di `commons/meta.blade.php`.

## Layout v2 (layout-v2.css)

`assets/css/layout-v2.css` dimuat paling akhir (setelah `redesign-font.css`) dan menyatukan layout seluruh halaman: header satu baris, kolom artikel + sidebar 320px (satu kolom di HP), kartu widget seragam, kartu agenda satu kolom di sidebar dan dua kolom di beranda, tabel, tombol, form, pagination, bagikan, dan footer tiga kolom. Semua warna memakai token `--color-*` sehingga mode gelap ikut. Untuk kembali ke layout lama, hapus baris `layout-v2.css` di `resources/views/commons/meta.blade.php`.
