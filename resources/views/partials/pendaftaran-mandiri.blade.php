@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp

{{-- Pendaftaran Layanan Mandiri, halaman tersendiri dinamis (keputusan
     Ahmad 19 Des 2026): halamannya dibuat dulu, hanya bisa dipakai bila
     syaratnya lengkap, sama seperti statistik. Dirender tema di halaman
     artikel statis ber-slug pendaftaran-layanan-mandiri; artikel itu hanya
     wadah alamat, seluruh status di bawah ini dari database/pengaturan.

     Ini BUKAN formulir: tidak ada kolom isian apa pun di sini, apalagi
     NIK/KK/email/telepon/PIN. Pendaftaran asli tetap halaman bawaan
     OpenSID layanan-mandiri/daftar (RegisteredUserController), yang
     sendirinya menjawab 404 selama pengaturan tampilkan_pendaftaran
     mati. Tombol ke sana hanya aktif bila SEMUA syarat terpenuhi:
     1. Data penduduk per orang sudah masuk: penduduk hidup
        (status_dasar = 1) melewati ambang aman yang sama seperti
        statistik (> 10, di atas 2 contoh bawaan).
     2. Notifikasi email aktif (email_notifikasi).
     3. Notifikasi Telegram aktif (telegram_notifikasi).
     4. Pendaftaran dibuka Pemerintah Desa (tampilkan_pendaftaran);
        inti OpenSID sendiri menolak mengaktifkannya bila notifikasi
        email/Telegram belum aktif.
     Ragu (query/pengaturan gagal dibaca) = syarat dianggap belum
     terpenuhi, tombol tidak aktif. Semua dinamis dari database dan
     pengaturan panel, tidak ada yang diubah manual di tema: begitu
     data masuk dan Pemerintah Desa membuka pendaftaran, tombol ini
     aktif sendiri. --}}
@php
    $daftarDataSiap = false;
    $daftarEmailSiap = false;
    $daftarTelegramSiap = false;
    $daftarDibuka = false;
    try {
        $daftarDataSiap = \App\Models\PendudukSaja::where('status_dasar', 1)->count() > 10;
    } catch (\Throwable $e) {
        $daftarDataSiap = false;
    }
    try {
        $daftarEmailSiap = (bool) setting('email_notifikasi');
        $daftarTelegramSiap = (bool) setting('telegram_notifikasi');
        $daftarDibuka = (bool) setting('tampilkan_pendaftaran');
    } catch (\Throwable $e) {
        $daftarEmailSiap = $daftarTelegramSiap = $daftarDibuka = false;
    }
    $daftarSiap = $daftarDataSiap && $daftarEmailSiap && $daftarTelegramSiap && $daftarDibuka;
    $syaratDaftar = [
        ['nama' => 'Data penduduk per orang sudah masuk ke sistem desa', 'siap' => $daftarDataSiap],
        ['nama' => 'Notifikasi email Pemerintah Desa aktif', 'siap' => $daftarEmailSiap],
        ['nama' => 'Notifikasi Telegram Pemerintah Desa aktif', 'siap' => $daftarTelegramSiap],
        ['nama' => 'Pendaftaran dibuka Pemerintah Desa', 'siap' => $daftarDibuka],
    ];
@endphp
@if ((bool) setting('layanan_mandiri'))
<section class="pendaftaran-mandiri{{ !empty($halaman_tersendiri) ? ' pendaftaran-mandiri-halaman' : '' }}" id="pendaftaran-layanan-mandiri" aria-label="Pendaftaran layanan mandiri">
    <h2>Pendaftaran Layanan Mandiri</h2>
    @if ($daftarSiap)
        <p class="pendaftaran-mandiri-sub">Belum punya akun Layanan Mandiri? Pendaftaran online sudah dibuka. Siapkan KTP, kartu keluarga, serta email dan Telegram yang aktif untuk verifikasi, lalu isi formulir pendaftaran resmi Pemerintah Desa.</p>
    @elseif ($daftarDataSiap)
        <p class="pendaftaran-mandiri-sub">Data penduduk sudah masuk ke sistem, tetapi pendaftaran online <strong>menunggu dibuka Pemerintah Desa</strong> karena syarat notifikasinya belum lengkap. Selama belum dibuka, warga yang belum punya akun dapat meminta bantuan petugas di kantor desa.</p>
    @else
        <p class="pendaftaran-mandiri-sub">Pendaftaran online <strong>belum dibuka</strong> karena data penduduk per orang belum tersedia di sistem dan notifikasi email serta Telegram Pemerintah Desa belum aktif. Selama belum dibuka, warga yang belum punya akun dapat meminta bantuan petugas di kantor desa untuk dibuatkan akses Layanan Mandiri.</p>
    @endif

    <div class="kartu-pendaftaran-mandiri">
        <h3><i class="fa fa-user-plus" aria-hidden="true"></i> Syarat pendaftaran online</h3>
        <ul class="daftar-syarat-mandiri">
            @foreach ($syaratDaftar as $syarat)
                <li>
                    <span class="nama-syarat-mandiri">{{ $syarat['nama'] }}</span>
                    @if ($syarat['siap'])
                        <span class="lencana-syarat-siap"><i class="fa fa-check" aria-hidden="true"></i> Sudah</span>
                    @else
                        <span class="lencana-belum-tersedia">Belum</span>
                    @endif
                </li>
            @endforeach
        </ul>
        @if ($daftarSiap)
            <a class="btn-aksen tombol-daftar-mandiri" href="{{ site_url('layanan-mandiri/daftar') }}">Daftar Layanan Mandiri <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
            <p class="catatan-daftar-mandiri">Sudah punya akun? <a href="{{ site_url('layanan-mandiri') }}">Masuk Layanan Mandiri</a> dengan NIK dan PIN Anda.</p>
        @else
            <span class="tombol-daftar-mandiri tombol-daftar-nonaktif" aria-disabled="true">{{ $daftarDataSiap ? 'Menunggu dibuka Pemerintah Desa' : 'Pendaftaran belum dibuka' }}</span>
            <p class="catatan-daftar-mandiri">Tombol pendaftaran akan aktif sendiri di halaman ini begitu semua syarat di atas terpenuhi. Sudah punya akun? <a href="{{ site_url('layanan-mandiri') }}">Masuk Layanan Mandiri</a> dengan NIK dan PIN Anda.</p>
        @endif
    </div>
</section>
@endif
