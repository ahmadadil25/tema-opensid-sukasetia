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

    {{-- Overlay foto album: klik foto tampil timbul di halaman yang sama,
         tidak pindah tab. Ditutup tombol X, klik latar, atau Esc. --}}
    <div id="galeri-overlay" class="galeri-overlay" hidden role="dialog" aria-modal="true" aria-label="Foto galeri">
        <button type="button" id="galeri-overlay-tutup" class="galeri-overlay-tombol galeri-overlay-tutup"
            aria-label="Tutup foto"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        <button type="button" id="galeri-overlay-sebelumnya" class="galeri-overlay-tombol galeri-overlay-sebelumnya"
            aria-label="Foto sebelumnya"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15.25 5L8.75 12l6.5 7"/></svg></button>
        <figure class="galeri-overlay-isi">
            <img id="galeri-overlay-gambar" alt="">
            <figcaption class="galeri-overlay-keterangan">
                <span id="galeri-overlay-judul"></span>
                <span id="galeri-overlay-posisi"></span>
            </figcaption>
        </figure>
        <button type="button" id="galeri-overlay-sesudahnya" class="galeri-overlay-tombol galeri-overlay-sesudahnya"
            aria-label="Foto sesudahnya"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M8.75 5l6.5 7-6.5 7"/></svg></button>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            var parent = `{{ $parent }}`;
            var routeGaleri = `{{ ci_route('internal_api.galeri') }}`;
            let pageSizes = 6;
            let halamanTerakhir = 1;

            // Keterangan mengikuti nama album dari database; album yang
            // belum dikenal memakai keterangan umum. Jumlah album/foto
            // tetap ditambahkan otomatis dari meta API.
            const keteranganUmum = 'Dokumentasi foto kegiatan dan potensi Desa Sukasetia.';
            const keteranganAlbum = {
                'curug badak': 'Wisata air terjun Curug Badak, Desa Sukasetia.',
                'curug batu hanoman': 'Wisata alam Curug Batu Hanoman, Desa Sukasetia.',
                'hutan pinus': 'Kawasan hutan pinus Desa Sukasetia.',
                'struktur organisasi': 'Struktur organisasi perangkat Desa Sukasetia.',
                'kantor dan warga': 'Kantor desa dan kegiatan warga Desa Sukasetia.',
                'kegiatan warga': 'Dokumentasi kegiatan warga Desa Sukasetia.'
            };
            let keteranganTampil = keteranganUmum;
            let totalTampil = null;
            const renderSubjudul = function() {
                const subjudul = document.getElementById('subjudul-galeri');
                if (!subjudul) return;
                subjudul.textContent = totalTampil === null
                    ? keteranganTampil
                    : keteranganTampil.replace(/\.$/, '') + ' · ' + totalTampil
                        + (parent ? ' foto' : ' album');
            };

            if (parent) {
                routeGaleri = `{{ ci_route('internal_api.galeri') }}/${parent}`;
                pageSizes = 10;
                // Judul album tidak dikirim halaman detail; ambil dari daftar album.
                $.get(`{{ ci_route('internal_api.galeri') }}?page[size]=100`, function(data) {
                    const album = (data.data || []).find(item => String(item.id) === String(parent));
                    if (album) {
                        const namaAlbum = album.attributes.nama.trim();
                        document.getElementById('nama-album').textContent = ' — ' + namaAlbum;
                        const kunci = namaAlbum.toLowerCase().replace(/\s+/g, ' ');
                        keteranganTampil = kunci.startsWith('kkn kelompok 46')
                            ? 'Dokumentasi kegiatan KKN Kelompok 46 Universitas Siliwangi di Desa Sukasetia.'
                            : (keteranganAlbum[kunci] || keteranganUmum);
                        renderSubjudul();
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

            // Overlay foto album (detail): foto tampil timbul di halaman
            // yang sama, tidak pindah tab. Panah/geser untuk foto lain
            // di halaman album yang sedang tampil.
            const overlay = document.getElementById('galeri-overlay');
            const overlayGambar = document.getElementById('galeri-overlay-gambar');
            const overlayJudul = document.getElementById('galeri-overlay-judul');
            const overlayPosisi = document.getElementById('galeri-overlay-posisi');
            const tombolTutup = document.getElementById('galeri-overlay-tutup');
            const tombolSebelumnya = document.getElementById('galeri-overlay-sebelumnya');
            const tombolSesudahnya = document.getElementById('galeri-overlay-sesudahnya');
            let fotoAlbum = [];
            let indeksFoto = 0;
            let pemicuFoto = null;
            let gulirTerkunci = '';
            let posisiGulir = 0;

            const tampilFoto = function() {
                const foto = fotoAlbum[indeksFoto];
                if (!foto) return;
                overlayGambar.onerror = function() {
                    // Gambar asli gagal: pakai ukuran sedang dari API.
                    if (foto.cadangan && overlayGambar.src !== foto.cadangan) {
                        overlayGambar.src = foto.cadangan;
                    }
                };
                overlayGambar.src = foto.asli;
                overlayGambar.alt = foto.nama;
                const namaAlbum = (document.getElementById('nama-album') || {}).textContent || '';
                const album = namaAlbum.replace(/^\s*—\s*/, '').trim();
                overlayJudul.textContent = album && album !== foto.nama
                    ? foto.nama + ' — ' + album : foto.nama;
                overlayPosisi.textContent = fotoAlbum.length > 1
                    ? 'Foto ' + (indeksFoto + 1) + ' dari ' + fotoAlbum.length : '';
                const banyak = fotoAlbum.length > 1;
                tombolSebelumnya.hidden = !banyak;
                tombolSesudahnya.hidden = !banyak;
            };

            const geserFoto = function(delta) {
                if (fotoAlbum.length < 2) return;
                indeksFoto = (indeksFoto + delta + fotoAlbum.length) % fotoAlbum.length;
                tampilFoto();
            };

            const bukaOverlay = function(indeks, pemicu) {
                if (!fotoAlbum.length) return;
                indeksFoto = indeks;
                pemicuFoto = pemicu || null;
                tampilFoto();
                overlay.hidden = false;
                gulirTerkunci = document.body.style.overflow;
                posisiGulir = window.scrollY;
                document.documentElement.classList.add('overlay-foto-terbuka');
                document.body.classList.add('overlay-foto-terbuka');
                document.body.style.overflow = 'hidden';
                tombolTutup.focus();
            };

            const tutupOverlay = function() {
                if (overlay.hidden) return;
                overlay.hidden = true;
                overlayGambar.removeAttribute('src');
                document.documentElement.classList.remove('overlay-foto-terbuka');
                document.body.classList.remove('overlay-foto-terbuka');
                document.body.style.overflow = gulirTerkunci;
                if (window.scrollY !== posisiGulir) window.scrollTo(0, posisiGulir);
                if (pemicuFoto) pemicuFoto.focus({ preventScroll: true });
                pemicuFoto = null;
            };

            tombolTutup.addEventListener('click', tutupOverlay);
            tombolSebelumnya.addEventListener('click', function() { geserFoto(-1); });
            tombolSesudahnya.addEventListener('click', function() { geserFoto(1); });
            overlay.addEventListener('click', function(e) {
                if (e.target === overlay) tutupOverlay();
            });
            document.addEventListener('keydown', function(e) {
                if (overlay.hidden) return;
                if (['PageDown','PageUp','Home','End',' ','ArrowDown','ArrowUp'].indexOf(e.key) !== -1) e.preventDefault();
                else if (e.key === 'Escape') tutupOverlay();
                else if (e.key === 'ArrowLeft') geserFoto(-1);
                else if (e.key === 'ArrowRight') geserFoto(1);
                else if (e.key === 'Tab') {
                    // Fokus tetap di dalam overlay selama terbuka.
                    const tombol = [tombolTutup, tombolSebelumnya, tombolSesudahnya]
                        .filter(function(t) { return !t.hidden; });
                    const kini = tombol.indexOf(document.activeElement);
                    e.preventDefault();
                    const berikut = e.shiftKey
                        ? (kini <= 0 ? tombol.length - 1 : kini - 1)
                        : (kini === tombol.length - 1 ? 0 : kini + 1);
                    tombol[berikut].focus();
                }
            });
            overlay.addEventListener('wheel', function(e) {
                if (!e.target.closest('.galeri-overlay-keterangan')) e.preventDefault();
            }, { passive: false });
            overlay.addEventListener('touchmove', function(e) {
                if (!e.target.closest('.galeri-overlay-keterangan')) e.preventDefault();
            }, { passive: false });
            let sentuhAwalX = null;
            overlay.addEventListener('touchstart', function(e) {
                sentuhAwalX = e.changedTouches[0].clientX;
            }, { passive: true });
            overlay.addEventListener('touchend', function(e) {
                if (sentuhAwalX === null) return;
                const geser = e.changedTouches[0].clientX - sentuhAwalX;
                sentuhAwalX = null;
                if (Math.abs(geser) > 40) geserFoto(geser < 0 ? 1 : -1);
            }, { passive: true });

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
                if (total !== null) {
                    totalTampil = total;
                    renderSubjudul();
                }
                galeriList.textContent = '';
                if (!dataGaleri.data.length) {
                    tampilStatus('Data tidak tersedia', false);
                    return
                }
                // Daftar foto halaman ini untuk overlay (detail album saja).
                fotoAlbum = isDetail ? dataGaleri.data.map(item => ({
                    nama: item.attributes.nama.trim(),
                    asli: item.attributes.src_gambar
                        ? item.attributes.src_gambar.replace('/sedang_', '/')
                        : item.attributes.url_detail,
                    cadangan: item.attributes.src_gambar || ''
                })) : [];
                dataGaleri.data.forEach((item, indeks) => {
                    // Di dalam album, klik foto membuka overlay gambar
                    // ukuran asli di halaman yang sama (bukan tab baru).
                    // url_detail foto mengarah ke galeri/{id foto} yang kosong
                    // ("Data tidak tersedia"), jadi jangan dipakai di level detail.
                    const original = item.attributes.src_gambar
                        ? item.attributes.src_gambar.replace('/sedang_', '/')
                        : item.attributes.url_detail;
                    const card = document.createElement('a');
                    card.className = 'galeri-kartu';
                    card.href = isDetail ? original : item.attributes.url_detail;
                    if (isDetail) {
                        card.setAttribute('aria-haspopup', 'dialog');
                        card.setAttribute('aria-label',
                            'Lihat foto ' + item.attributes.nama.trim());
                        card.addEventListener('click', function(e) {
                            e.preventDefault();
                            bukaOverlay(indeks, card);
                        });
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
