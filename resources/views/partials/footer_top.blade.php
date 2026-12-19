@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp

@if (!is_null($transparansi))
    @include('theme::partials.apbdesa-tema', $transparansi)
@endif

<!-- Statistik & transparansi tampil sebagai bagian beranda (partials/statistik-desa) dengan keterangan data belum lengkap; modul statistik bawaan belum aktif karena data penduduk per orang belum masuk. -->

<div class="footer_top">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-4 col-sm-4">
                <div class="single_footer_top footer-kolom footer-kolom--alamat wow fadeInRight">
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
                <div class="single_footer_top footer-kolom footer-kolom--kategori wow fadeInDown">
                    <h2>Kategori</h2>
                    <ul class="labels_nav">
                        @foreach ($menu_kiri as $data)
                            <li><a href="{{ site_url('artikel/kategori/' . $data['slug']) }}">{{ $data['kategori'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-4">
                <div class="single_footer_top footer-kolom footer-kolom--sosmed wow fadeInRight">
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
                                    @if (stripos($data['nama'], 'tiktok') !== false)
                                    <svg class="ikon-tiktok" viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></svg>
                                @else
                                    <i class="fa {{ $ikon }}"></i>
                                @endif
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
