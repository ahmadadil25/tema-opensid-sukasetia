<div class="bar-alat">
    <form method="get" action="{{ site_url() }}" class="cari-form" role="search">
        <i class="fa fa-search" aria-hidden="true"></i>
        <input type="text" name="cari" maxlength="50" class="form-control" value="{{ html_escape($cari) }}" placeholder="Cari..." aria-label="Cari artikel">
        <button type="submit" class="sr-only">Cari</button>
    </form>
    <button type="button" class="tombol-tema" aria-label="Ganti mode gelap atau terang" title="Ganti mode gelap atau terang">
        <i class="fa fa-sun-o ikon-gelap" aria-hidden="true"></i>
        <i class="fa fa-moon-o ikon-terang" aria-hidden="true"></i>
    </button>
    @if ((bool) setting('layanan_mandiri'))
        <a class="btn-aksen" href="{{ site_url('layanan-mandiri') }}">Layanan Mandiri</a>
    @endif
</div>
