@php
    $nama_resmi = setting('website_title') . ' ' . ucwords(setting('sebutan_desa')) . ($desa['nama_desa'] ? ' ' . $desa['nama_desa'] : '');
    $wilayah = ucwords(setting('sebutan_kecamatan_singkat') . ' ' . $desa['nama_kecamatan']) . ', ' . ucwords(setting('sebutan_kabupaten_singkat') . ' ' . $desa['nama_kabupaten']) . ', ' . ucwords('Prov. ' . $desa['nama_propinsi']);
@endphp

<div class="topbar-resmi">
    <div class="isi">
        <span>Website Resmi Pemerintah {{ ucwords(setting('sebutan_desa')) . ' ' . $desa['nama_desa'] }}</span>
        @if (!empty($desa['email_desa']))
            <span><i class="fa fa-envelope-o"></i>&nbsp; {{ $desa['email_desa'] }}</span>
        @endif
    </div>
</div>

<div class="brand-bar">
    <a class="brand-link" href="{{ site_url() }}">
        <img class="tlClogo" src="{{ gambar_desa($desa['logo']) }}" alt="{{ $desa['nama_desa'] }}" />
        <span>
            <span class="brand-nama">{{ $nama_resmi }}</span>
            <span class="brand-sub">{{ $wilayah }}</span>
        </span>
    </a>
    <form method="get" action="{{ site_url() }}" class="cari-form">
        <input type="text" name="cari" maxlength="50" class="form-control" value="{{ html_escape($cari) }}" placeholder="Cari artikel">
        <button type="submit" class="btn btn-primary">Cari</button>
    </form>
</div>
