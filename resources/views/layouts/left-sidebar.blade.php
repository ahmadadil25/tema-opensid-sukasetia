@extends('theme::template')

@section('layout')
    <section>
        <div class="content_bottom">
            {{-- Sidebar kanan hanya di beranda (keputusan Ahmad 22 Des 2026 malam, membatalkan sidebar semua halaman). --}}
            <div class="row tata-utama kiri">
                <div class="col-lg-12 col-md-12">
                    <div class="content_left">
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
