@php
    $nama_resmi = setting('website_title') . ' ' . ucwords(setting('sebutan_desa')) . ($desa['nama_desa'] ? ' ' . $desa['nama_desa'] : '');
    $wilayah = ucwords(setting('sebutan_kecamatan_singkat') . ' ' . $desa['nama_kecamatan']) . ', ' . ucwords(setting('sebutan_kabupaten_singkat') . ' ' . $desa['nama_kabupaten']) . ', ' . ucwords('Prov. ' . $desa['nama_propinsi']);
@endphp
<a class="brand-link" href="{{ site_url() }}">
    <img class="tlClogo" src="{{ gambar_desa($desa['logo']) }}" alt="{{ $desa['nama_desa'] }}" />
    <span>
        <span class="brand-nama">{{ $nama_resmi }}</span>
        <span class="brand-sub">{{ $wilayah }}</span>
    </span>
</a>
