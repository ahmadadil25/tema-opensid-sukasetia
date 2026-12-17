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
                            @include('theme::partials.hari-ini')
                            @foreach (['aparatur_desa' => 'Aparatur Desa', 'agenda' => 'Agenda'] as $w => $j)
                                @includeIf("theme::widgets.{$w}", ['judul_widget' => $j])
                            @endforeach
                        </aside>
                    </div>
                </div>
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
