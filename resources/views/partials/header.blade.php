<a class="sukasetia-brand" href="{{ site_url() }}" aria-label="Beranda Desa {{ $desa['nama_desa'] }}">
    <span class="sukasetia-brand-mark"><img src="{{ gambar_desa($desa['logo']) }}" alt="Logo {{ $desa['nama_desa'] }}"></span>
    <span class="sukasetia-brand-text">
        <strong>Pemerintah {{ ucwords(setting('sebutan_desa')) }} {{ $desa['nama_desa'] }}</strong>
        <small>{{ ucwords(setting('sebutan_kecamatan_singkat') . ' ' . $desa['nama_kecamatan']) }} · {{ ucwords(setting('sebutan_kabupaten_singkat') . ' ' . $desa['nama_kabupaten']) }}</small>
    </span>
</a>
