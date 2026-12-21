{{-- Bagian UMKM beranda (keputusan Ahmad 21 Des 2026): etalase ringkas modul Lapak.
     Data dinamis dari API lapak yang sama dengan halaman /lapak; bagian ini
     disembunyikan sampai API mengembalikan produk aktif, jadi beranda tidak
     menampilkan bagian kosong bila lapak belum berdata. --}}
<section class="umkm-beranda" id="umkm-beranda" aria-label="UMKM Desa Sukasetia" hidden>
    <div class="umkm-beranda-kepala">
        <div>
            <h2><i class="fa fa-shopping-basket" aria-hidden="true"></i>&ensp;UMKM Desa Sukasetia</h2>
            <p class="subjudul-bagian">Produk warga Desa Sukasetia, dari kerajinan sampai makanan olahan.</p>
        </div>
        <div class="umkm-beranda-aksi">
            <div class="umkm-beranda-panah" id="umkm-beranda-panah" hidden>
                <button type="button" class="umkm-panah" id="umkm-panah-kiri" aria-label="Geser produk UMKM ke kiri" disabled>
                    <i class="fa fa-chevron-left" aria-hidden="true"></i>
                </button>
                <button type="button" class="umkm-panah" id="umkm-panah-kanan" aria-label="Geser produk UMKM ke kanan">
                    <i class="fa fa-chevron-right" aria-hidden="true"></i>
                </button>
            </div>
            <a class="umkm-beranda-tombol" href="{{ site_url('lapak') }}">Lihat Lapak UMKM</a>
        </div>
    </div>
    <div class="umkm-beranda-grid" id="umkm-beranda-grid" aria-label="Produk UMKM, geser untuk melihat lainnya"></div>
</section>
<script>
    (function () {
        var bagian = document.getElementById('umkm-beranda');
        var grid = document.getElementById('umkm-beranda-grid');
        var panah = document.getElementById('umkm-beranda-panah');
        var panahKiri = document.getElementById('umkm-panah-kiri');
        var panahKanan = document.getElementById('umkm-panah-kanan');
        if (!bagian || !grid || !window.fetch) return;

        // Panah hanya tampil bila kartu melebihi lebar yang terlihat;
        // redup/nonaktif di ujung awal dan akhir deret.
        function perbaruiPanah() {
            if (!panah) return;
            var maks = grid.scrollWidth - grid.clientWidth;
            panah.hidden = maks <= 4;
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

        function buatKartu(item) {
            var a = item.attributes || {};
            var kartu = document.createElement('article');
            kartu.className = 'umkm-kartu';

            var foto = (a.foto && a.foto[0]) ? a.foto[0] : '';
            if (foto) {
                var img = document.createElement('img');
                img.src = foto;
                img.alt = 'Foto ' + teks(a.nama);
                img.loading = 'lazy';
                img.decoding = 'async';
                img.className = 'umkm-kartu-foto';
                kartu.appendChild(img);
            }

            var isi = document.createElement('div');
            isi.className = 'umkm-kartu-isi';

            if (a.kategori && a.kategori.kategori) {
                var kat = document.createElement('span');
                kat.className = 'umkm-kartu-kategori';
                kat.textContent = a.kategori.kategori;
                isi.appendChild(kat);
            }

            var judul = document.createElement('h3');
            judul.textContent = teks(a.nama);
            isi.appendChild(judul);

            var hargaNilai = Number(a.harga);
            var diskonNilai = Number(a.harga_diskon);
            var harga = document.createElement('p');
            harga.className = 'umkm-kartu-harga';
            if (a.harga !== null && a.harga !== '' && hargaNilai > 0) {
                var nilai = diskonNilai > 0 ? diskonNilai : hargaNilai;
                harga.textContent = 'Rp ' + nilai.toLocaleString('id-ID') + (a.satuan ? ' / ' + a.satuan : '');
            } else {
                harga.textContent = 'Harga menyusul';
            }
            isi.appendChild(harga);

            var penjual = a.pelapak && a.pelapak.penduduk ? teks(a.pelapak.penduduk.nama) : '';
            if (penjual) {
                var p = document.createElement('p');
                p.className = 'umkm-kartu-penjual';
                p.textContent = penjual;
                isi.appendChild(p);
            }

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
                if (!produk.length) return;
                produk.forEach(function (item) { grid.appendChild(buatKartu(item)); });
                bagian.hidden = false;
                perbaruiPanah();
            })
            .catch(function () { /* API gagal: bagian tetap disembunyikan, beranda normal. */ });
    })();
</script>
