@extends('theme::layouts.full-content')
@include('theme::commons.asset_peta')

@section('content')
    <div class="single_category wow fadeInDown">
        <h2> <span class="bold_line"><span></span></span> <span class="solid_line"></span> <span class="title_text">Lapak UMKM</span></h2>
        <p class="subjudul-lapak" id="subjudul-lapak">Produk UMKM warga Desa Sukasetia.</p>
    </div>

    <div class="box box-primary">
        <div class="box-body">
            <form id="form-cari" class="form-inline text-center">
                <div class="row">
                    <div class="col-sm-12">
                        <select class="form-control select2" id="id_kategori" name="id_kategori" aria-label="Kategori produk">
                            <option selected value="">Semua Kategori</option>
                        </select>
                        <input type="text" id="search" name="search" maxlength="50" class="form-control" placeholder="Cari Produk" aria-label="Cari produk">
                        <button type="button" id="btn-cari" class="btn btn-primary">Cari</button>
                        <button type="button" id="btn-semua" class="btn btn-success" style="display: none;">Tampil Semua</button>
                    </div>
                </div>
            </form>
        </div>
        <br />

        <div class="row" id="produk-list" aria-live="polite">
        </div>
    </div>

    @include('theme::commons.pagination')

    {{-- Overlay foto produk: klik foto tampil timbul di halaman yang sama,
         tidak pindah tab. Ditutup tombol X, klik latar, atau Esc.
         Kelas galeri-overlay dipakai ulang agar gayanya sama persis. --}}
    <div id="lapak-overlay" class="galeri-overlay" hidden role="dialog" aria-modal="true" aria-label="Foto produk">
        <button type="button" id="lapak-overlay-tutup" class="galeri-overlay-tombol galeri-overlay-tutup"
            aria-label="Tutup foto"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        <button type="button" id="lapak-overlay-sebelumnya" class="galeri-overlay-tombol galeri-overlay-sebelumnya"
            aria-label="Foto sebelumnya"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15.25 5L8.75 12l6.5 7"/></svg></button>
        <figure class="galeri-overlay-isi">
            <img id="lapak-overlay-gambar" alt="">
            <figcaption class="galeri-overlay-keterangan">
                <span id="lapak-overlay-judul"></span>
                <span id="lapak-overlay-posisi"></span>
            </figcaption>
        </figure>
        <button type="button" id="lapak-overlay-sesudahnya" class="galeri-overlay-tombol galeri-overlay-sesudahnya"
            aria-label="Foto sesudahnya"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M8.75 5l6.5 7-6.5 7"/></svg></button>
    </div>

    <div class='modal fade' id="modalLokasi" tabindex='-1' role='dialog' aria-labelledby='myModalLabel' aria-hidden='true'>
        <div class='modal-dialog'>
            <div class='modal-content'>
                <div class='modal-header'>
                    <button type='button' class='close' data-dismiss='modal' aria-hidden='true'>&times;</button>
                    <h4 class='modal-title'></h4>
                </div>
                <div class="modal-body">
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            var apiKategori = '{{ route('api.lapak.kategori') }}';
            $.get(apiKategori, function(data) {
                var kategori = data.data;
                var select = $('#id_kategori');
                kategori.forEach(function(item) {
                    var opsi = document.createElement('option');
                    opsi.value = item.id;
                    opsi.textContent = item.attributes.kategori;
                    select.append(opsi);
                });
            });

            // Overlay foto produk, pola sama dengan overlay Galeri.
            var overlay = document.getElementById('lapak-overlay');
            var overlayGambar = document.getElementById('lapak-overlay-gambar');
            var overlayJudul = document.getElementById('lapak-overlay-judul');
            var overlayPosisi = document.getElementById('lapak-overlay-posisi');
            var tombolTutup = document.getElementById('lapak-overlay-tutup');
            var tombolSebelumnya = document.getElementById('lapak-overlay-sebelumnya');
            var tombolSesudahnya = document.getElementById('lapak-overlay-sesudahnya');
            var fotoProduk = [];
            var namaProdukOverlay = '';
            var indeksFoto = 0;
            var pemicuFoto = null;
            var gulirTerkunci = '';
            var posisiGulir = 0;

            function tampilFoto() {
                if (!fotoProduk.length) return;
                overlayGambar.src = fotoProduk[indeksFoto];
                overlayGambar.alt = 'Foto ' + namaProdukOverlay;
                overlayJudul.textContent = namaProdukOverlay;
                overlayPosisi.textContent = fotoProduk.length > 1
                    ? 'Foto ' + (indeksFoto + 1) + ' dari ' + fotoProduk.length : '';
                var banyak = fotoProduk.length > 1;
                tombolSebelumnya.hidden = !banyak;
                tombolSesudahnya.hidden = !banyak;
            }

            function geserFoto(delta) {
                if (fotoProduk.length < 2) return;
                indeksFoto = (indeksFoto + delta + fotoProduk.length) % fotoProduk.length;
                tampilFoto();
            }

            function bukaOverlay(foto, nama, indeks, pemicu) {
                if (!foto.length) return;
                fotoProduk = foto;
                namaProdukOverlay = nama;
                indeksFoto = indeks || 0;
                pemicuFoto = pemicu || null;
                tampilFoto();
                overlay.hidden = false;
                gulirTerkunci = document.body.style.overflow;
                posisiGulir = window.scrollY;
                document.documentElement.classList.add('overlay-foto-terbuka');
                document.body.classList.add('overlay-foto-terbuka');
                document.body.style.overflow = 'hidden';
                tombolTutup.focus();
            }

            function tutupOverlay() {
                if (overlay.hidden) return;
                overlay.hidden = true;
                overlayGambar.removeAttribute('src');
                document.documentElement.classList.remove('overlay-foto-terbuka');
                document.body.classList.remove('overlay-foto-terbuka');
                document.body.style.overflow = gulirTerkunci;
                if (window.scrollY !== posisiGulir) window.scrollTo(0, posisiGulir);
                if (pemicuFoto) pemicuFoto.focus({ preventScroll: true });
                pemicuFoto = null;
            }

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
                    var tombol = [tombolTutup, tombolSebelumnya, tombolSesudahnya]
                        .filter(function(t) { return !t.hidden; });
                    var kini = tombol.indexOf(document.activeElement);
                    e.preventDefault();
                    var berikut = e.shiftKey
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
            var sentuhAwalX = null;
            overlay.addEventListener('touchstart', function(e) {
                sentuhAwalX = e.changedTouches[0].clientX;
            }, { passive: true });
            overlay.addEventListener('touchend', function(e) {
                if (sentuhAwalX === null) return;
                var geser = e.changedTouches[0].clientX - sentuhAwalX;
                sentuhAwalX = null;
                if (Math.abs(geser) > 40) geserFoto(geser < 0 ? 1 : -1);
            }, { passive: true });

            function buatEl(tag, kelas, teks) {
                var el = document.createElement(tag);
                if (kelas) el.className = kelas;
                if (teks !== undefined && teks !== null) el.textContent = teks;
                return el;
            }

            function fotoAsli(fotoList) {
                // Placeholder bawaan OpenSID bukan foto produk, tetapi
                // SEMUA URL foto asli ikut memuat parameter
                // default=images/404-image-not-found.jpg sebagai cadangan.
                // Jadi yang diperiksa hanya parameter path-nya: produk
                // belum berfoto bila path-nya sendiri berkas 404 itu.
                return (fotoList || []).filter(function(f) {
                    if (!f) return false;
                    var cocok = /[?&]path=([^&]+)/.exec(f);
                    var berkas = cocok ? decodeURIComponent(cocok[1]) : f;
                    return berkas.indexOf('404-image-not-found') === -1;
                });
            }

            function placeholderFoto() {
                var kosong = buatEl('div', 'lapak-foto-kosong');
                var ikon = buatEl('i', 'fa fa-image');
                ikon.setAttribute('aria-hidden', 'true');
                kosong.appendChild(ikon);
                kosong.appendChild(buatEl('span', null, 'Foto menyusul'));
                return kosong;
            }

            // Lokasi dinamis dari data pelapak panel admin, bukan hardcode
            // produk. Tombol mati berlabel menyusul bila koordinat tidak
            // valid, nama pelapak masih penanda draf "menyusul", atau
            // telepon masih kosong DAN titiknya persis koordinat kantor
            // desa dari config (titik placeholder bawaan draf). Penjual
            // asli yang nama + teleponnya terisi tetap aktif walau
            // titiknya persis/dekat kantor desa, dan penjual asli tanpa
            // telepon tetap aktif bila titiknya bukan titik kantor.
            // Begitu operator mengisi pelapak sebenarnya, tombol aktif
            // sendiri tanpa edit tema.
            function lokasiPelapakSiap(pelapak, namaPelapak) {
                var lat = parseFloat(pelapak.lat);
                var lng = parseFloat(pelapak.lng);
                if (!isFinite(lat) || !isFinite(lng)
                    || lat < -90 || lat > 90 || lng < -180 || lng > 180
                    || (lat === 0 && lng === 0)) {
                    return false;
                }
                if (/menyusul/i.test(namaPelapak || '')) return false;
                var telepon = String(pelapak.telepon
                    || (pelapak.penduduk && pelapak.penduduk.telepon) || '').trim();
                var cfg = window.config || {};
                var latKantor = parseFloat(cfg.lat);
                var lngKantor = parseFloat(cfg.lng);
                var titikKantor = isFinite(latKantor) && isFinite(lngKantor)
                    && Math.abs(lat - latKantor) < 0.0000001
                    && Math.abs(lng - lngKantor) < 0.0000001;
                if (!telepon && titikKantor) return false;
                return true;
            }

            function kartuProduk(item) {
                var a = item.attributes;
                var foto = fotoAsli(a.foto);
                var kolom = buatEl('div', 'lapak-kolom');
                var kartu = buatEl('div', 'card lapak-kartu');

                // Foto rasio seragam 4:3, klik membuka overlay.
                var bungkusFoto = buatEl('div', 'lapak-foto');
                if (foto.length) {
                    var slider = buatEl('div', 'slick_slider lapak-slider');
                    foto.forEach(function(src, i) {
                        var slide = buatEl('div', 'item');
                        var tombolFoto = buatEl('button', 'lapak-foto-tombol');
                        tombolFoto.type = 'button';
                        tombolFoto.setAttribute('aria-label', 'Lihat foto ' + a.nama);
                        var img = buatEl('img', 'lapak-foto-gambar');
                        img.loading = 'lazy';
                        img.alt = 'Foto ' + a.nama;
                        img.addEventListener('error', function() {
                            // Foto gagal dimuat: tampilkan placeholder rapi,
                            // bukan kotak kosong.
                            if (foto.length === 1) {
                                bungkusFoto.textContent = '';
                                bungkusFoto.appendChild(placeholderFoto());
                            } else {
                                tombolFoto.textContent = '';
                                tombolFoto.appendChild(placeholderFoto());
                            }
                        });
                        img.src = src;
                        tombolFoto.appendChild(img);
                        tombolFoto.addEventListener('click', function() {
                            bukaOverlay(foto, a.nama, i, tombolFoto);
                        });
                        slide.appendChild(tombolFoto);
                        slider.appendChild(slide);
                    });
                    bungkusFoto.appendChild(slider);
                } else {
                    bungkusFoto.appendChild(placeholderFoto());
                }
                kartu.appendChild(bungkusFoto);

                var isi = buatEl('div', 'card-body lapak-isi');
                if (a.kategori && a.kategori.kategori) {
                    isi.appendChild(buatEl('span', 'lapak-chip', a.kategori.kategori));
                }
                isi.appendChild(buatEl('h4', 'lapak-nama', a.nama));

                // Harga draf bisa null; coret hanya bila diskon asli
                // (0 < harga_diskon < harga), bukan harga yang sama.
                var hargaNilai = Number(a.harga);
                var diskonNilai = Number(a.harga_diskon);
                var adaHarga = a.harga !== null && a.harga !== '' && hargaNilai > 0;
                var adaDiskon = adaHarga && diskonNilai > 0 && diskonNilai < hargaNilai;
                var hargaEl = buatEl('h6', 'lapak-harga');
                if (adaHarga) {
                    hargaEl.appendChild(document.createTextNode(
                        formatRupiah(adaDiskon ? diskonNilai : hargaNilai, 'Rp ')));
                    if (adaDiskon) {
                        var coret = buatEl('small', 'lapak-harga-coret',
                            formatRupiah(hargaNilai, 'Rp '));
                        hargaEl.appendChild(document.createTextNode(' '));
                        hargaEl.appendChild(coret);
                    }
                    if (a.satuan) {
                        hargaEl.appendChild(buatEl('span', 'lapak-satuan', ' / ' + a.satuan));
                    }
                } else {
                    hargaEl.textContent = 'Harga menyusul';
                }
                isi.appendChild(hargaEl);

                var teksDeskripsi = (a.deskripsi || '').trim();
                if (teksDeskripsi) {
                    var deskripsi = buatEl('p', 'card-text lapak-deskripsi');
                    deskripsi.appendChild(buatEl('b', null, 'Deskripsi:'));
                    deskripsi.appendChild(document.createElement('br'));
                    deskripsi.appendChild(document.createTextNode(teksDeskripsi));
                    isi.appendChild(deskripsi);
                }

                var kaki = buatEl('div', 'lapak-kaki');
                var grup = buatEl('div', 'btn-group lapak-aksi');
                if (a.pesan_wa) {
                    var beli = buatEl('a', 'btn btn-sm btn-success');
                    beli.href = a.pesan_wa;
                    beli.rel = 'noopener noreferrer';
                    beli.target = '_blank';
                    beli.title = 'WhatsApp';
                    var ikonWa = buatEl('i', 'fa fa-whatsapp');
                    ikonWa.setAttribute('aria-hidden', 'true');
                    beli.appendChild(ikonWa);
                    beli.appendChild(document.createTextNode(' Beli'));
                    grup.appendChild(beli);
                } else {
                    var waMati = buatEl('button', 'btn btn-sm btn-default');
                    waMati.type = 'button';
                    waMati.disabled = true;
                    waMati.title = 'Nomor WhatsApp penjual menyusul';
                    var ikonWaMati = buatEl('i', 'fa fa-whatsapp');
                    ikonWaMati.setAttribute('aria-hidden', 'true');
                    waMati.appendChild(ikonWaMati);
                    waMati.appendChild(document.createTextNode(' WA menyusul'));
                    grup.appendChild(waMati);
                }
                var pelapak = a.pelapak || {};
                var namaPelapak = (pelapak.penduduk && pelapak.penduduk.nama) || 'Admin';
                var ikonPeta = buatEl('i', 'fa fa-map');
                ikonPeta.setAttribute('aria-hidden', 'true');
                if (lokasiPelapakSiap(pelapak, namaPelapak)) {
                    var lokasi = buatEl('button', 'btn btn-sm btn-primary lokasi-pelapak');
                    lokasi.type = 'button';
                    lokasi.setAttribute('data-toggle', 'modal');
                    lokasi.setAttribute('data-target', '#modalLokasi');
                    lokasi.title = 'Lokasi ' + namaPelapak;
                    lokasi.setAttribute('data-lat', pelapak.lat);
                    lokasi.setAttribute('data-lng', pelapak.lng);
                    lokasi.setAttribute('data-zoom', pelapak.zoom);
                    lokasi.setAttribute('data-title', 'Lokasi ' + namaPelapak);
                    lokasi.setAttribute('data-nama', namaPelapak);
                    lokasi.setAttribute('data-alamat', pelapak.alamat
                        || (pelapak.penduduk && pelapak.penduduk.alamat) || '');
                    lokasi.appendChild(ikonPeta);
                    lokasi.appendChild(document.createTextNode(' Lokasi'));
                    grup.appendChild(lokasi);
                } else {
                    // Data penjual/titik asli belum masuk: jujur menyusul,
                    // sejajar WA menyusul, tidak membuka peta kantor desa.
                    var lokasiMati = buatEl('button',
                        'btn btn-sm btn-default lokasi-menyusul');
                    lokasiMati.type = 'button';
                    lokasiMati.disabled = true;
                    lokasiMati.title = 'Lokasi penjual menyusul';
                    lokasiMati.appendChild(ikonPeta);
                    lokasiMati.appendChild(document.createTextNode(' Lokasi menyusul'));
                    grup.appendChild(lokasiMati);
                }
                kaki.appendChild(grup);

                var penjual = buatEl('small', 'text-muted lapak-pelapak');
                var tebal = buatEl('b');
                var ikonUser = buatEl('i', 'fa fa-user');
                ikonUser.setAttribute('aria-hidden', 'true');
                tebal.appendChild(ikonUser);
                tebal.appendChild(document.createTextNode(' ' + namaPelapak));
                penjual.appendChild(tebal);
                kaki.appendChild(penjual);
                isi.appendChild(kaki);

                kartu.appendChild(isi);
                kolom.appendChild(kartu);
                return kolom;
            }

            function tampilPesanProduk(pesan) {
                var daftar = document.getElementById('produk-list');
                daftar.textContent = '';
                var p = buatEl('p', 'text-center lapak-pesan', pesan);
                daftar.appendChild(p);
            }

            function loadProduk(params) {
                params = params || {};
                var apiProduk = '{{ route('api.lapak.produk') }}';
                $('#pagination-container').hide();
                tampilPesanProduk('Memuat produk…');

                $.get(apiProduk, params, function(data) {
                    var produk = data.data;
                    var daftar = document.getElementById('produk-list');
                    var total = data.meta && data.meta.pagination
                        ? data.meta.pagination.total : produk.length;
                    var subjudul = document.getElementById('subjudul-lapak');
                    if (subjudul) {
                        subjudul.textContent = 'Produk UMKM warga Desa Sukasetia · '
                            + total + ' produk';
                    }
                    daftar.textContent = '';
                    if (!produk.length) {
                        tampilPesanProduk('Tidak ada produk yang ditemukan.');
                        return;
                    }
                    produk.forEach(function(item) {
                        daftar.appendChild(kartuProduk(item));
                    });

                    // Slider hanya untuk produk berfoto lebih dari satu,
                    // diinisialisasi sekali, tanpa autoplay.
                    $('.lapak-slider').each(function() {
                        var slider = $(this);
                        if (slider.children().length > 1
                            && !slider.hasClass('slick-initialized')) {
                            slider.slick({
                                slidesToShow: 1,
                                slidesToScroll: 1,
                                arrows: true,
                                prevArrow: '<button type="button" class="slick-prev" aria-label="Foto sebelumnya"><i class="fa fa-chevron-left"></i></button>',
                                nextArrow: '<button type="button" class="slick-next" aria-label="Foto sesudahnya"><i class="fa fa-chevron-right"></i></button>',
                                dots: true,
                                infinite: true,
                                autoplay: false,
                                responsive: [{
                                    breakpoint: 768,
                                    settings: { slidesToShow: 1, arrows: false }
                                }]
                            });
                        }
                    });

                    initPagination(data);
                }).fail(function() {
                    tampilPesanProduk('Produk belum dapat dimuat. Periksa koneksi Anda, lalu coba lagi.');
                });
            }

            $('#btn-cari').on('click', function() {
                var params = {};
                var kategori = $('#id_kategori').val();
                var search = $('#search').val();
                if (kategori) params['filter[id_produk_kategori]'] = kategori;
                if (search) params['filter[search]'] = search;
                loadProduk(params);
                $('#btn-semua').show();
            });

            $('.pagination').on('click', '.btn-page', function() {
                var params = {};
                var kategori = $('#id_kategori').val();
                var search = $('#search').val();
                if (kategori) params['filter[id_produk_kategori]'] = kategori;
                if (search) params['filter[search]'] = search;
                params['page[number]'] = $(this).data('page');
                loadProduk(params);
            });

            $('#btn-semua').on('click', function() {
                loadProduk();
                $('#btn-semua').hide();
                $('#search').val('');
                $('#id_kategori').val('');
            });

            $('#search').keypress(function(e) {
                if (e.which == 13) {
                    e.preventDefault();
                    $('#btn-cari').trigger('click');
                }
            });

            loadProduk();

            $('#modalLokasi').on('shown.bs.modal', function(event) {
                const link = $(event.relatedTarget);
                const modal = $(this);
                const lat = parseFloat(link.data('lat'));
                const lng = parseFloat(link.data('lng'));
                const posisi = [lat, lng];
                const zoom = parseInt(link.data('zoom'), 10) || 15;
                const nama = link.data('nama') || '';
                const alamat = link.data('alamat') || '';

                modal.find('.modal-title').text(link.data('title') || 'Lokasi');

                // Isi modal dibangun lewat DOM, tanpa string HTML.
                const badan = modal.find('.modal-body').get(0);
                badan.textContent = '';
                const petaEl = document.createElement('div');
                petaEl.id = 'map';
                petaEl.className = 'lapak-peta-lokasi';
                badan.appendChild(petaEl);
                if (alamat) {
                    const alamatEl = document.createElement('p');
                    alamatEl.className = 'lapak-alamat-lokasi';
                    alamatEl.textContent = alamat;
                    badan.appendChild(alamatEl);
                }
                const arah = document.createElement('a');
                arah.className = 'btn btn-success lapak-arah-lokasi';
                arah.href = 'https://www.google.com/maps/dir/?api=1&destination='
                    + encodeURIComponent(lat + ',' + lng);
                arah.target = '_blank';
                arah.rel = 'noopener noreferrer';
                const ikonArah = document.createElement('i');
                ikonArah.className = 'fa fa-location-arrow';
                ikonArah.setAttribute('aria-hidden', 'true');
                arah.appendChild(ikonArah);
                arah.appendChild(document.createTextNode(' Petunjuk arah'));
                badan.appendChild(arah);

                const mapOptions = {
                    maxZoom: setting.max_zoom_peta,
                    minZoom: setting.min_zoom_peta
                };

                if (window.pelapak) {
                    window.pelapak.remove();
                }

                window.pelapak = L.map('map', mapOptions).setView(posisi, zoom);
                getBaseLayers(window.pelapak, setting.mapbox_key, setting.jenis_peta);

                const markerIcon = L.icon({
                    iconUrl: setting.icon_lapak_peta
                });

                const popup = document.createElement('div');
                const popupNama = document.createElement('b');
                popupNama.textContent = nama;
                popup.appendChild(popupNama);
                if (alamat) {
                    popup.appendChild(document.createElement('br'));
                    popup.appendChild(document.createTextNode(alamat));
                }

                L.marker(posisi, {
                    icon: markerIcon
                }).addTo(window.pelapak).bindPopup(popup);

                L.control.scale().addTo(window.pelapak);

                window.pelapak.invalidateSize();
            });
        });
    </script>
@endpush
