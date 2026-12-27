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
    // Di daftar, kolom kategori berisi id kategori (bukan nama);
    // selesaikan ke nama kategori panel admin, gagal = chip disembunyikan
    // daripada menampilkan angka id ke warga.
    $kategori_artikel = trim((string) ($post['kategori'] ?? ''));
    if ($kategori_artikel !== '' && is_numeric($kategori_artikel)) {
        $nama_kategori = '';
        foreach (collect($menu_kiri ?? []) as $kat) {
            if ((string) ($kat['id'] ?? '') === $kategori_artikel) {
                $nama_kategori = trim((string) ($kat['kategori'] ?? ''));
                break;
            }
        }
        if ($nama_kategori === '') {
            try {
                $nama_kategori = trim((string) (\App\Models\Kategori::find($kategori_artikel)->kategori ?? ''));
            } catch (\Throwable $e) {
                $nama_kategori = '';
            }
        }
        $kategori_artikel = $nama_kategori;
    }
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
