@extends('theme::template')

@push('styles')
    <style>
        .web .content-wrapper {
            margin-left: 0px !important;
        }
    </style>
@endpush

@section('layout')
    <section id="mainContent">
        <div class="content_bottom">
            {{-- Sidebar kanan tampil di semua halaman khusus desktop
                 (keputusan Ahmad 22 Des 2026); mobile tidak berubah,
                 sidebar disembunyikan CSS pada <=991px. --}}
            <div class="row tata-utama">
                <div class="col-lg-12 col-md-12">
                    <div id="contentwrapper" class="web">
                        @yield('content')
                    </div>
                </div>
                @include('theme::partials.sidebar-kanan', ['dengan_lokasi' => true])
            </div>
        </div>
    </section>
@endsection
