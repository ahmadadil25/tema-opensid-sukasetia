@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp

<div class="single_bottom_rightbar sukasetia-widget-galeri">
    <h2><i class="fa fa-picture-o"></i> <a href="{{ site_url('galeri') }}">&ensp;{{ $judul_widget }}</a></h2>
    <div class="box-body">
        @foreach ($w_gal as $data)
            @if (is_file(LOKASI_GALERI . 'sedang_' . $data['gambar']))
                <a class="sukasetia-widget-galeri-item" href="{{ site_url("galeri/$data[id]") }}">
                    <img src="{{ AmbilGaleri($data['gambar'], 'sedang') }}" alt="Album : {{ $data['nama'] }}">
                    <span>{{ $data['nama'] }}</span>
                </a>
            @endif
        @endforeach
    </div>
</div>
