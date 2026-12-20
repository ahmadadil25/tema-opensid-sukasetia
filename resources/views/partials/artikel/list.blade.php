@php
    $abstrak = trim(strip_tags(potong_teks($post['isi'], 160)));
    $ada_foto = !empty($post['gambar']) && is_file(LOKASI_FOTO_ARTIKEL . 'sedang_' . $post['gambar']);
@endphp
<article class="artikel-item">
    <a class="foto" href="{{ $post->url_slug }}" title="Baca selengkapnya" tabindex="-1" aria-hidden="true">
        @if ($ada_foto)
            <img data-src="{{ AmbilFotoArtikel($post['gambar'], 'sedang') }}" src="{{ asset('images/img-loader.gif') }}" class="yall_lazy" alt="" loading="lazy" decoding="async" />
        @else
            <span class="foto-kosong"><i class="fa fa-newspaper-o"></i></span>
        @endif
    </a>
    <div class="isi">
        <div class="meta">{{ tgl_indo($post['tgl_upload']) }} &bull; {{ $post['owner'] }}</div>
        <h3><a href="{{ $post->url_slug }}" title="Baca selengkapnya">{{ $post['judul'] }}</a></h3>
        @if ($abstrak !== '')
            <p class="ringkas hidden-xs">{{ $abstrak }}</p>
        @endif
        <a class="lanjut" href="{{ $post->url_slug }}">Baca selengkapnya <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
    </div>
</article>
