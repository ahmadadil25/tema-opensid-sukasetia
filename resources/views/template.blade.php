<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    @include('theme::commons.meta')
</head>
<body class="sukasetia-theme" onLoad="renderDate()">
    <a class="scrollToTop" href="#" aria-label="Kembali ke atas"><i class="fa fa-angle-up"></i></a>
    <div class="sukasetia-topbar">
        <div class="container sukasetia-shell">
            <div class="sukasetia-topbar-inner">
                <header id="header">@include('theme::partials.header')</header>
                <div id="navarea">@include('theme::partials.menu_head')</div>
                <div class="sukasetia-header-actions">
                    <form method="get" action="{{ site_url() }}" class="sukasetia-search" role="search">
                        <i class="fa fa-search" aria-hidden="true"></i>
                        <input type="text" name="cari" maxlength="50" value="{{ html_escape($cari ?? '') }}" placeholder="Cari artikel" aria-label="Cari artikel">
                        <button type="submit" aria-label="Cari"><i class="fa fa-arrow-right"></i></button>
                    </form>
                    @if ((bool) setting('layanan_mandiri'))
                        <a class="sukasetia-cta" href="{{ site_url('layanan-mandiri') }}">Layanan Mandiri</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <main class="container sukasetia-shell sukasetia-main">
        @yield('layout')
    </main>
    <footer id="footer">
        @include('theme::partials.footer_top')
        @include('theme::partials.footer_bottom')
    </footer>
    <nav class="sukasetia-bottom-nav" aria-label="Navigasi bawah">
        <a href="{{ site_url() }}"><i class="fa fa-home"></i><span>Beranda</span></a>
        <a href="{{ site_url('layanan-mandiri') }}"><i class="fa fa-id-card-o"></i><span>Layanan</span></a>
        <a href="{{ optional(\App\Models\Artikel::where('slug', 'profil-desa-sukasetia')->first())->url_slug ?? site_url() }}"><i class="fa fa-university"></i><span>Profil</span></a>
        <a href="{{ site_url('artikel/kategori/berita-desa') }}"><i class="fa fa-newspaper-o"></i><span>Berita</span></a>
        <a href="{{ site_url('galeri') }}"><i class="fa fa-picture-o"></i><span>Galeri</span></a>
    </nav>
    @include('theme::commons.meta_footer')
    <script type="text/javascript">
        function formatRupiah(angka, prefix = 'Rp ') {
            var number_string = angka.toString().replace(/[^,\d]/g, ''),
                split = number_string.split(','),
                sisa = split[0].length % 3,
                rupiah = split[0].substr(0, sisa),
                ribuan = split[0].substr(sisa).match(/\d{3}/gi);
            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return prefix == undefined ? rupiah : (rupiah ? 'Rp ' + rupiah : '') + ',00';
        }
    </script>
    @stack('scripts')
</body>
</html>
