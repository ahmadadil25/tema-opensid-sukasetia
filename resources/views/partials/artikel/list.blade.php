@php $abstrak = potong_teks($post['isi'], 260); @endphp
<article class="sukasetia-article-card">
    <a class="sukasetia-article-media" href="{{ $post->url_slug }}" title="Baca Selengkapnya">
        @if ($post['gambar'])
            <img data-src="{{ AmbilFotoArtikel($post['gambar'], 'sedang') }}" src="{{ asset('images/img-loader.gif') }}" class="yall_lazy" alt="{{ $post['judul'] }}">
        @else
            <img src="{{ theme_asset('images/noimage.png') }}" alt="{{ $post['judul'] }}">
        @endif
        @if (!empty($post['kategori']) && !is_numeric($post['kategori']))<span>{{ $post['kategori'] }}</span>@endif
    </a>
    <div class="sukasetia-article-body">
        <div class="sukasetia-article-meta">
            <span><i class="fa fa-calendar-o"></i> {{ tgl_indo($post['tgl_upload']) }}</span>
            <span><i class="fa fa-eye"></i> {{ hit($post['hit']) }}</span>
        </div>
        <h3><a href="{{ $post->url_slug }}">{{ $post['judul'] }}</a></h3>
        <div class="sukasetia-article-excerpt">{!! $abstrak !!}…</div>
        <a class="sukasetia-readmore" href="{{ $post->url_slug }}">Baca selengkapnya <i class="fa fa-arrow-right"></i></a>
    </div>
</article>
