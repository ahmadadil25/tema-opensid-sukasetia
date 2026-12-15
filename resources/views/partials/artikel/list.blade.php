@php
    $abstrak = potong_teks($post['isi'], !empty($utama) ? 420 : 260);
    $ada_foto = !empty($post['gambar']) && is_file(LOKASI_FOTO_ARTIKEL . 'sedang_' . $post['gambar']);
@endphp
<div class="business_category_left {{ !empty($utama) ? 'lebar' : '' }}">
    <ul class="fashion_catgnav">
        <li>
            <div class="kartu-berita {{ !empty($utama) ? 'kartu-utama' : '' }}">
                <a class="foto" href="{{ $post->url_slug }}" title="Baca Selengkapnya">
                    @if ($ada_foto)
                        <img data-src="{{ AmbilFotoArtikel($post['gambar'], 'sedang') }}" src="{{ asset('images/img-loader.gif') }}" class="yall_lazy" alt="{{ $post['judul'] }}" />
                    @else
                        <img src="{{ theme_asset('images/noimage.png') }}" alt="{{ $post['judul'] }}" />
                    @endif
                </a>
                <div class="teks">
                    @if (!empty($utama))
                        <span class="label-utama">Berita Utama</span>
                    @endif
                    <h5 class="catg_titile">
                        <a href="{{ $post->url_slug }}" title="Baca Selengkapnya">{{ $post['judul'] }}</a>
                    </h5>
                    <div class="post_commentbox">
                        <span class="meta_date">{{ tgl_indo($post['tgl_upload']) }}
                            <i class="fa fa-user"></i>{{ $post['owner'] }}
                            <i class="fa fa-eye"></i>{{ hit($post['hit']) }}
                            <i class="fa fa-comments"></i>{{ $post->jumlah_komentar }}
                        </span>
                    </div>
                    <div class="ringkas hidden-xs">
                        {!! $abstrak !!} ...
                    </div>
                </div>
            </div>
        </li>
    </ul>
</div>
