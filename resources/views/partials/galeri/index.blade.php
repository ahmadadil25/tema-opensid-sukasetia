@extends('theme::layouts.full-content')

@push('styles')
    <style>
        #galeri-list .card {
            height: 400px;
            padding: 5px;
            margin: 5px
        }

        #galeri-list .card img {
            height: 360px;
            background-size: cover;
            margin: 0 auto;
            width: 100%;
        }
    </style>
@endpush

@section('content')
    <div class="single_category wow fadeInDown">
        <h2><span class="bold_line"><span></span></span> <span class="solid_line"></span> <span class="title_text">
                @if ($is_detail)
                    <a href="{{ ci_route('galeri') }}">Album Galeri</a><span id="nama-album">{{ $title_galeri ? ' — ' . $title_galeri : '' }}</span>
                @else
                    Album {{ $title_galeri }}
                @endif
            </span></h2>
    </div>

    <div style="content_left">
        <div class="col-md-12 col-lg-12" id="galeri-list"></div>
        @include('theme::commons.pagination')
    </div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            var parent = `{{ $parent }}`;
            var routeGaleri = `{{ ci_route('internal_api.galeri') }}`;
            let pageSizes = 6;
            let status = '';

            if (parent) {
                routeGaleri = `{{ ci_route('internal_api.galeri') }}/${parent}`;
                pageSizes = 10;
                // Judul album tidak dikirim halaman detail; ambil dari daftar album.
                $.get(`{{ ci_route('internal_api.galeri') }}?page[size]=100`, function(data) {
                    const album = (data.data || []).find(item => String(item.id) === String(parent));
                    if (album) {
                        document.getElementById('nama-album').textContent = ' — ' + album.attributes.nama;
                    }
                });
            }

            const loadGaleri = function(pageNumber) {
                $.ajax({
                    url: routeGaleri + `?sort=-tgl_upload&page[number]=${pageNumber}&page[size]=${pageSizes}`,
                    type: "GET",
                    beforeSend: function() {
                        const galeriList = document.getElementById('galeri-list');
                    },
                    dataType: 'json',
                    data: {

                    },
                    success: function(data) {
                        displayGaleri(data);
                        initPagination(data);
                    }
                });
            }

            const displayGaleri = function(dataGaleri) {
                const galeriList = document.getElementById('galeri-list');
                galeriList.innerHTML = '';
                if (!dataGaleri.data.length) {
                    galeriList.innerHTML = `<div class="alert alert-info" role="alert">Data tidak tersedia</div>`
                    return
                }
                const isDetail = parent !== '';
                dataGaleri.data.forEach(item => {
                    // Di dalam album, klik foto membuka gambar ukuran asli.
                    // url_detail foto mengarah ke galeri/{id foto} yang kosong
                    // ("Data tidak tersedia"), jadi jangan dipakai di level detail.
                    const original = item.attributes.src_gambar
                        ? item.attributes.src_gambar.replace('/sedang_', '/')
                        : item.attributes.url_detail;
                    const card = document.createElement('a');
                    card.className = 'galeri-kartu';
                    card.href = isDetail ? original : item.attributes.url_detail;
                    if (isDetail) {
                        card.target = '_blank';
                        card.rel = 'noopener';
                    }
                    if (item.attributes.src_gambar) {
                        const image = document.createElement('img');
                        image.src = item.attributes.src_gambar;
                        image.alt = item.attributes.nama;
                        image.loading = 'lazy';
                        card.appendChild(image);
                    }
                    const label = document.createElement('p');
                    label.className = 'galeri-label';
                    label.textContent = isDetail ? item.attributes.nama : 'Album: ' + item.attributes.nama;
                    card.appendChild(label);
                    galeriList.appendChild(card);
                });
            }

            $('.pagination').on('click', '.btn-page', function() {
                var params = {};
                var page = $(this).data('page');
                loadGaleri(page);
            });
            loadGaleri(1);
        });
    </script>
@endpush
