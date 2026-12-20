@php
    $nama_resmi = setting('website_title') . ' ' . ucwords(setting('sebutan_desa')) . ($desa['nama_desa'] ? ' ' . $desa['nama_desa'] : '');
    $wilayah = ucwords(setting('sebutan_kecamatan_singkat') . ' ' . $desa['nama_kecamatan']) . ', ' . ucwords(setting('sebutan_kabupaten_singkat') . ' ' . $desa['nama_kabupaten']) . ', ' . ucwords('Prov. ' . $desa['nama_propinsi']);
@endphp
<a class="brand-link" href="{{ site_url() }}">
    <img class="tlClogo" src="{{ gambar_desa($desa['logo']) }}" alt="{{ $desa['nama_desa'] }}" />
    <span>
        <span class="brand-nama">{{ mb_strtoupper(ucwords(setting('sebutan_desa')) . ' ' . $desa['nama_desa']) }}</span>
        <span class="brand-sub">{{ ucwords(setting('sebutan_kecamatan') . ' ' . $desa['nama_kecamatan']) }} &bull; {{ ucwords(setting('sebutan_kabupaten') . ' ' . $desa['nama_kabupaten']) }}</span>
    </span>
</a>
