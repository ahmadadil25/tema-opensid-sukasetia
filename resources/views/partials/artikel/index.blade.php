@extends(empty($judul_kategori) && empty($cari) ? 'theme::layouts.full-content' : 'theme::layouts.right-sidebar')
@push('styles')
    <style>.pagination { position: relative; z-index: 10; }</style>
@endpush
@section('content')
    @php $is_home = empty($judul_kategori) && empty($cari); @endphp
    @if ($is_home)
        <section class="sukasetia-hero" style="background-image: linear-gradient(100deg, rgba(7,54,86,.88), rgba(27,182,217,.46) 58%, rgba(14,127,184,.62)), url('{{ theme_asset('images/hero-curug-badak.jpg') }}');">
            <div class="sukasetia-hero-content">
                <span class="sukasetia-eyebrow">Selamat datang di</span>
                <h1>{{ ucwords(setting('sebutan_desa')) }} {{ $desa['nama_desa'] }}</h1>
                <p>Website resmi Pemerintah Desa Sukasetia, Kecamatan Cisayong, Kabupaten Tasikmalaya. Informasi, layanan, dan kabar desa dalam satu tempat.</p>
                <div class="sukasetia-hero-actions">
                    <a class="sukasetia-btn sukasetia-btn-glass" href="{{ optional(\App\Models\Artikel::where('slug', 'profil-desa-sukasetia')->first())->url_slug ?? site_url() }}"><i class="fa fa-university"></i> Profil</a>
                    <a class="sukasetia-btn sukasetia-btn-glass" href="{{ site_url('artikel/kategori/berita-desa') }}"><i class="fa fa-newspaper-o"></i> Berita</a>
                    <a class="sukasetia-btn sukasetia-btn-accent" href="{{ site_url('layanan-mandiri') }}"><i class="fa fa-id-card-o"></i> Layanan Mandiri</a>
                </div>
                <div class="sukasetia-hero-stats" aria-label="Sekilas Sukasetia">
                    <div><strong>6</strong><span>Dusun</span></div>
                    <div><strong>6</strong><span>RW</span></div>
                    <div><strong>24</strong><span>RT</span></div>
                    <div><strong>6.015</strong><span>Penduduk (BPS 2022)</span></div>
                </div>
            </div>
        </section>

        @php
            $ticker_items = collect();
            if ($headline) { $ticker_items->push($headline); }
            foreach ($artikel as $post) { if (($post['kategori'] ?? '') !== 'statis') { $ticker_items->push($post); } }
        @endphp
        <div class="sukasetia-ticker" aria-label="Info terkini">
            <strong>INFO TERKINI</strong>
            <div class="sukasetia-ticker-viewport">
                <div class="sukasetia-ticker-track">
                    @foreach ([false, true] as $duplikat)
                        <span class="sukasetia-ticker-group" @if ($duplikat) aria-hidden="true" @endif>
                            @foreach ($ticker_items as $item)
                                <a href="{{ $item->url_slug }}">{{ $item['judul'] }}</a><i class="fa fa-circle"></i>
                            @endforeach
                            <a href="{{ site_url('layanan-mandiri') }}">Layanan Mandiri Desa Sukasetia</a><i class="fa fa-circle"></i>
                            <span>Curug Badak Hanoman, Dusun Setiamulya</span><i class="fa fa-circle"></i>
                        </span>
                    @endforeach
                </div>
            </div>
        </div>

        <section class="sukasetia-section" aria-labelledby="layanan-cepat">
            <div class="sukasetia-section-head">
                <span>Layanan warga</span>
                <h2 id="layanan-cepat">Akses cepat</h2>
            </div>
            <div class="sukasetia-service-grid">
                <a class="sukasetia-service-card" href="{{ site_url('layanan-mandiri') }}">
                    <i class="fa fa-id-card-o"></i><strong>Layanan Mandiri</strong><span>Login warga dan permohonan surat.</span>
                </a>
                <a class="sukasetia-service-card" href="{{ site_url('pengaduan') }}">
                    <i class="fa fa-comments-o"></i><strong>Pengaduan</strong><span>Sampaikan laporan dan aspirasi warga.</span>
                </a>
                <a class="sukasetia-service-card" href="{{ site_url('pemerintah') }}">
                    <i class="fa fa-users"></i><strong>Pemerintahan</strong><span>Aparatur dan struktur Pemerintah Desa.</span>
                </a>
                <a class="sukasetia-service-card" href="{{ site_url('galeri') }}">
                    <i class="fa fa-picture-o"></i><strong>Galeri Desa</strong><span>Foto Curug Badak, kantor, dan warga.</span>
                </a>
            </div>
        </section>

        <section class="sukasetia-section" aria-labelledby="tentang-desa">
            <div class="sukasetia-section-head">
                <span>Tentang desa</span>
                <h2 id="tentang-desa">Mengenal <em>Sukasetia</em> lebih dekat</h2>
                <p>Enam dusun di Kecamatan Cisayong, dengan kawasan alam Curug Badak Hanoman dan kehidupan pertanian warga.</p>
            </div>
            <div class="sukasetia-about-grid">
                <article class="sukasetia-about-card">
                    <img src="{{ theme_asset('images/kantor-desa.jpg') }}" alt="Kantor Desa Sukasetia">
                    <div class="sukasetia-about-body">
                        <span class="sukasetia-badge">Profil desa</span>
                        <h3>Kantor Desa Sukasetia</h3>
                        <p>Jl. Raya Cigorowong No. 02, Kecamatan Cisayong, Kabupaten Tasikmalaya, kode pos 46153. Luas wilayah ±6 km².</p>
                        <a class="sukasetia-readmore" href="{{ optional(\App\Models\Artikel::where('slug', 'profil-desa-sukasetia')->first())->url_slug ?? site_url() }}">Baca profil desa <i class="fa fa-arrow-right"></i></a>
                    </div>
                </article>
                <article class="sukasetia-about-card sukasetia-map-card">
                    <div class="sukasetia-map-icon"><i class="fa fa-map-marker"></i></div>
                    <div class="sukasetia-about-body">
                        <span class="sukasetia-badge">Peta lokasi</span>
                        <h3>Lokasi Kantor Desa</h3>
                        <p>Lihat posisi kantor desa dan jelajahi peta wilayah Sukasetia.</p>
                        <ul class="sukasetia-map-facts">
                            <li><i class="fa fa-map-o"></i> 6 dusun · 6 RW · 24 RT</li>
                            <li><i class="fa fa-road"></i> Jl. Raya Cigorowong No. 02</li>
                            <li><i class="fa fa-envelope-o"></i> Kode pos 46153</li>
                        </ul>
                        <a class="sukasetia-btn sukasetia-btn-primary" href="{{ site_url('peta') }}">Buka Peta Desa</a>
                    </div>
                </article>
            </div>
        </section>

        @php $perangkat = \App\Models\Pamong::aktif()->urut()->with('jabatan')->get(); @endphp
        @if ($perangkat->count() > 0)
            <section class="sukasetia-section" aria-labelledby="aparatur-desa">
                <div class="sukasetia-section-head">
                    <span>Pemerintahan</span>
                    <h2 id="aparatur-desa">Aparatur <em>Desa</em></h2>
                    <p>Perangkat Pemerintah Desa Sukasetia yang melayani warga.</p>
                </div>
                <div class="sukasetia-aparatur-grid">
                    @foreach ($perangkat as $orang)
                        <article class="sukasetia-aparatur-card">
                            @if (!empty($orang->foto_staff) && is_file(LOKASI_USER_PICT . $orang->foto_staff))
                                <img src="{{ AmbilFoto($orang->foto_staff, '', $orang->pamong_sex_id ?? null) }}" alt="Foto {{ $orang->pamong_nama }}">
                            @else
                                <span class="sukasetia-aparatur-inisial" aria-hidden="true">{{ collect(explode(' ', trim($orang->pamong_nama)))->take(2)->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))->implode('') }}</span>
                            @endif
                            <strong>{{ trim(($orang->gelar_depan ? $orang->gelar_depan . ' ' : '') . $orang->pamong_nama . ($orang->gelar_belakang ? ', ' . $orang->gelar_belakang : '')) }}</strong>
                            <span>{{ $orang->jabatan->nama ?? 'Perangkat Desa' }}</span>
                        </article>
                    @endforeach
                    <a class="sukasetia-aparatur-card sukasetia-aparatur-more" href="{{ site_url('pemerintah') }}">
                        <span class="sukasetia-aparatur-inisial"><i class="fa fa-users"></i></span>
                        <strong>Struktur lengkap</strong>
                        <span>Lihat Pemerintah Desa</span>
                    </a>
                </div>
            </section>
        @endif

        @if (!empty($slider_gambar['gambar']))
            <section class="sukasetia-section sukasetia-highlight" aria-label="Sorotan Sukasetia">
                @include('theme::partials.slider')
            </section>
        @endif

        <section class="sukasetia-section" aria-labelledby="galeri-desa">
            <div class="sukasetia-section-head">
                <span>Galeri</span>
                <h2 id="galeri-desa">Potret <em>Sukasetia</em></h2>
                <p>Curug Badak Hanoman, kantor desa, dan warga Singabarong.</p>
            </div>
            <div class="sukasetia-gallery-grid">
                <a href="{{ site_url('galeri/1') }}"><img src="{{ theme_asset('images/hero-curug-badak.jpg') }}" alt="Curug Badak Hanoman"><span>Curug Badak Hanoman</span></a>
                <a href="{{ site_url('galeri/4') }}"><img src="{{ theme_asset('images/kantor-desa.jpg') }}" alt="Kantor Desa Sukasetia"><span>Kantor Desa</span></a>
                <a href="{{ site_url('galeri/4') }}"><img src="{{ theme_asset('images/warga-singabarong.jpg') }}" alt="Warga Singabarong"><span>Warga Singabarong</span></a>
            </div>
        </section>
    @endif

    <div class="content_left sukasetia-articles">
        @if (!empty($teks_berjalan) && !$is_home)
            <div class="sukasetia-marquee"><marquee onmouseover="this.stop()" onmouseout="this.start()">@include('theme::layouts.teks_berjalan')</marquee></div>
        @endif
        @php $title = (!empty($judul_kategori)) ? $judul_kategori : 'Kabar Sukasetia'; @endphp
        @if (is_array($title))
            @foreach ($title as $item) @php $title = $item; @endphp @endforeach
        @endif
        <div class="sukasetia-section-head">
            <span>{{ $is_home ? 'Berita dan informasi' : 'Artikel' }}</span>
            <h2>{{ $title }}</h2>
        </div>
        @if ($headline)
            <div class="sukasetia-featured">@include('theme::partials.artikel.list', ['post' => $headline])</div>
        @endif
        @if ($artikel->count() > 0)
            <div class="sukasetia-article-grid">
                @foreach ($artikel as $post)
                    @if ($is_home && ($post['kategori'] ?? '') === 'statis') @continue @endif
                    @include('theme::partials.artikel.list', ['post' => $post])
                @endforeach
            </div>
            @include('theme::commons.page')
        @elseif (!$headline)
            @include('theme::partials.artikel.empty', ['title' => $title])
        @endif
    </div>
@endsection
