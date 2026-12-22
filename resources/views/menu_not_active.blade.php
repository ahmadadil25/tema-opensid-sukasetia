@extends('theme::template')

@section('layout')
    {{-- Sidebar kanan tampil di semua halaman khusus desktop
         (keputusan Ahmad 22 Des 2026); mobile tidak berubah. --}}
    <div class="content_bottom">
        <div class="row tata-utama">
            <div class="col-lg-12 col-md-12">
                @include('theme::partials.not_found')
            </div>
            @include('theme::partials.sidebar-kanan', ['dengan_lokasi' => true])
        </div>
    </div>
@endsection
