@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp

{{-- Statistik & Transparansi Desa.
     Data penduduk per orang dan dokumen APBDes belum masuk ke OpenSID,
     jadi yang ditampilkan hanya rekap agregat resmi Pemerintah Desa
     November 2026 apa adanya, plus keterangan bahwa rinciannya belum
     tersedia. Jangan mengarang angka di sini; bila data per penduduk
     dan APBDes sudah masuk, ganti blok ini dengan modul statistik dan
     transparansi bawaan OpenSID. --}}
<section class="statistik-desa" id="statistik-desa" aria-label="Statistik dan transparansi desa">
    <h2>Statistik &amp; Transparansi Desa</h2>
    <p class="statistik-desa-sub">Ringkasan data Desa Sukasetia berdasarkan rekap Pemerintah Desa, November 2026.</p>

    <div class="grid-angka-desa">
        <div class="kartu-angka-desa">
            <span class="angka-desa">5.490</span>
            <span class="label-angka-desa">Jiwa penduduk</span>
            <span class="rinci-angka-desa">Laki-laki 2.871 &middot; Perempuan 2.619</span>
        </div>
        <div class="kartu-angka-desa">
            <span class="angka-desa">2.015</span>
            <span class="label-angka-desa">Kepala keluarga</span>
            <span class="rinci-angka-desa">Terdaftar di rekap desa</span>
        </div>
        <div class="kartu-angka-desa">
            <span class="angka-desa">6</span>
            <span class="label-angka-desa">Dusun</span>
            <span class="rinci-angka-desa">Sukasetia, Setiamulya, Singabarong, Sukananjung, Tekahurip, Windusari</span>
        </div>
        <div class="kartu-angka-desa">
            <span class="angka-desa">6 RW / 24 RT</span>
            <span class="label-angka-desa">Wilayah administratif</span>
            <span class="rinci-angka-desa">Satu RW di setiap dusun</span>
        </div>
    </div>

    <div class="grid-belum-tersedia">
        <div class="kartu-belum-tersedia">
            <h3><i class="fa fa-bar-chart" aria-hidden="true"></i> Statistik Penduduk</h3>
            <p>Rincian penduduk menurut umur, pendidikan, dan pekerjaan <strong>belum tersedia</strong> di website ini. Data penduduk per orang belum masuk ke sistem, jadi grafik rinciannya belum bisa ditampilkan.</p>
        </div>
        <div class="kartu-belum-tersedia">
            <h3><i class="fa fa-money" aria-hidden="true"></i> APBDes &amp; Transparansi Anggaran</h3>
            <p>Anggaran dan realisasi APBDes <strong>belum tersedia</strong> di website ini. Dokumen anggarannya belum dimasukkan, jadi belum ada angka yang bisa ditampilkan.</p>
        </div>
    </div>

    <p class="catatan-statistik-desa">Bagian ini akan dilengkapi Pemerintah Desa setelah data penduduk dan dokumen anggaran resmi masuk ke website. Angka ringkasan di atas adalah rekap November 2026, bukan data per orang.</p>
</section>
