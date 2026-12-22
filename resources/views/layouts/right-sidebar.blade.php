@extends('theme::template')

@section('layout')
    <section>
        <div class="content_bottom">
            @if (empty($judul_kategori) && empty($cari) && $__env->yieldContent('hero'))
                <div class="beranda-utama">
                    <div class="beranda-grid">
                        <div class="beranda-kiri">
                            @yield('content')
                        </div>
                        <aside class="beranda-kanan" aria-label="Informasi harian desa">
                            <section class="agenda-kegiatan" aria-label="Agenda dan kegiatan terdekat">
                                @includeIf('theme::widgets.agenda', ['judul_widget' => 'Agenda & Kegiatan Terdekat'])
                            </section>
                            @includeIf('theme::widgets.aparatur_desa', ['judul_widget' => 'Aparatur Desa'])
                            @include('theme::partials.hari-ini')
                        </aside>
                    </div>
                    @include('theme::partials.umkm-beranda')
                    @include('theme::partials.statistik-desa')
                    <section class="lokasi-kantor" aria-label="Lokasi kantor desa">
                        @includeIf('theme::widgets.peta_lokasi_kantor', ['judul_widget' => 'Lokasi Kantor Desa'])
                    </section>
                </div>
            @else
                {{-- Sidebar widget hanya di beranda (keputusan Ahmad 21 Des 2026):
                     halaman artikel/kategori/arsip tampil full-content. --}}
                <div class="row tata-utama">
                    <div class="col-lg-12 col-md-12">
                        <div class="content_left">
                            @yield('content')
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
