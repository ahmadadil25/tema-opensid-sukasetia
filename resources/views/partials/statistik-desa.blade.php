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

     Semua angka dinamis dari database, tidak ada yang diubah manual
     di tema: dusun/RW/RT dan nama dusun dari tabel wilayah
     (tweb_wil_clusterdesa, baris penanda '-' dikecualikan); angka
     penduduk/KK dari data per orang begitu melewati ambang, dan
     sebelum itu dari rekap resmi yang disimpan sebagai kunci
     profil_desa (rekap_penduduk_total, rekap_penduduk_laki,
     rekap_penduduk_perempuan, rekap_kepala_keluarga, rekap_bulan)
     berlabel sumbernya. Nilai cadangan di bawah hanya dipakai bila
     kunci rekap itu belum ada di database.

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
    $namaDusun = [];
    $jmlRw = 0;
    $jmlRt = 0;
    // Rekap resmi sebelum data per orang masuk; dibaca dari profil_desa
    // bila kuncinya ada, nilai ini hanya cadangan awal berlabel sumber.
    $rekap = ['total' => 5490, 'laki' => 2871, 'perempuan' => 2619, 'kk' => 2015, 'bulan' => 'November 2026'];
    $satuRwPerDusun = false;
    $apbdesAda = false;
    // Tiap sumber dicek terpisah: satu query gagal tidak mematikan
    // bagian lain, dan keadaan ragu selalu jatuh ke kartu belum
    // tersedia, bukan tautan mentok.
    try {
        if (function_exists('menu_statistik_aktif')) {
            $menuStatistikAktif = menu_statistik_aktif()->all();
        }
    } catch (\Throwable $e) {
        $menuStatistikAktif = [];
    }
    try {
        $pendudukHidup = \App\Models\PendudukSaja::where('status_dasar', 1);
        $jmlPenduduk = (clone $pendudukHidup)->count();
        $jmlLaki = (clone $pendudukHidup)->where('sex', 1)->count();
        $jmlPerempuan = (clone $pendudukHidup)->where('sex', 2)->count();
        $jmlKeluarga = \App\Models\Keluarga::count();
        // Ambang aman di atas data contoh bawaan (2 penduduk, 1 KK).
        $statistikSiap = $jmlPenduduk > 10;
    } catch (\Throwable $e) {
        $statistikSiap = false;
    }
    try {
        // Wilayah dinamis dari database; baris penanda '-' bukan RW/RT.
        $namaDusun = \App\Models\Wilayah::where('rw', '0')->where('rt', '0')
            ->orderBy('urut')->pluck('dusun')
            ->map(static fn ($d) => trim((string) $d))
            ->filter(static fn ($d) => $d !== '' && $d !== '-' && $d !== '0')
            ->unique()->values()->all();
        $rwPerDusun = \App\Models\Wilayah::where('rt', '0')->whereNotIn('rw', ['0', '-'])
            ->pluck('dusun')->countBy()->all();
        $jmlRw = array_sum($rwPerDusun);
        $jmlRt = \App\Models\Wilayah::whereNotIn('rt', ['0', '-'])->whereNotIn('rw', ['0', '-'])->count();
        // Keterangan hanya bila benar-benar tiap dusun punya tepat 1 RW,
        // bukan sekadar total RW kebetulan sama dengan jumlah dusun.
        $satuRwPerDusun = $namaDusun !== [] && count($rwPerDusun) === count($namaDusun)
            && ! in_array(false, array_map(static fn ($d) => ($rwPerDusun[$d] ?? 0) === 1, $namaDusun), true);
    } catch (\Throwable $e) {
        $namaDusun = [];
        $jmlRw = 0;
        $jmlRt = 0;
        $satuRwPerDusun = false;
    }
    try {
        // Rekap resmi dari profil_desa bila kuncinya sudah diisi.
        // Angka boleh tersimpan berformat ribuan ("12.345"); nilai
        // rusak/kosong diabaikan, nilai cadangan berlabel tetap dipakai.
        $kunciRekap = [
            'rekap_penduduk_total' => 'total', 'rekap_penduduk_laki' => 'laki',
            'rekap_penduduk_perempuan' => 'perempuan', 'rekap_kepala_keluarga' => 'kk',
            'rekap_bulan' => 'bulan',
        ];
        foreach (\App\Models\ProfilDesa::whereIn('key', array_keys($kunciRekap))->get() as $barisRekap) {
            $kunci = $kunciRekap[$barisRekap->key];
            if ($kunci === 'bulan') {
                $bulan = trim(strip_tags((string) $barisRekap->value));
                if ($bulan !== '') {
                    $rekap['bulan'] = mb_substr($bulan, 0, 40);
                }
            } else {
                $angka = (int) preg_replace('/\D+/', '', (string) $barisRekap->value);
                if ($angka > 0) {
                    $rekap[$kunci] = $angka;
                }
            }
        }
    } catch (\Throwable $e) {
        // Rekap cadangan berlabel sumber tetap tampil.
    }
    try {
        // APBDes dinamis: ada baris keuangan beranggaran/realisasi.
        $apbdesAda = \App\Models\Keuangan::where(static function ($q) {
            $q->where('anggaran', '>', 0)->orWhere('realisasi', '>', 0);
        })->exists();
    } catch (\Throwable $e) {
        $apbdesAda = false;
    }
    $apbdesTampil = $apbdesAda;
    $urlApbdes = null;
    try {
        $artikelApbdes = \App\Models\Artikel::where('slug', 'apbdes-dan-transparansi-anggaran')
            ->where('enabled', 1)->first();
        if ($artikelApbdes) {
            $urlApbdes = site_url('artikel/' . date('Y/m/d', strtotime($artikelApbdes->tgl_upload)) . '/' . $artikelApbdes->slug);
        }
    } catch (\Throwable $e) {
        $urlApbdes = null;
    }
    $fmtAngka = static fn ($n) => number_format((int) $n, 0, ',', '.');
    // Kunci menu mengikuti StatistikEnum OpenSID; Wilayah halaman sendiri.
    $pilihanStatistik = [
        ['nama' => 'Wilayah', 'ikon' => 'fa-map-marker', 'menu' => 'data-wilayah', 'url' => 'data-wilayah',
            'isi' => $namaDusun
                ? count($namaDusun) . ' dusun: ' . e(implode(', ', $namaDusun)) . ' &middot; ' . $jmlRw . ' RW / ' . $jmlRt . ' RT'
                : null],
        ['nama' => 'Pendidikan', 'ikon' => 'fa-graduation-cap', 'menu' => 'statistik/0', 'url' => 'data-statistik/pendidikan-dalam-kk', 'isi' => null],
        ['nama' => 'Pekerjaan', 'ikon' => 'fa-briefcase', 'menu' => 'statistik/1', 'url' => 'data-statistik/pekerjaan', 'isi' => null],
        ['nama' => 'Agama', 'ikon' => 'fa-book', 'menu' => 'statistik/3', 'url' => 'data-statistik/agama', 'isi' => null],
        ['nama' => 'Jenis Kelamin', 'ikon' => 'fa-users', 'menu' => 'statistik/4', 'url' => 'data-statistik/jenis-kelamin',
            'isi' => $statistikSiap
                ? 'Laki-laki ' . $fmtAngka($jmlLaki) . ' &middot; Perempuan ' . $fmtAngka($jmlPerempuan)
                : 'Laki-laki ' . $fmtAngka($rekap['laki']) . ' &middot; Perempuan ' . $fmtAngka($rekap['perempuan']) . ' <span class="sumber-pilihan-statistik">(rekap ' . e($rekap['bulan']) . ')</span>'],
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
        <p class="statistik-desa-sub">Ringkasan data Desa Sukasetia berdasarkan rekap Pemerintah Desa, {{ $rekap['bulan'] }}.</p>
    @endif

    <div class="grid-angka-desa">
        <div class="kartu-angka-desa">
            <span class="angka-desa">{{ $statistikSiap ? $fmtAngka($jmlPenduduk) : $fmtAngka($rekap['total']) }}</span>
            <span class="label-angka-desa">Jiwa penduduk</span>
            <span class="rinci-angka-desa">Laki-laki {{ $statistikSiap ? $fmtAngka($jmlLaki) : $fmtAngka($rekap['laki']) }} &middot; Perempuan {{ $statistikSiap ? $fmtAngka($jmlPerempuan) : $fmtAngka($rekap['perempuan']) }}</span>
        </div>
        <div class="kartu-angka-desa">
            <span class="angka-desa">{{ $statistikSiap ? $fmtAngka($jmlKeluarga) : $fmtAngka($rekap['kk']) }}</span>
            <span class="label-angka-desa">Kepala keluarga</span>
            <span class="rinci-angka-desa">{{ $statistikSiap ? 'Terdaftar di sistem desa' : 'Terdaftar di rekap desa' }}</span>
        </div>
        <div class="kartu-angka-desa">
            <span class="angka-desa">{{ count($namaDusun) }}</span>
            <span class="label-angka-desa">Dusun</span>
            <span class="rinci-angka-desa">{{ implode(', ', $namaDusun) }}</span>
        </div>
        <div class="kartu-angka-desa">
            <span class="angka-desa">{{ $jmlRw }} RW / {{ $jmlRt }} RT</span>
            <span class="label-angka-desa">Wilayah administratif</span>
            <span class="rinci-angka-desa">{{ $satuRwPerDusun ? 'Satu RW di setiap dusun' : 'Pembagian wilayah desa' }}</span>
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
                        <span class="lencana-belum-tersedia">{{ $statistikSiap ? 'Sedang disiapkan' : 'Belum tersedia' }}</span>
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
        <div class="kartu-belum-tersedia{{ $apbdesAda ? ' kartu-sudah-tersedia' : '' }}">
            <h3><i class="fa fa-money" aria-hidden="true"></i> APBDes &amp; Transparansi Anggaran</h3>
            @if ($apbdesTampil)
                <p>Anggaran dan realisasi APBDes <strong>sudah tersedia</strong> di website ini.@if ($urlApbdes) <a href="{{ $urlApbdes }}">Lihat halaman APBDes &amp; Transparansi Anggaran</a>.@endif</p>
            @else
                <p>Anggaran dan realisasi APBDes <strong>belum tersedia</strong> di website ini. Dokumen anggarannya belum dimasukkan, jadi belum ada angka yang bisa ditampilkan.@if ($urlApbdes) <a href="{{ $urlApbdes }}">Lihat halaman APBDes</a>.@endif</p>
            @endif
        </div>
    </div>

    @if ($statistikSiap && $apbdesAda)
        <p class="catatan-statistik-desa">Angka ringkasan di atas dihitung dari data penduduk yang masuk ke sistem, dan data anggaran APBDes sudah masuk ke website.</p>
    @elseif ($statistikSiap)
        <p class="catatan-statistik-desa">Angka ringkasan di atas dihitung dari data penduduk yang masuk ke sistem. Bagian APBDes akan dilengkapi Pemerintah Desa setelah dokumen anggaran resmi masuk ke website.</p>
    @elseif ($apbdesAda)
        <p class="catatan-statistik-desa">Angka ringkasan penduduk di atas adalah rekap {{ $rekap['bulan'] }}, bukan data per orang, dan akan diganti data sistem setelah data penduduk dimasukkan Pemerintah Desa.</p>
    @else
        <p class="catatan-statistik-desa">Bagian ini akan dilengkapi Pemerintah Desa setelah data penduduk dan dokumen anggaran resmi masuk ke website. Angka ringkasan di atas adalah rekap {{ $rekap['bulan'] }}, bukan data per orang.</p>
    @endif
</section>
