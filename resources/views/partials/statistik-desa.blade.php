@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp

{{-- Statistik & Transparansi Desa, beralih otomatis begitu datanya ada.

     Deteksi konservatif, dua syarat harus terpenuhi bersamaan agar
     pilihan statistik menjadi tautan:
     1. Data penduduk per orang sudah masuk: jumlah penduduk hidup
        (status_dasar = 1) melewati ambang aman di atas data contoh
        bawaan OpenSID (2 orang), jadi data contoh tidak memicu.
     2. Halaman statistik kategorinya benar-benar bisa dibuka: ada menu
        dinamis aktif bertautan statistik/<kunci> (atau data-wilayah),
        persis syarat hak_akses_menu() di inti OpenSID. Helper
        menu_statistik_aktif() memang disediakan OpenSID untuk ini.
     Bila salah satu belum terpenuhi, pilihan tampil sebagai kartu
     berlabel belum tersedia, BUKAN tautan, supaya warga tidak pernah
     mentok di halaman "Menu Belum Aktif". Ragu (query gagal, helper
     tidak ada) = tampilkan kartu belum tersedia.

     Sisa langkah admin yang tidak bisa dilakukan tema: mengaktifkan
     menu dinamis statistik di panel admin (Admin Web > Menu) setelah
     data penduduk dimasukkan. Begitu menu itu aktif dan datanya ada,
     blok ini beralih sendiri tanpa mengubah tema lagi. --}}
@php
    $statistikSiap = false;
    $menuStatistikAktif = [];
    $jmlPenduduk = 0;
    $jmlLaki = 0;
    $jmlPerempuan = 0;
    $jmlKeluarga = 0;
    try {
        if (function_exists('menu_statistik_aktif')) {
            $menuStatistikAktif = menu_statistik_aktif()->all();
        }
        $pendudukHidup = \App\Models\PendudukSaja::where('status_dasar', 1);
        $jmlPenduduk = (clone $pendudukHidup)->count();
        $jmlLaki = (clone $pendudukHidup)->where('sex', 1)->count();
        $jmlPerempuan = (clone $pendudukHidup)->where('sex', 2)->count();
        $jmlKeluarga = \App\Models\Keluarga::count();
        // Ambang aman di atas data contoh bawaan (2 penduduk, 1 KK).
        $statistikSiap = $jmlPenduduk > 10;
    } catch (\Throwable $e) {
        $statistikSiap = false;
        $menuStatistikAktif = [];
    }
    $fmtAngka = static fn ($n) => number_format((int) $n, 0, ',', '.');
    // Kunci menu mengikuti StatistikEnum OpenSID; Wilayah halaman sendiri.
    $pilihanStatistik = [
        ['nama' => 'Wilayah', 'ikon' => 'fa-map-marker', 'menu' => 'data-wilayah', 'url' => 'data-wilayah',
            'isi' => '6 dusun: Sukasetia, Setiamulya, Singabarong, Sukananjung, Tekahurip, Windusari &middot; 6 RW / 24 RT'],
        ['nama' => 'Pendidikan', 'ikon' => 'fa-graduation-cap', 'menu' => 'statistik/0', 'url' => 'data-statistik/pendidikan-dalam-kk', 'isi' => null],
        ['nama' => 'Pekerjaan', 'ikon' => 'fa-briefcase', 'menu' => 'statistik/1', 'url' => 'data-statistik/pekerjaan', 'isi' => null],
        ['nama' => 'Agama', 'ikon' => 'fa-book', 'menu' => 'statistik/3', 'url' => 'data-statistik/agama', 'isi' => null],
        ['nama' => 'Jenis Kelamin', 'ikon' => 'fa-users', 'menu' => 'statistik/4', 'url' => 'data-statistik/jenis-kelamin',
            'isi' => $statistikSiap
                ? 'Laki-laki ' . $fmtAngka($jmlLaki) . ' &middot; Perempuan ' . $fmtAngka($jmlPerempuan)
                : 'Laki-laki 2.871 &middot; Perempuan 2.619 <span class="sumber-pilihan-statistik">(rekap November 2026)</span>'],
        ['nama' => 'Rentang Umur', 'ikon' => 'fa-bar-chart', 'menu' => 'statistik/13', 'url' => 'data-statistik/rentang-umur', 'isi' => null],
    ];
    foreach ($pilihanStatistik as &$pilihan) {
        $pilihan['aktif'] = $statistikSiap && isset($menuStatistikAktif[$pilihan['menu']]);
    }
    unset($pilihan);
    $semuaStatistikAktif = $statistikSiap && ! in_array(false, array_column($pilihanStatistik, 'aktif'), true);
@endphp
<section class="statistik-desa" id="statistik-desa" aria-label="Statistik dan transparansi desa">
    <h2>Statistik &amp; Transparansi Desa</h2>
    @if ($statistikSiap)
        <p class="statistik-desa-sub">Ringkasan data Desa Sukasetia berdasarkan data penduduk yang masuk ke sistem.</p>
    @else
        <p class="statistik-desa-sub">Ringkasan data Desa Sukasetia berdasarkan rekap Pemerintah Desa, November 2026.</p>
    @endif

    <div class="grid-angka-desa">
        <div class="kartu-angka-desa">
            <span class="angka-desa">{{ $statistikSiap ? $fmtAngka($jmlPenduduk) : '5.490' }}</span>
            <span class="label-angka-desa">Jiwa penduduk</span>
            <span class="rinci-angka-desa">Laki-laki {{ $statistikSiap ? $fmtAngka($jmlLaki) : '2.871' }} &middot; Perempuan {{ $statistikSiap ? $fmtAngka($jmlPerempuan) : '2.619' }}</span>
        </div>
        <div class="kartu-angka-desa">
            <span class="angka-desa">{{ $statistikSiap && $jmlKeluarga > 1 ? $fmtAngka($jmlKeluarga) : '2.015' }}</span>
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

    <h3 class="judul-pilihan-statistik">Statistik Desa</h3>
    <div class="grid-pilihan-statistik">
        @foreach ($pilihanStatistik as $pilihan)
            @if ($pilihan['aktif'])
                <a class="kartu-pilihan-statistik kartu-pilihan-aktif" href="{{ site_url($pilihan['url']) }}">
                    <span class="nama-pilihan-statistik"><i class="fa {{ $pilihan['ikon'] }}" aria-hidden="true"></i> {{ $pilihan['nama'] }}</span>
                    @if ($pilihan['isi'])
                        <span class="isi-pilihan-statistik">{!! $pilihan['isi'] !!}</span>
                    @endif
                    <span class="tautan-pilihan-statistik">Lihat statistik <i class="fa fa-arrow-right" aria-hidden="true"></i></span>
                </a>
            @else
                <div class="kartu-pilihan-statistik">
                    <span class="nama-pilihan-statistik"><i class="fa {{ $pilihan['ikon'] }}" aria-hidden="true"></i> {{ $pilihan['nama'] }}</span>
                    @if ($pilihan['isi'])
                        <span class="isi-pilihan-statistik">{!! $pilihan['isi'] !!}</span>
                    @else
                        <span class="lencana-belum-tersedia">Belum tersedia</span>
                    @endif
                </div>
            @endif
        @endforeach
    </div>

    <div class="grid-belum-tersedia">
        @unless ($semuaStatistikAktif)
            <div class="kartu-belum-tersedia">
                <h3><i class="fa fa-bar-chart" aria-hidden="true"></i> Statistik Penduduk</h3>
                @if ($statistikSiap)
                    <p>Data penduduk sudah masuk ke sistem. Halaman statistik rinciannya <strong>sedang disiapkan</strong> dan akan terbuka begitu menu statistiknya diaktifkan Pemerintah Desa.</p>
                @else
                    <p>Rincian penduduk menurut umur, pendidikan, dan pekerjaan <strong>belum tersedia</strong> di website ini. Data penduduk per orang belum masuk ke sistem, jadi grafik rinciannya belum bisa ditampilkan.</p>
                @endif
            </div>
        @endunless
        <div class="kartu-belum-tersedia">
            <h3><i class="fa fa-money" aria-hidden="true"></i> APBDes &amp; Transparansi Anggaran</h3>
            <p>Anggaran dan realisasi APBDes <strong>belum tersedia</strong> di website ini. Dokumen anggarannya belum dimasukkan, jadi belum ada angka yang bisa ditampilkan.</p>
        </div>
    </div>

    @if ($statistikSiap)
        <p class="catatan-statistik-desa">Angka ringkasan di atas dihitung dari data penduduk yang masuk ke sistem. Bagian APBDes akan dilengkapi Pemerintah Desa setelah dokumen anggaran resmi masuk ke website.</p>
    @else
        <p class="catatan-statistik-desa">Bagian ini akan dilengkapi Pemerintah Desa setelah data penduduk dan dokumen anggaran resmi masuk ke website. Angka ringkasan di atas adalah rekap November 2026, bukan data per orang.</p>
    @endif
</section>
