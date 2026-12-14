@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp

<!-- widget Aparatur Desa -->
<div class="single_bottom_rightbar sukasetia-widget-aparatur">
    <h2 class="box-title">
        <i class="fa fa-user"></i>&ensp;{{ $judul_widget }}
    </h2>
    <div class="box-body">
        @foreach ($aparatur_desa['daftar_perangkat'] ?? [] as $data)
            <div class="sukasetia-widget-person">
                @if (!empty($data['foto']) && !str_contains($data['foto'], 'img-loader') && !str_contains($data['foto'], '404'))
                    <img src="{{ $data['foto'] }}" alt="Foto {{ $data['nama'] }}">
                @else
                    <span class="sukasetia-aparatur-inisial" aria-hidden="true">{{ collect(explode(' ', trim($data['nama'])))->take(2)->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))->implode('') }}</span>
                @endif
                <span class="sukasetia-widget-person-text">
                    <strong>{{ $data['nama'] }}</strong>
                    <small>{{ $data['jabatan'] }}</small>
                </span>
            </div>
        @endforeach
        <a class="sukasetia-readmore" href="{{ site_url('pemerintah') }}">Lihat struktur lengkap <i class="fa fa-arrow-right"></i></a>
    </div>
</div>
