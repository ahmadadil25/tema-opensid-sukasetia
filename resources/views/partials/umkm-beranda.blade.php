{{-- Bagian UMKM beranda (keputusan Ahmad 21 Des 2026): etalase ringkas modul Lapak.
     Data dinamis dari API lapak yang sama dengan halaman /lapak. Ruang
     deretnya dicadangkan sejak awal (kerangka memuat) supaya isi di
     bawahnya tidak bergeser berarti saat produk termuat; bila API gagal
     atau kosong, bagian ini disembunyikan rapi. --}}
<section class="umkm-beranda" id="umkm-beranda" aria-label="UMKM Desa Sukasetia" aria-busy="true">
    <div class="umkm-beranda-kepala">
        <div>
            <h2><i class="fa fa-shopping-basket" aria-hidden="true"></i>&ensp;UMKM Desa Sukasetia</h2>
            <p class="subjudul-bagian">Produk warga Desa Sukasetia, dari kerajinan sampai makanan olahan.</p>
        </div>
    </div>
    <div class="umkm-beranda-deret">
        <div class="umkm-beranda-grid" id="umkm-beranda-grid" aria-label="Produk UMKM, geser untuk melihat lainnya">
            <div class="umkm-kartu umkm-kartu-kerangka" aria-hidden="true"><div class="umkm-kartu-foto-kosong"></div><div class="umkm-kartu-isi"><span class="umkm-kerangka-baris pendek"></span><span class="umkm-kerangka-baris"></span><span class="umkm-kerangka-baris pendek"></span></div></div>
            <div class="umkm-kartu umkm-kartu-kerangka" aria-hidden="true"><div class="umkm-kartu-foto-kosong"></div><div class="umkm-kartu-isi"><span class="umkm-kerangka-baris pendek"></span><span class="umkm-kerangka-baris"></span><span class="umkm-kerangka-baris pendek"></span></div></div>
            <div class="umkm-kartu umkm-kartu-kerangka" aria-hidden="true"><div class="umkm-kartu-foto-kosong"></div><div class="umkm-kartu-isi"><span class="umkm-kerangka-baris pendek"></span><span class="umkm-kerangka-baris"></span><span class="umkm-kerangka-baris pendek"></span></div></div>
        </div>
        <button type="button" class="umkm-panah umkm-panah-kiri" id="umkm-panah-kiri" aria-label="Geser produk UMKM ke kiri" disabled hidden>
            <i class="fa fa-chevron-left" aria-hidden="true"></i>
        </button>
        <button type="button" class="umkm-panah umkm-panah-kanan" id="umkm-panah-kanan" aria-label="Geser produk UMKM ke kanan" hidden>
            <i class="fa fa-chevron-right" aria-hidden="true"></i>
        </button>
    </div>
    <div class="umkm-beranda-kaki">
        <a class="umkm-beranda-tombol" href="{{ site_url('lapak') }}">Lihat Lapak UMKM</a>
    </div>
</section>
{{-- Overlay foto produk beranda: pola sama dengan Galeri/halaman Lapak,
     timbul di halaman yang sama, kunci scroll belakang, tombol melayang
     tertutup selama terbuka. --}}
<div id="umkm-overlay" class="galeri-overlay" hidden role="dialog" aria-modal="true" aria-label="Foto produk">
    <button type="button" id="umkm-overlay-tutup" class="galeri-overlay-tombol galeri-overlay-tutup"
        aria-label="Tutup foto"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
    <button type="button" id="umkm-overlay-sebelumnya" class="galeri-overlay-tombol galeri-overlay-sebelumnya"
        aria-label="Foto sebelumnya"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15.25 5L8.75 12l6.5 7"/></svg></button>
    <figure class="galeri-overlay-isi">
        <img id="umkm-overlay-gambar" alt="">
        <figcaption class="galeri-overlay-keterangan">
            <span id="umkm-overlay-judul"></span>
            <span id="umkm-overlay-posisi"></span>
        </figcaption>
    </figure>
    <button type="button" id="umkm-overlay-sesudahnya" class="galeri-overlay-tombol galeri-overlay-sesudahnya"
        aria-label="Foto sesudahnya"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M8.75 5l6.5 7-6.5 7"/></svg></button>
</div>
<script>
    (function () {
        var bagian = document.getElementById('umkm-beranda');
        var grid = document.getElementById('umkm-beranda-grid');
        var panahKiri = document.getElementById('umkm-panah-kiri');
        var panahKanan = document.getElementById('umkm-panah-kanan');
        if (!bagian || !grid) return;
        if (!window.fetch) { bagian.hidden = true; return; }

        // Panah hanya tampil bila kartu melebihi lebar yang terlihat;
        // redup/nonaktif di ujung awal dan akhir deret.
        function perbaruiPanah() {
            if (!panahKiri || !panahKanan) return;
            var maks = grid.scrollWidth - grid.clientWidth;
            panahKiri.hidden = panahKanan.hidden = maks <= 4;
            panahKiri.disabled = grid.scrollLeft <= 4;
            panahKanan.disabled = grid.scrollLeft >= maks - 4;
        }
        function geser(arah) {
            var kartu = grid.querySelector('.umkm-kartu');
            var langkah = kartu ? kartu.offsetWidth + 16 : grid.clientWidth;
            grid.scrollBy({ left: arah * langkah, behavior: 'smooth' });
        }
        if (panahKiri) panahKiri.addEventListener('click', function () { geser(-1); });
        if (panahKanan) panahKanan.addEventListener('click', function () { geser(1); });
        grid.addEventListener('scroll', perbaruiPanah, { passive: true });
        window.addEventListener('resize', perbaruiPanah);

        function teks(nilai) { return nilai == null ? '' : String(nilai); }

        // Overlay foto produk, pola sama dengan overlay Galeri/Lapak.
        var overlay = document.getElementById('umkm-overlay');
        var overlayGambar = document.getElementById('umkm-overlay-gambar');
        var overlayJudul = document.getElementById('umkm-overlay-judul');
        var overlayPosisi = document.getElementById('umkm-overlay-posisi');
        var tombolTutup = document.getElementById('umkm-overlay-tutup');
        var tombolSebelumnya = document.getElementById('umkm-overlay-sebelumnya');
        var tombolSesudahnya = document.getElementById('umkm-overlay-sesudahnya');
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
            if (!foto.length || !overlay) return;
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
            if (!overlay || overlay.hidden) return;
            overlay.hidden = true;
            overlayGambar.removeAttribute('src');
            document.documentElement.classList.remove('overlay-foto-terbuka');
            document.body.classList.remove('overlay-foto-terbuka');
            document.body.style.overflow = gulirTerkunci;
            if (window.scrollY !== posisiGulir) window.scrollTo(0, posisiGulir);
            if (pemicuFoto) pemicuFoto.focus({ preventScroll: true });
            pemicuFoto = null;
        }
        if (overlay) {
            tombolTutup.addEventListener('click', tutupOverlay);
            tombolSebelumnya.addEventListener('click', function () { geserFoto(-1); });
            tombolSesudahnya.addEventListener('click', function () { geserFoto(1); });
            overlay.addEventListener('click', function (e) {
                if (e.target === overlay) tutupOverlay();
            });
            document.addEventListener('keydown', function (e) {
                if (overlay.hidden) return;
                if (['PageDown','PageUp','Home','End',' ','ArrowDown','ArrowUp'].indexOf(e.key) !== -1) e.preventDefault();
                else if (e.key === 'Escape') tutupOverlay();
                else if (e.key === 'ArrowLeft') geserFoto(-1);
                else if (e.key === 'ArrowRight') geserFoto(1);
                else if (e.key === 'Tab') {
                    var tombol = [tombolTutup, tombolSebelumnya, tombolSesudahnya]
                        .filter(function (t) { return !t.hidden; });
                    var kini = tombol.indexOf(document.activeElement);
                    e.preventDefault();
                    var berikut = e.shiftKey
                        ? (kini <= 0 ? tombol.length - 1 : kini - 1)
                        : (kini === tombol.length - 1 ? 0 : kini + 1);
                    tombol[berikut].focus();
                }
            });
            overlay.addEventListener('wheel', function (e) {
                if (!e.target.closest('.galeri-overlay-keterangan')) e.preventDefault();
            }, { passive: false });
            overlay.addEventListener('touchmove', function (e) {
                if (!e.target.closest('.galeri-overlay-keterangan')) e.preventDefault();
            }, { passive: false });
            var sentuhAwalX = null;
            overlay.addEventListener('touchstart', function (e) {
                sentuhAwalX = e.changedTouches[0].clientX;
            }, { passive: true });
            overlay.addEventListener('touchend', function (e) {
                if (sentuhAwalX === null) return;
                var geser = e.changedTouches[0].clientX - sentuhAwalX;
                sentuhAwalX = null;
                if (Math.abs(geser) > 40) geserFoto(geser < 0 ? 1 : -1);
            }, { passive: true });
        }

        function fotoAsli(fotoList) {
            // Sama dengan halaman Lapak: semua URL foto asli ikut memuat
            // parameter default=images/404-image-not-found.jpg, jadi yang
            // diperiksa hanya parameter path-nya.
            return (fotoList || []).filter(function (f) {
                if (!f) return false;
                var cocok = /[?&]path=([^&]+)/.exec(f);
                var berkas = cocok ? decodeURIComponent(cocok[1]) : f;
                return berkas.indexOf('404-image-not-found') === -1;
            });
        }
        function placeholderFoto() {
            var kosong = document.createElement('div');
            kosong.className = 'umkm-kartu-foto-kosong';
            var ikon = document.createElement('i');
            ikon.className = 'fa fa-image';
            ikon.setAttribute('aria-hidden', 'true');
            kosong.appendChild(ikon);
            var label = document.createElement('span');
            label.textContent = 'Foto menyusul';
            kosong.appendChild(label);
            return kosong;
        }

        function buatKartu(item) {
            var a = item.attributes || {};
            var kartu = document.createElement('article');
            kartu.className = 'umkm-kartu';

            var foto = fotoAsli(a.foto);
            if (foto.length) {
                var tombolFoto = document.createElement('button');
                tombolFoto.type = 'button';
                tombolFoto.className = 'umkm-kartu-foto-tombol';
                tombolFoto.setAttribute('aria-label', 'Lihat foto ' + teks(a.nama));
                var img = document.createElement('img');
                img.alt = 'Foto ' + teks(a.nama);
                img.loading = 'lazy';
                img.decoding = 'async';
                img.className = 'umkm-kartu-foto';
                img.addEventListener('error', function () {
                    tombolFoto.replaceWith(placeholderFoto());
                });
                img.src = foto[0];
                tombolFoto.appendChild(img);
                tombolFoto.addEventListener('click', function () {
                    bukaOverlay(foto, teks(a.nama), 0, tombolFoto);
                });
                kartu.appendChild(tombolFoto);
            } else {
                kartu.appendChild(placeholderFoto());
            }

            var isi = document.createElement('div');
            isi.className = 'umkm-kartu-isi';

            // Slot kategori selalu ada (disembunyikan bila kosong) supaya
            // posisi nama/harga/pelapak sejajar antar kartu.
            var kat = document.createElement('span');
            if (a.kategori && a.kategori.kategori) {
                kat.className = 'umkm-kartu-kategori';
                kat.textContent = a.kategori.kategori;
                kat.title = a.kategori.kategori;
            } else {
                kat.className = 'umkm-kartu-kategori kosong';
                kat.textContent = 'Kategori';
                kat.setAttribute('aria-hidden', 'true');
            }
            isi.appendChild(kat);

            var judul = document.createElement('h3');
            judul.textContent = teks(a.nama);
            judul.title = teks(a.nama);
            isi.appendChild(judul);

            var hargaNilai = Number(a.harga);
            var diskonNilai = Number(a.harga_diskon);
            var harga = document.createElement('p');
            harga.className = 'umkm-kartu-harga';
            var adaHarga = a.harga !== null && a.harga !== '' && hargaNilai > 0;
            var adaDiskon = adaHarga && diskonNilai > 0 && diskonNilai < hargaNilai;
            if (adaHarga) {
                harga.appendChild(document.createTextNode(
                    'Rp ' + (adaDiskon ? diskonNilai : hargaNilai).toLocaleString('id-ID')));
                if (adaDiskon) {
                    var coret = document.createElement('small');
                    coret.className = 'umkm-kartu-harga-coret';
                    coret.textContent = 'Rp ' + hargaNilai.toLocaleString('id-ID');
                    harga.appendChild(document.createTextNode(' '));
                    harga.appendChild(coret);
                }
                if (a.satuan) {
                    var satuan = document.createElement('span');
                    satuan.className = 'umkm-kartu-satuan';
                    satuan.textContent = ' / ' + a.satuan;
                    harga.appendChild(satuan);
                }
            } else {
                harga.textContent = 'Harga menyusul';
            }
            isi.appendChild(harga);

            var penjual = a.pelapak && a.pelapak.penduduk ? teks(a.pelapak.penduduk.nama) : '';
            var p = document.createElement('p');
            if (penjual) {
                p.className = 'umkm-kartu-penjual';
                p.textContent = penjual;
                p.title = penjual;
            } else {
                p.className = 'umkm-kartu-penjual kosong';
                p.textContent = '\u00a0';
                p.setAttribute('aria-hidden', 'true');
            }
            isi.appendChild(p);

            if (a.pesan_wa) {
                var beli = document.createElement('a');
                beli.className = 'umkm-kartu-beli';
                beli.href = a.pesan_wa;
                beli.target = '_blank';
                beli.rel = 'noopener noreferrer';
                beli.textContent = 'Beli via WhatsApp';
                isi.appendChild(beli);
            } else {
                var wa = document.createElement('span');
                wa.className = 'umkm-kartu-beli nonaktif';
                wa.textContent = 'WA menyusul';
                isi.appendChild(wa);
            }

            kartu.appendChild(isi);
            return kartu;
        }

        // Geser dengan mouse (seret); sentuh/trackpad memakai scroll bawaan.
        var seret = null;
        grid.addEventListener('pointerdown', function (e) {
            if (e.pointerType !== 'mouse') return;
            seret = { x: e.clientX, kiri: grid.scrollLeft, gerak: false };
        });
        grid.addEventListener('pointermove', function (e) {
            if (!seret) return;
            var dx = e.clientX - seret.x;
            if (Math.abs(dx) > 4) seret.gerak = true;
            if (seret.gerak) grid.scrollLeft = seret.kiri - dx;
        });
        ['pointerup', 'pointercancel', 'pointerleave'].forEach(function (nama) {
            grid.addEventListener(nama, function () {
                if (seret && seret.gerak) {
                    grid.addEventListener('click', function cegah(e) {
                        e.preventDefault(); e.stopPropagation();
                        grid.removeEventListener('click', cegah, true);
                    }, true);
                }
                seret = null;
            });
        });

        fetch('{{ route('api.lapak.produk') }}', { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (data) {
                var produk = (data && data.data) ? data.data.slice(0, 10) : [];
                if (!produk.length) { bagian.hidden = true; return; }
                grid.textContent = '';
                produk.forEach(function (item) { grid.appendChild(buatKartu(item)); });
                bagian.setAttribute('aria-busy', 'false');
                perbaruiPanah();
            })
            .catch(function () {
                // API gagal: bagian disembunyikan rapi, beranda normal.
                bagian.hidden = true;
            });
    })();
</script>
