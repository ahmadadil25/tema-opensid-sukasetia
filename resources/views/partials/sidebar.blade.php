@if (theme_config('pintasan_masuk', true))
    <div class="single_bottom_rightbar sukasetia-login-card">
        <h2><i class="fa fa-lock"></i>&ensp;MASUK</h2>
        <div class="box-body">
            @if ((bool) setting('layanan_mandiri'))
                <a href="{{ site_url('layanan-mandiri') }}" class="btn btn-success btn-block" rel="noopener noreferrer" target="_blank">LAYANAN MANDIRI</a>
            @endif
            <a href="{{ site_url('siteman') }}" class="btn btn-primary btn-block" rel="noopener noreferrer" target="_blank">ADMIN DESA</a>
        </div>
    </div>
@endif
@if ($widgetAktif)
    @foreach ($widgetAktif as $widget)
        @php $judul_widget = ['judul_widget' => str_replace('Desa', ucwords(setting('sebutan_desa')), strip_tags($widget['judul']))]; @endphp
        @includeIf("theme::widgets.{$widget['isi']}", $judul_widget)
    @endforeach
@endif
