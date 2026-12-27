@extends('theme::layouts.full-content')

@section('content')
    <div class="single_category wow fadeInDown">
        <h2><span class="bold_line"><span></span></span> <span class="solid_line"></span> <span class="title_text">
                @if (!empty($parent))
                    <a href="{{ ci_route('galeri') }}">Galeri Desa</a><span id="nama-album">{{ $title_galeri ? ' — ' . $title_galeri : '' }}</span>
                @else
                    Galeri Desa{{ $title_galeri ? ' — ' . $title_galeri : '' }}
                @endif
            </span></h2>
        <p class="subjudul-galeri" id="subjudul-galeri">Dokumentasi foto kegiatan dan potensi Desa Sukasetia.</p>
    </div>

    <div class="content_left">
        <div id="galeri-list" aria-live="polite"></div>
        @include('theme::commons.pagination')
    </div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            var parent = `{{ $parent }}`;
            var routeGaleri = `{{ ci_route('internal_api.galeri') }}`;
            let pageSizes = 6;
            let halamanTerakhir = 1;

            if (parent) {
                routeGaleri = `{{ ci_route('internal_api.galeri') }}/${parent}`;
                pageSizes = 10;
                // Judul album tidak dikirim halaman detail; ambil dari daftar album.
                $.get(`{{ ci_route('internal_api.galeri') }}?page[size]=100`, function(data) {
                    const album = (data.data || []).find(item => String(item.id) === String(parent));
                    if (album) {
                        document.getElementById('nama-album').textContent = ' — ' + album.attributes.nama.trim();
                    }
                });
            }

            // Pesan keadaan (memuat/kosong/gagal) dibangun lewat DOM,
            // bukan string HTML.
            const tampilStatus = function(pesan, denganCobaLagi) {
                const galeriList = document.getElementById('galeri-list');
                galeriList.textContent = '';
                const kotak = document.createElement('div');
                kotak.className = 'alert alert-info galeri-status';
                kotak.setAttribute('role', 'status');
                const teks = document.createElement('span');
                teks.textContent = pesan;
                kotak.appendChild(teks);
                if (denganCobaLagi) {
                    const tombol = document.createElement('button');
                    tombol.type = 'button';
                    tombol.className = 'btn btn-default galeri-coba-lagi';
                    tombol.textContent = 'Coba lagi';
                    tombol.addEventListener('click', function() {
                        loadGaleri(halamanTerakhir);
                    });
                    kotak.appendChild(tombol);
                }
                galeriList.appendChild(kotak);
            };

            const loadGaleri = function(pageNumber) {
                halamanTerakhir = pageNumber;
                $.ajax({
                    url: routeGaleri + `?sort=-tgl_upload&page[number]=${pageNumber}&page[size]=${pageSizes}`,
                    type: "GET",
                    beforeSend: function() {
                        tampilStatus('Memuat galeri…', false);
                    },
                    dataType: 'json',
                    success: function(data) {
                        displayGaleri(data);
                        initPagination(data);
                    },
                    error: function() {
                        tampilStatus('Galeri belum dapat dimuat. Periksa koneksi Anda, lalu coba lagi.', true);
                    }
                });
            }

            const displayGaleri = function(dataGaleri) {
                const galeriList = document.getElementById('galeri-list');
                const isDetail = parent !== '';
                // Jumlah album/foto dinamis dari meta API.
                const total = dataGaleri.meta && dataGaleri.meta.pagination
                    ? dataGaleri.meta.pagination.total : null;
                const subjudul = document.getElementById('subjudul-galeri');
                if (subjudul && total !== null) {
                    subjudul.textContent = isDetail
                        ? 'Dokumentasi foto kegiatan dan potensi Desa Sukasetia · ' + total + ' foto'
                        : 'Dokumentasi foto kegiatan dan potensi Desa Sukasetia · ' + total + ' album';
                }
                galeriList.textContent = '';
                if (!dataGaleri.data.length) {
                    tampilStatus('Data tidak tersedia', false);
                    return
                }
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
                        image.alt = item.attributes.nama.trim();
                        // Bukan lazy: foto album harus pasti tampil, tidak
                        // bergantung lazy-load (yall/native) yang bisa gagal.
                        image.loading = 'eager';
                        image.decoding = 'async';
                        card.appendChild(image);
                    }
                    const label = document.createElement('p');
                    label.className = 'galeri-label';
                    const nama = document.createElement('span');
                    nama.className = 'galeri-nama';
                    nama.textContent = item.attributes.nama.trim();
                    label.appendChild(nama);
                    if (!isDetail) {
                        // Jumlah foto album dari data anak album API.
                        const jumlahFoto = (item.attributes.children || []).length;
                        const jumlah = document.createElement('span');
                        jumlah.className = 'galeri-jumlah';
                        jumlah.textContent = jumlahFoto + ' foto';
                        label.appendChild(jumlah);
                    }
                    card.appendChild(label);
                    galeriList.appendChild(card);
                });
            }

            $('.pagination').on('click', '.btn-page', function() {
                var page = $(this).data('page');
                loadGaleri(page);
            });
            loadGaleri(1);
        });
    </script>
@endpush
