@extends('theme::template')

@section('layout')
    <section>
        <div class="content_bottom">
            @if (empty($judul_kategori) && empty($cari) && $__env->yieldContent('hero'))
                <div class="beranda-utama">
                    @yield('content')
                </div>
                <section class="info-ringkas" aria-label="Informasi desa">
                    <div class="info-grid">
                        @foreach (['aparatur_desa' => 'Aparatur Desa', 'agenda' => 'Agenda', 'peta_lokasi_kantor' => 'Lokasi Kantor'] as $w => $j)
                            @includeIf("theme::widgets.{$w}", ['judul_widget' => $j])
                        @endforeach
                    </div>
                </section>
                @include('theme::partials.hari-ini')
            @else
                <div class="row tata-utama">
                    <div class="col-lg-9 col-md-9">
                        <div class="content_left">
                            @yield('content')
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3">
                        @include('theme::partials.sidebar')
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
