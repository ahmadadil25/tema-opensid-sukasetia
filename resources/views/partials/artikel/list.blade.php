@php
    $abstrak = trim(strip_tags(potong_teks($post['isi'], 160)));
    $ada_foto = !empty($post['gambar']) && is_file(LOKASI_FOTO_ARTIKEL . 'sedang_' . $post['gambar']);
    // Penulis tidak selalu dikirim halaman kategori/pencarian; ambil dari
    // relasi penulis bila ada. Titik pemisah hanya tampil bila ada
    // lanjutannya, supaya meta tidak menggantung "14 Desember 2026 •".
    $penulis = trim((string) ($post['owner'] ?? ''));
    if ($penulis === '') {
        try {
            $penulis = trim((string) ($post->author->nama ?? ''));
        } catch (\Throwable $e) {
            $penulis = '';
        }
    }
    $kategori_artikel = trim((string) ($post['kategori'] ?? ''));
@endphp
<article class="artikel-item">
    <a class="foto" href="{{ $post->url_slug }}" title="Baca selengkapnya" tabindex="-1" aria-hidden="true">
        @if ($ada_foto)
            <img data-src="{{ AmbilFotoArtikel($post['gambar'], 'sedang') }}" src="{{ asset('images/img-loader.gif') }}" class="yall_lazy" alt="{{ $post['judul'] }}" loading="lazy" decoding="async" />
        @else
            <span class="foto-kosong"><i class="fa fa-newspaper-o"></i></span>
        @endif
    </a>
    <div class="isi">
        <div class="meta">
            @if ($kategori_artikel !== '')
                <span class="chip-kategori-artikel">{{ $kategori_artikel }}</span>
            @endif
            <span>{{ tgl_indo($post['tgl_upload']) }}@if ($penulis !== '') &bull; {{ $penulis }}@endif</span>
        </div>
        <h3><a href="{{ $post->url_slug }}" title="Baca selengkapnya">{{ $post['judul'] }}</a></h3>
        @if ($abstrak !== '')
            <p class="ringkas hidden-xs">{{ $abstrak }}</p>
        @endif
        <a class="lanjut" href="{{ $post->url_slug }}">Baca selengkapnya <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
    </div>
</article>
