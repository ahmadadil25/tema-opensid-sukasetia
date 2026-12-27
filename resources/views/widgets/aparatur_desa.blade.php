@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp

<!-- widget Aparatur Desa (kartu berjalan menyamping, loop mulus) -->
<div class="single_bottom_rightbar widget-aparatur">
    <h2 class="box-title">
        <i class="fa fa-user"></i>&ensp;{{ $judul_widget }}
    </h2>
    <ul class="daftar-aparatur" tabindex="0" aria-label="Daftar aparatur desa, geser menyamping untuk melihat semuanya">
        @foreach (collect($aparatur_desa['daftar_perangkat']) as $indeks => $data)
            @php
                $jabatan_tampil = str_replace('Kepala Wilayah', 'Kawil', $data['jabatan']);
                // $data['foto'] adalah thumbnail OpenSID (awalan web_, +-240px)
                // untuk kartu kecil. Overlay memakai berkas asli tanpa awalan
                // web_ agar tajam; thumbnail tetap jadi cadangan bila asli gagal.
                $foto_besar = str_replace('/web_', '/', $data['foto']);
            @endphp
            <li>
                <button type="button" class="aparatur-foto-tombol" data-indeks="{{ $indeks }}"
                    data-nama="{{ $data['nama'] }}" data-jabatan="{{ $data['jabatan'] }}"
                    data-foto="{{ $foto_besar }}" data-foto-cadangan="{{ $data['foto'] }}" aria-haspopup="dialog"
                    aria-label="Lihat foto {{ $data['nama'] }}, {{ $data['jabatan'] }}">
                    <img data-src="{{ $data['foto'] }}" src="{{ asset('images/img-loader.gif') }}" class="yall_lazy" alt="{{ $data['nama'] }}" loading="lazy" decoding="async">
                </button>
                <span><b title="{{ $data['nama'] }}">{{ $data['nama'] }}</b><small title="{{ $data['jabatan'] }}">{{ $jabatan_tampil }}</small></span>
            </li>
        @endforeach
    </ul>

    {{-- Overlay foto Aparatur: klik foto tampil timbul besar di halaman
         yang sama, nama + jabatan utuh, ditutup X / klik latar / Esc. --}}
    <div id="aparatur-overlay" class="galeri-overlay aparatur-overlay" hidden role="dialog" aria-modal="true" aria-label="Foto aparatur desa">
        <button type="button" id="aparatur-overlay-tutup" class="galeri-overlay-tombol galeri-overlay-tutup"
            aria-label="Tutup foto"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        <button type="button" id="aparatur-overlay-sebelumnya" class="galeri-overlay-tombol galeri-overlay-sebelumnya"
            aria-label="Aparatur sebelumnya"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15.25 5L8.75 12l6.5 7"/></svg></button>
        <figure class="galeri-overlay-isi">
            <img id="aparatur-overlay-gambar" alt="">
            <div id="aparatur-overlay-placeholder" class="aparatur-overlay-placeholder" hidden>Foto menyusul</div>
            <figcaption class="galeri-overlay-keterangan">
                <span id="aparatur-overlay-nama"></span>
                <span id="aparatur-overlay-jabatan" class="aparatur-overlay-jabatan"></span>
                <span id="aparatur-overlay-posisi" class="aparatur-overlay-posisi"></span>
            </figcaption>
        </figure>
        <button type="button" id="aparatur-overlay-sesudahnya" class="galeri-overlay-tombol galeri-overlay-sesudahnya"
            aria-label="Aparatur sesudahnya"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M8.75 5l6.5 7-6.5 7"/></svg></button>
    </div>
</div>
<script>
(function () {
    var daftar = document.currentScript.previousElementSibling.querySelector('.daftar-aparatur');
    if (!daftar || !daftar.children.length) return;
    // Gandakan kartu sekali agar loop menyamping mulus tanpa lompatan.
    var asli = Array.prototype.slice.call(daftar.children);
    var salinanPertama = null;
    (asli.length > 1 ? asli : []).forEach(function (li) {
        var salinan = li.cloneNode(true);
        salinan.setAttribute('aria-hidden', 'true');
        var tombolSalinan = salinan.querySelector('.aparatur-foto-tombol');
        if (tombolSalinan) tombolSalinan.tabIndex = -1;
        var img = salinan.querySelector('img');
        if (img && img.getAttribute('data-src')) {
            img.src = img.getAttribute('data-src');
            img.removeAttribute('data-src');
            img.classList.remove('yall_lazy');
            img.alt = '';
        }
        if (!salinanPertama) salinanPertama = salinan;
        daftar.appendChild(salinan);
    });
    var gerakMedia = window.matchMedia('(prefers-reduced-motion: reduce)');
    var berhenti = false, terlihat = true, sentuhSampai = 0, terakhir = null, overlayTerbuka = false;
    var aksesBerhenti = !!window.__aksesKurangiAnimasi || gerakMedia.matches;
    /* Sakelar Kurangi animasi dua arah: dinyalakan berhenti, dimatikan
       berjalan lagi tanpa muat ulang. prefers-reduced-motion sistem
       tetap menang selama menyala. */
    document.addEventListener('akses-animasi', function (e) {
        aksesBerhenti = !!(e.detail && e.detail.aktif) || gerakMedia.matches;
        terakhir = null;
        posisi = daftar.scrollLeft;
    });
    if (gerakMedia.addEventListener) {
        gerakMedia.addEventListener('change', function () {
            aksesBerhenti = !!window.__aksesKurangiAnimasi || gerakMedia.matches;
            terakhir = null;
            posisi = daftar.scrollLeft;
        });
    }
    /* Akumulator pecahan: tambahan <1px per frame hilang bila langsung
       ditambahkan ke scrollLeft yang dibulatkan browser. */
    var posisi = daftar.scrollLeft;
    function jeda() { berhenti = true; }
    function jalan() { berhenti = false; terakhir = null; posisi = daftar.scrollLeft; }
    daftar.addEventListener('mouseenter', jeda);
    daftar.addEventListener('mouseleave', jalan);
    daftar.addEventListener('focusin', jeda);
    daftar.addEventListener('focusout', jalan);
    daftar.addEventListener('touchstart', function () { sentuhSampai = Infinity; }, { passive: true });
    daftar.addEventListener('touchend', function () { sentuhSampai = Date.now() + 1800; }, { passive: true });
    daftar.addEventListener('pointerdown', function () { sentuhSampai = Infinity; });
    daftar.addEventListener('pointerup', function () { sentuhSampai = Date.now() + 1800; });
    daftar.addEventListener('scroll', function () {
        if (berhenti || Date.now() < sentuhSampai) posisi = daftar.scrollLeft;
    }, { passive: true });
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(function (entri) {
            terlihat = entri[0].isIntersecting;
            terakhir = null;
        }).observe(daftar);
    }
    function langkah(waktu) {
    
    requestAnimationFrame(langkah);
        if (aksesBerhenti || berhenti || overlayTerbuka || !terlihat || document.hidden || Date.now() < sentuhSampai) { terakhir = null; return; }
        if (terakhir === null) { terakhir = waktu; return; }
        var dt = Math.min(waktu - terakhir, 100);
        terakhir = waktu;
        posisi += dt * 0.028; // pelan: sekitar 28px per detik
        var jarakLoop = salinanPertama ? salinanPertama.offsetLeft - asli[0].offsetLeft : 0;
        if (jarakLoop > 0 && posisi >= jarakLoop) posisi -= jarakLoop;
        daftar.scrollLeft = posisi;
    }

    /* Overlay foto Aparatur: klik foto (termasuk salinan loop) membuka
       foto besar + nama + jabatan utuh; panah/geser/keyboard antar
       aparatur, tutup X/klik latar/Esc, fokus kembali ke foto pemicu.
       Deret menyamping berhenti selama overlay terbuka, lanjut sesudah
       ditutup. Halaman belakang terkunci, tombol melayang/bar bawah
       tertutup lewat kelas overlay-foto-terbuka yang sama dgn Galeri. */
    var overlay = document.getElementById('aparatur-overlay');
    var overlayGambar = document.getElementById('aparatur-overlay-gambar');
    var overlayPlaceholder = document.getElementById('aparatur-overlay-placeholder');
    var overlayNama = document.getElementById('aparatur-overlay-nama');
    var overlayJabatan = document.getElementById('aparatur-overlay-jabatan');
    var overlayPosisi = document.getElementById('aparatur-overlay-posisi');
    var tombolTutup = document.getElementById('aparatur-overlay-tutup');
    var tombolSebelumnya = document.getElementById('aparatur-overlay-sebelumnya');
    var tombolSesudahnya = document.getElementById('aparatur-overlay-sesudahnya');
    var dataAparatur = asli.map(function (li) {
        var t = li.querySelector('.aparatur-foto-tombol');
        return {
            nama: t ? (t.getAttribute('data-nama') || '') : '',
            jabatan: t ? (t.getAttribute('data-jabatan') || '') : '',
            foto: t ? (t.getAttribute('data-foto') || '').replace('/web_', '/') : '',
            fotoCadangan: t ? (t.getAttribute('data-foto-cadangan') || '') : ''
        };
    });
    var indeksAparatur = 0, pemicuFoto = null, gulirTerkunci = '', posisiGulir = 0;
    function tampilAparatur() {
        var data = dataAparatur[indeksAparatur];
        if (!data) return;
        overlayNama.textContent = data.nama;
        overlayJabatan.textContent = data.jabatan;
        overlayPosisi.textContent = dataAparatur.length > 1
            ? 'Aparatur ' + (indeksAparatur + 1) + ' dari ' + dataAparatur.length : '';
        var banyak = dataAparatur.length > 1;
        tombolSebelumnya.hidden = !banyak;
        tombolSesudahnya.hidden = !banyak;
        overlayGambar.onerror = function () {
            // Foto asli gagal dimuat: coba thumbnail kartu, baru placeholder.
            if (data.fotoCadangan && overlayGambar.src !== data.fotoCadangan) {
                overlayGambar.src = data.fotoCadangan;
                return;
            }
            overlayGambar.hidden = true;
            overlayPlaceholder.hidden = false;
        };
        if (data.foto) {
            overlayGambar.hidden = false;
            overlayPlaceholder.hidden = true;
            overlayGambar.alt = data.nama;
            overlayGambar.src = data.foto;
        } else {
            overlayGambar.hidden = true;
            overlayPlaceholder.hidden = false;
        }
    }
    function geserAparatur(delta) {
        if (dataAparatur.length < 2) return;
        indeksAparatur = (indeksAparatur + delta + dataAparatur.length) % dataAparatur.length;
        tampilAparatur();
    }
    function bukaOverlay(indeks, pemicu) {
        if (!dataAparatur.length) return;
        indeksAparatur = indeks;
        pemicuFoto = pemicu || null;
        tampilAparatur();
        overlay.hidden = false;
        overlayTerbuka = true;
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
        overlayTerbuka = false;
        overlayGambar.removeAttribute('src');
        document.documentElement.classList.remove('overlay-foto-terbuka');
        document.body.classList.remove('overlay-foto-terbuka');
        document.body.style.overflow = gulirTerkunci;
        if (window.scrollY !== posisiGulir) window.scrollTo(0, posisiGulir);
        terakhir = null;
        posisi = daftar.scrollLeft;
        if (pemicuFoto) pemicuFoto.focus({ preventScroll: true });
        pemicuFoto = null;
    }
    daftar.addEventListener('click', function (e) {
        var tombol = e.target.closest ? e.target.closest('.aparatur-foto-tombol') : null;
        if (!tombol) return;
        bukaOverlay(parseInt(tombol.getAttribute('data-indeks'), 10) || 0, tombol);
    });
    tombolTutup.addEventListener('click', tutupOverlay);
    tombolSebelumnya.addEventListener('click', function () { geserAparatur(-1); });
    tombolSesudahnya.addEventListener('click', function () { geserAparatur(1); });
    overlay.addEventListener('click', function (e) {
        if (e.target === overlay) tutupOverlay();
    });
    document.addEventListener('keydown', function (e) {
        if (overlay.hidden) return;
        if (['PageDown','PageUp','Home','End',' ','ArrowDown','ArrowUp'].indexOf(e.key) !== -1) e.preventDefault();
        else if (e.key === 'Escape') tutupOverlay();
        else if (e.key === 'ArrowLeft') geserAparatur(-1);
        else if (e.key === 'ArrowRight') geserAparatur(1);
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
        if (Math.abs(geser) > 40) geserAparatur(geser < 0 ? 1 : -1);
    }, { passive: true });
    requestAnimationFrame(langkah);
})();
</script>
