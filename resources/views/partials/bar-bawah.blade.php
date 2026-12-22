@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp
{{-- Bar menu bawah khusus mobile (keputusan Ahmad 22 Des 2026): lima
     tujuan utama selalu terjangkau jempol. Hanya tampil di lebar yang
     sama dengan munculnya hamburger (<=767px, CSS di desa-v8.css);
     desktop tidak berubah. Tujuan mengikuti menu/kartu yang sudah ada:
     Berita = menu Berita Desa, Layanan = Layanan Mandiri (kartu akses
     cepat + menu Layanan), Pengaduan = halaman pengaduan. Menu membuka
     panel menu yang sama (#navbar) langsung sebagai pemicu collapse
     Bootstrap, bukan menu kedua; hamburger navbar atas sudah dihilangkan
     (22 Des 2026, diganti rotasi tanggal/sholat/cuaca). --}}
@php
    $jalur_bar = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
    $segmen_bar = $jalur_bar === '' ? '' : explode('/', $jalur_bar)[0];
    if ($segmen_bar === 'index.php') {
        $segmen_bar = explode('/', $jalur_bar)[1] ?? '';
    }
    $bar_aktif = [
        'beranda' => $segmen_bar === '',
        'berita' => str_contains($jalur_bar, 'artikel/kategori/berita-desa') || $segmen_bar === 'arsip',
        'layanan' => $segmen_bar === 'layanan-mandiri',
        'pengaduan' => $segmen_bar === 'pengaduan',
    ];
@endphp
<nav class="bar-bawah" aria-label="Menu utama">
    <a class="bar-bawah-item{{ $bar_aktif['beranda'] ? ' aktif' : '' }}" href="{{ site_url() }}" @if ($bar_aktif['beranda']) aria-current="page" @endif>
        <i class="fa fa-home" aria-hidden="true"></i><span>Beranda</span>
    </a>
    <a class="bar-bawah-item{{ $bar_aktif['berita'] ? ' aktif' : '' }}" href="{{ site_url('artikel/kategori/berita-desa') }}" @if ($bar_aktif['berita']) aria-current="page" @endif>
        <i class="fa fa-newspaper-o" aria-hidden="true"></i><span>Berita</span>
    </a>
    <a class="bar-bawah-item{{ $bar_aktif['layanan'] ? ' aktif' : '' }}" href="{{ site_url('layanan-mandiri') }}" @if ($bar_aktif['layanan']) aria-current="page" @endif>
        <i class="fa fa-file-text-o" aria-hidden="true"></i><span>Layanan</span>
    </a>
    <a class="bar-bawah-item{{ $bar_aktif['pengaduan'] ? ' aktif' : '' }}" href="{{ site_url('pengaduan') }}" @if ($bar_aktif['pengaduan']) aria-current="page" @endif>
        <i class="fa fa-comment-o" aria-hidden="true"></i><span>Pengaduan</span>
    </a>
    <button type="button" class="bar-bawah-item bar-bawah-menu collapsed" id="bar-bawah-menu" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
        <i class="fa fa-bars" aria-hidden="true"></i><span>Menu</span>
    </button>
</nav>
<script>
    (function () {
        var tombolMenu = document.getElementById('bar-bawah-menu');
        var panel = document.getElementById('navbar');
        if (!tombolMenu || !panel) return;
        /* Tombol Menu adalah pemicu collapse Bootstrap langsung
           (data-toggle di markup); aria-expanded diurus Bootstrap,
           di sini hanya menyinkronkan warna aktifnya. */
        function sinkron() {
            var buka = tombolMenu.getAttribute('aria-expanded') === 'true'
                || panel.classList.contains('in');
            tombolMenu.classList.toggle('aktif', buka);
        }
        tombolMenu.addEventListener('click', function () {
            setTimeout(sinkron, 60);
            setTimeout(sinkron, 400);
        });
        if ('MutationObserver' in window) {
            var pengamat = new MutationObserver(sinkron);
            pengamat.observe(tombolMenu, { attributes: true, attributeFilter: ['aria-expanded', 'class'] });
            pengamat.observe(panel, { attributes: true, attributeFilter: ['class'] });
        }
        sinkron();
    })();
</script>
