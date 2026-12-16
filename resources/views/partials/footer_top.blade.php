@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp

@if (!is_null($transparansi))
    @include('theme::partials.apbdesa-tema', $transparansi)
@endif

@if (theme_config('statistik_desa'))
    <div class="blok-statistik">
        <div class="container">
            <h2>Statistik {{ ucwords(setting('sebutan_desa')) }}</h2>
            <p class="sub">Keterbukaan informasi data kependudukan dan wilayah.</p>
            <div class="grid-statistik">
                <a href="{{ site_url('data-wilayah') }}"><img alt="Statistik Wilayah" src="{{ theme_asset('images/statistik_wil.png') }}" />Wilayah</a>
                <a href="{{ site_url('data-statistik/pendidikan-dalam-kk') }}"><img alt="Statistik Pendidikan Dalam Kartu Keluarga" src="{{ theme_asset('images/statistik_pend.png') }}" />Pendidikan</a>
                <a href="{{ site_url('data-statistik/pekerjaan') }}"><img alt="Statistik Pekerjaan" src="{{ theme_asset('images/statistik_pekerjaan.png') }}" />Pekerjaan</a>
                <a href="{{ site_url('data-statistik/agama') }}"><img alt="Statistik Agama" src="{{ theme_asset('images/statistik_agama.png') }}" />Agama</a>
                <a href="{{ site_url('data-statistik/jenis-kelamin') }}"><img alt="Statistik Jenis Kelamin" src="{{ theme_asset('images/statistik_kelamin.png') }}" />Jenis Kelamin</a>
                <a href="{{ site_url('data-statistik/rentang-umur') }}"><img alt="Statistik Umur" src="{{ theme_asset('images/statistik_umur.png') }}" />Rentang Umur</a>
            </div>
        </div>
    </div>
@endif

<div class="footer_top">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-4 col-sm-4">
                <div class="single_footer_top wow fadeInRight">
                    <h2>{{ ucwords(setting('sebutan_desa')) }} {{ ucwords($desa['nama_desa']) }}</h2>
                    <p>{{ $desa['alamat_kantor'] }}<br>{{ ucwords(setting('sebutan_kecamatan') . ' ' . $desa['nama_kecamatan']) }} {{ ucwords(setting('sebutan_kabupaten') . ' ' . $desa['nama_kabupaten']) }} Provinsi {{ $desa['nama_propinsi'] }} Kode Pos {{ $desa['kode_pos'] }}</p>
                    <p>
                        @if (!empty($desa['email_desa']))
                            Email: {{ $desa['email_desa'] }}
                        @endif
                        <br />
                        @if (!empty($desa['telepon']))
                            Telp: {{ $desa['telepon'] }}
                        @endif
                    </p>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-4">
                <div class="single_footer_top wow fadeInDown">
                    <h2>Kategori</h2>
                    <ul class="labels_nav">
                        @foreach ($menu_kiri as $data)
                            <li><a href="{{ site_url('artikel/kategori/' . $data['slug']) }}">{{ $data['kategori'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-4">
                <div class="single_footer_top wow fadeInRight">
                    <h2>Media Sosial</h2>
                    @if (setting('tte'))
                        <img src="{{ asset('assets/images/bsre.png?v', false) }}" alt="Bsre" class="img-responsive" style="width: 185px; margin-bottom: 12px;" />
                    @endif
                    <div class="footer-sosmed">
                        @php
                            $ikon_sosmed = [
                                'facebook' => 'fa-facebook', 'instagram' => 'fa-instagram',
                                'youtube' => 'fa-youtube-play', 'twitter' => 'fa-twitter',
                                'telegram' => 'fa-telegram', 'whatsapp' => 'fa-whatsapp',
                                'tiktok' => 'fa-music', 'email' => 'fa-envelope',
                            ];
                        @endphp
                        @foreach ($sosmed as $data)
                            @if (!empty($data['link']))
                                @php
                                    $ikon = 'fa-share-alt';
                                    foreach ($ikon_sosmed as $kunci => $kelas) {
                                        if (stripos($data['nama'], $kunci) !== false) {
                                            $ikon = $kelas;
                                            break;
                                        }
                                    }
                                @endphp
                                <a href="{{ $data['link'] }}" rel="noopener noreferrer" target="_blank" title="{{ $data['nama'] }}" aria-label="{{ $data['nama'] }}">
                                    <i class="fa {{ $ikon }}"></i>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
