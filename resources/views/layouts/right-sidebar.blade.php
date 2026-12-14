@extends('theme::template')
@section('layout')
    <section class="sukasetia-layout">
        <div class="row">
            <div class="col-lg-9 col-md-8">
                <div class="content_left">@yield('content')</div>
            </div>
            <aside class="col-lg-3 col-md-4 sukasetia-sidebar" aria-label="Sidebar">
                @include('theme::partials.sidebar')
            </aside>
        </div>
    </section>
@endsection
