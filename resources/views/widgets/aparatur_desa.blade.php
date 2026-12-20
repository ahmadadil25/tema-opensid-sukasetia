@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp

<!-- widget Aparatur Desa (daftar ringkas) -->
<div class="single_bottom_rightbar widget-aparatur">
    <h2 class="box-title">
        <i class="fa fa-user"></i>&ensp;{{ $judul_widget }}
    </h2>
    <ul class="daftar-aparatur">
        @foreach (collect($aparatur_desa['daftar_perangkat'])->take(5) as $data)
            <li>
                <img data-src="{{ $data['foto'] }}" src="{{ asset('images/img-loader.gif') }}" class="yall_lazy" alt="{{ $data['nama'] }}" loading="lazy" decoding="async">
                <span><b>{{ $data['nama'] }}</b><small>{{ $data['jabatan'] }}</small></span>
            </li>
        @endforeach
    </ul>
    <a class="lihat-semua" href="{{ site_url('pemerintah') }}">Struktur Pemerintahan</a>
</div>
