@extends('theme::layouts.right-sidebar')
@push('styles')
    <style>
        .pagination {
            position: relative;
            z-index: 1000;
        }
    </style>
@endpush
@section('hero')
    @php
        $beranda = empty($judul_kategori) && empty($cari);
        $nama_desa_lengkap = ucwords(setting('sebutan_desa')) . ' ' . $desa['nama_desa'];
        $hero_gambar = null;
        if (!empty($slider_gambar['gambar'])) {
            foreach ($slider_gambar['gambar'] as $g) {
                $f = $slider_gambar['lokasi'] . 'sedang_' . $g['gambar'];
                if (is_file($f)) {
                    $hero_gambar = base_url($f);
                }
            }
        }
    @endphp
    @if ($beranda)
        <section class="hero-desa">
            <span class="tagline">Setia Membangun, Sejahtera Bersama</span>
            <h1>Melayani warga dengan <b>cepat, transparan,</b> dan terbuka.</h1>
            <p>Selamat datang di website resmi {{ $nama_desa_lengkap }}, {{ ucwords(setting('sebutan_kecamatan') . ' ' . $desa['nama_kecamatan']) }}, {{ ucwords(setting('sebutan_kabupaten') . ' ' . $desa['nama_kabupaten']) }}.</p>
            <div class="tombol">
                @if ((bool) setting('layanan_mandiri'))
                    <a class="btn btn-terang" href="{{ site_url('layanan-mandiri') }}">Layanan Mandiri</a>
                @endif
                <a class="btn btn-garis" href="{{ site_url('pemerintah') }}">Pemerintahan</a>
            </div>
            <div class="layanan-cepat">
                @if ((bool) setting('layanan_mandiri'))
                    <a href="{{ site_url('layanan-mandiri') }}"><span class="ik"><i class="fa fa-file-text-o"></i></span><span>Layanan Mandiri<small>Surat &amp; administrasi</small></span></a>
                @endif
                <a href="{{ site_url('pengaduan') }}"><span class="ik"><i class="fa fa-comments-o"></i></span><span>Pengaduan Warga<small>Keluhan &amp; saran</small></span></a>
                <a href="{{ site_url('pemerintah') }}"><span class="ik"><i class="fa fa-users"></i></span><span>Pemerintahan<small>Perangkat {{ ucwords(setting('sebutan_desa')) }}</small></span></a>
                <a href="{{ site_url('galeri') }}"><span class="ik"><i class="fa fa-picture-o"></i></span><span>Galeri<small>Foto kegiatan</small></span></a>
            </div>
        </section>
    @endif
@endsection

@section('content')
    @php $beranda = empty($judul_kategori) && empty($cari); @endphp
    <div class="content_left" style="margin-bottom:10px;">
        @if (!empty($teks_berjalan))
            <div class="teks-berjalan-wrap">
                <marquee onmouseover="this.stop()" onmouseout="this.start()">
                    @include('theme::layouts.teks_berjalan')
                </marquee>
            </div>
        @endif
        @if ($beranda)
            <div class="beranda-atas {{ $headline ? 'dua-kolom' : '' }}">
                @include('theme::partials.slider')
                @if ($headline)
                    @include('theme::partials.artikel.list', ['post' => $headline, 'utama' => true])
                @endif
            </div>
        @endif
        @if ($beranda)
            @include('theme::partials.hari-ini')
        @endif
        @if (setting('covid_data'))
            @include('theme::partials.corona-widget')
        @endif
        @if (setting('covid_desa'))
            @include('theme::partials.corona-local')
        @endif
        @php $title = (!empty($judul_kategori)) ? $judul_kategori : 'Artikel Terkini' @endphp
        @if (is_array($title))
            @foreach ($title as $item)
                @php $title = $item @endphp
            @endforeach
        @endif
        <div class="single_category wow fadeInDown">
            <h2> <span class="bold_line"><span></span></span> <span class="solid_line"></span> <span class="title_text">{{ $title }}</span> </h2>
        </div>
        @if ($artikel->count() > 0)
            <div class="single_category wow fadeInDown" style="position: relative; z-index: 10000;">
                <div class="archive_style_1 grid-artikel">
                    @foreach ($artikel as $post)
                        @include('theme::partials.artikel.list', ['post' => $post])
                    @endforeach
                </div>
            </div>
            @include('theme::commons.page')
        @else
            @include('theme::partials.artikel.empty', ['title' => $title])
        @endif

    </div>
@endsection
