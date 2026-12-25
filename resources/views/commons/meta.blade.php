@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp
@php defined('THEME_VERSION') or define('THEME_VERSION', 'v2409.0.0') @endphp
@php defined('FOTO_TIDAK_TERSEDIA') or define('FOTO_TIDAK_TERSEDIA', theme_config('foto_tidak_tersedia') ? base_url(theme_config('foto_tidak_tersedia')) : asset('images/404-image-not-found.jpg')) @endphp
@php $desa_title =  ucwords(setting('sebutan_desa')) . ' '. $desa['nama_desa'] . ' '. ucwords(setting('sebutan_kecamatan')) . ' '. $desa['nama_kecamatan'] . ' '. ucwords(setting('sebutan_kabupaten')) . ' '. $desa['nama_kabupaten']; @endphp
@php
    /* Performa: asset peta/DataTables hanya dimuat di halaman yang memakainya.
       Penanda: segmen pertama URL + widget peta aktif di sidebar. Segmen tak
       dikenal tetap memuat keduanya (aman untuk halaman baru/inti). */
    $segmen = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
    $segmen = $segmen === '' ? '' : explode('/', $segmen)[0];
    if ($segmen === 'index.php') {
        $segmen = explode('/', trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/'))[1] ?? '';
    }
    $widget_peta = collect($widgetAktif ?? [])->contains(fn ($w) => in_array($w['isi'] ?? '', ['peta_lokasi_kantor', 'peta_wilayah_desa'], true));
    /* Sidebar kanan hanya di beranda (keputusan Ahmad 22 Des 2026 malam),
       jadi asset peta hanya untuk beranda (widget Lokasi Kantor) dan
       halaman yang petanya sendiri: peta, lapak, pembangunan. */
    $butuh_peta = in_array($segmen, ['peta', 'lapak', 'pembangunan'], true) || ($segmen === '' && $widget_peta);
    $butuh_mapbox = $butuh_peta && trim((string) setting('mapbox_key')) !== '';
    $tanpa_datatables = ['', 'artikel', 'pemerintah', 'galeri', 'pengaduan', 'sotk', 'peta', 'lapak', 'pembangunan', 'sdgs', 'idm', 'kesehatan', 'wilayah', 'dpt'];
    $butuh_datatables = !in_array($segmen, $tanpa_datatables, true);
@endphp

<script>
    /* Mode terang sebagai default; preferensi valid di localStorage tetap diprioritaskan. */
    (function () {
        var t = null;
        try { t = localStorage.getItem('tema-sukasetia'); } catch (e) {}
        if (t !== 'terang' && t !== 'gelap') {
            t = 'terang';
        }
        document.documentElement.setAttribute('data-tema', t);
    })();
</script>
<script>
    /* Aksesibilitas: pilihan warga dibaca sebelum CSS/animasi halaman
       berjalan, agar ukuran teks, kontras, dan pengurangan animasi
       langsung berlaku tanpa kedip. Panelnya di partials/aksesibilitas. */
    (function () {
        var root = document.documentElement;
        var a = {};
        try { a = JSON.parse(localStorage.getItem('aksesibilitas-sukasetia') || '{}'); } catch (e) {}
        root.setAttribute('data-akses-teks', [100, 115, 130].indexOf(a.teks) >= 0 ? String(a.teks) : '100');
        if (a.kontras === true) root.classList.add('akses-kontras');
        if (a.animasi === true) root.classList.add('akses-animasi');
        if (a.tautan === true) root.classList.add('akses-tautan');
        if (a.lega === true) root.classList.add('akses-lega');
        window.__aksesKurangiAnimasi = a.animasi === true;
    })();
</script>
<meta http-equiv="encoding" content="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name='viewport' content='width=device-width, initial-scale=1' />
<meta name='google' content='notranslate' />
<meta name='theme' content='Natra' />
<meta name='designer' content='Ariandi Ryan Kahfi, S.Pd.' />
<meta name='theme:designer' content='Ariandi Ryan Kahfi, S.Pd.' />
<meta name='theme:version' content='{{ THEME_VERSION }}' />
<meta name="keywords" content="{{ setting('website_title') . ' ' . $desa_title }}" />
<meta property="og:site_name" content="{{ $desa_title }}" />
<meta property="og:type" content="article" />
<meta property="fb:app_id" content="147912828718">
<title>
    @if ($single_artikel['judul'] == '')
        {{ setting('website_title') . ' ' . $desa_title }}
    @else
        {{ $single_artikel['judul'] . ' - ' . ucwords(setting('sebutan_desa')) . ' ' . $desa['nama_desa'] }}
    @endif
</title>

<link rel="shortcut icon" href="{{ favico_desa() }}" />
<link rel="stylesheet" href="{{ theme_asset('css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ theme_asset('css/font-awesome.min.css') }}">
<link rel="stylesheet" href="{{ theme_asset('css/animate.css') }}">
<link rel="stylesheet" href="{{ theme_asset('css/slick.css') }}">
<link rel="stylesheet" href="{{ theme_asset('css/theme.min.css') }}">
<link rel="stylesheet" href="{{ theme_asset('css/style.min.css') }}">
<link rel='stylesheet' href="{{ asset('css/font-awesome.min.css') }}" />
@if ($butuh_peta)
<link rel="stylesheet" href="{{ asset('css/leaflet.css') }}" />
@endif
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.css" />
@if ($butuh_mapbox)
<link rel="stylesheet" href="{{ asset('css/mapbox-gl.css') }}" />
@endif
@if ($butuh_peta)
<link rel="stylesheet" href="{{ asset('css/peta.css') }}">
@endif
@if ($butuh_datatables)
<link rel="stylesheet" href="{{ asset('bootstrap/css/dataTables.bootstrap.min.css') }}">
@endif
<link rel="stylesheet" href="{{ theme_asset('css/custom.css') }}">
@stack('styles')
@if (isset($single_artikel))
    <meta property="og:title" content="{{ htmlspecialchars($single_artikel['judul']) }}" />
    <meta property="og:url" content="{{ current_url() }}" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:image" content="{{ site_url('og-image/' . $single_artikel['gambar']) }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:description" content="{{ potong_teks($single_artikel['isi'], 300) }} ..." />
@else
    <meta property="og:title" content="{{ $desa_title }}" />
    <meta property="og:url" content="{{ site_url() }}" />
    <meta property="og:description" content="{{ setting('website_title') . ' ' . $desa_title }}" />
@endif
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ if (window.scrollY == 0) window.scrollTo(0,1); } </script>
<script language='javascript' src="{{ asset('front/js/jquery.min.js') }}"></script>
<script language='javascript' src="{{ asset('front/js/jquery.cycle2.min.js') }}"></script>
<script language='javascript' src="{{ asset('front/js/jquery.cycle2.carousel.js') }}"></script>
<script src="{{ theme_asset('js/bootstrap.min.js') }}"></script>
@if ($butuh_peta)
<script src="{{ asset('js/leaflet.js') }}"></script>
@endif
<script src="{{ asset('front/js/layout.js') }}"></script>
<script src="{{ asset('front/js/jquery.colorbox.js') }}"></script>
@if ($butuh_peta)
<script src="{{ asset('js/leaflet-providers.js') }}"></script>
@endif
@if ($butuh_mapbox)
<script src="{{ asset('js/mapbox-gl.js') }}"></script>
<script src="{{ asset('js/leaflet-mapbox-gl.js') }}"></script>
@endif
@if ($butuh_peta)
<script src="{{ asset('js/peta.js') }}"></script>
@endif
@if ($butuh_datatables)
<script src="{{ asset('bootstrap/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('bootstrap/js/dataTables.bootstrap.min.js') }}"></script>
@endif
@include('core::admin.layouts.components.validasi_form', ['web_ui' => true])
<script>
    var BASE_URL = '{{ base_url() }}';
    var SITE_URL = '{{ site_url() }}';
    var setting = @json(setting());
    var config = @json(identitas());
</script>
<script defer src="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js"></script>
@include('theme::commons.style')
<link href="/theme_asset/sukasetia-glass?file=fonts%2Finter-latin-400-normal.woff2" rel="preload" as="font" type="font/woff2" crossorigin>
<link href="/theme_asset/sukasetia-glass?file=fonts%2Finter-latin-600-normal.woff2" rel="preload" as="font" type="font/woff2" crossorigin>
{{-- Bundel generate dari modern+minimal+tema+redesign+redesign-menu+redesign-font+layout-v2+desa-v7+desa-v8 (urutan sama); sumber tetap di file aslinya, regenerate bundel + naikkan r= bila sumber berubah. --}}
<link rel="stylesheet" href="{{ theme_asset('css/bundle-sukasetia.min.css') }}&amp;r=20261225p123">
@if ($segmen === '')
<script>
    /* Refresh beranda harus kembali ke atas, bukan memulihkan posisi scroll
       terakhir (mis. Aparatur Desa). Anchor eksplisit (#statistik-desa dll)
       tetap dihormati. */
    (function () {
        if ('scrollRestoration' in window.history) {
            window.history.scrollRestoration = 'manual';
        }
        var nav = (window.performance && performance.getEntriesByType)
            ? performance.getEntriesByType('navigation')[0] : null;
        var reload = nav ? nav.type === 'reload'
            : !!(window.performance && performance.navigation && performance.navigation.type === 1);
        if (!reload || window.location.hash) return;
        window.scrollTo(0, 0);
        document.addEventListener('DOMContentLoaded', function () {
            window.scrollTo(0, 0);
            window.requestAnimationFrame(function () { window.scrollTo(0, 0); });
        });
    })();
</script>
<script>
    /* Animasi masuk beranda sekali saja. Tanpa JS / reduced-motion isi tampil biasa.
       Pengaman: kelas anim-beranda dicabut paksa sesudah 4 detik agar isi tidak
       pernah tertahan tersembunyi bila observer gagal. */
    (function () {
        if (window.__aksesKurangiAnimasi || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) return;
        if (!('IntersectionObserver' in window)) return;
        var root = document.documentElement;
        root.classList.add('anim-beranda');
        var pengaman = setTimeout(function () { root.classList.remove('anim-beranda'); }, 4000);
        document.addEventListener('DOMContentLoaded', function () {
            if (window.__aksesKurangiAnimasi) return;
            var target = document.querySelectorAll('.hero-isi,.akses-cepat .container > a,.sambutan-kades,#berita .judul-berita,.agenda-kegiatan,.widget-aparatur,.hari-ini-grid,.umkm-beranda,.statistik-desa,.lokasi-kantor');
            if (!target.length) { clearTimeout(pengaman); root.classList.remove('anim-beranda'); return; }
            var urutan = 0;
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) {
                    if (!e.isIntersecting) return;
                    var el = e.target;
                    el.style.transitionDelay = Math.min(urutan++ * 60, 240) + 'ms';
                    el.classList.add('anim-tampil');
                    io.unobserve(el);
                    setTimeout(function () { el.style.transitionDelay = ''; el.style.willChange = 'auto'; el.classList.add('anim-selesai'); }, 900);
                });
            }, { threshold: 0.08, rootMargin: '0px 0px -4% 0px' });
            target.forEach(function (el) { io.observe(el); });
            /* Sakelar Kurangi animasi dinyalakan di tengah halaman:
               tampilkan semua bagian seketika tanpa animasi masuk. */
            document.addEventListener('akses-animasi', function (e) {
                if (!(e.detail && e.detail.aktif)) return;
                io.disconnect();
                target.forEach(function (el) { el.classList.add('anim-tampil', 'anim-selesai'); el.style.transitionDelay = ''; });
                root.classList.remove('anim-beranda');
            });
            /* Sesudah semua tampil, cabut pengaman; elemen di bawah layar tetap
               menunggu giliran scroll-nya (kelas html dipertahankan). */
            clearTimeout(pengaman);
            setTimeout(function () {
                target.forEach(function (el) { el.classList.add('anim-tampil'); });
                setTimeout(function () {
                    target.forEach(function (el) { el.classList.add('anim-selesai'); });
                }, 900);
            }, 60000);
        });
    })();
</script>
<script>
    /* Animasi menulis Sambutan Kepala Desa (keputusan Ahmad 22 Des 2026):
       teks diketik huruf per huruf sekali saat masuk layar, dari salam
       pembuka sampai kata "Kabupaten Tasikmalaya". Sisa sambutan baru
       muncul halus sesudah animasi menulis selesai; ruangnya tetap
       dicadangkan selama menunggu agar tidak ada layout shift. Animasi
       tetap berjalan walaupun ditekan. Reduced-motion /
       tanpa IntersectionObserver / paragraf berformat HTML / frasa penanda
       tidak ditemukan -> teks tampil langsung seperti biasa. Tinggi tiap
       paragraf dikunci selama mengetik agar tidak ada layout shift. */
    (function () {
        if (window.__aksesKurangiAnimasi || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) return;
        if (!('IntersectionObserver' in window)) return;
        document.addEventListener('DOMContentLoaded', function () {
            if (window.__aksesKurangiAnimasi) return;
            var bagian = document.querySelector('.sambutan-kades');
            var wadah = document.querySelector('.sambutan-kades-penuh');
            if (!bagian || !wadah) return;
            var semua = wadah.querySelectorAll(':scope > p');
            var penanda = 'Kabupaten Tasikmalaya';
            var antre = [], ketemu = false;
            for (var n = 0; n < semua.length && n < 4; n++) {
                var el = semua[n];
                if (el.children.length) return;
                var teks = (el.textContent || '').replace(/\s+/g, ' ').trim();
                if (!teks) continue;
                var batas = teks.indexOf(penanda);
                if (batas >= 0) {
                    batas += penanda.length;
                    if (teks.charAt(batas) === '.') batas++;
                    antre.push({ el: el, teks: teks.slice(0, batas), sisa: teks.slice(batas), asli: el.innerHTML });
                    ketemu = true;
                    break;
                }
                antre.push({ el: el, teks: teks, sisa: '', asli: el.innerHTML });
            }
            if (!ketemu || !antre.length) return;
            var total = antre.reduce(function (a, b) { return a + b.teks.length; }, 0);
            if (total < 10 || total > 320) return;
            var selesai = false, mulai = false, timer = null, idx = 0, i = 0, ketik = null, kursor = null, sisaSpan = null;
            /* Sisa sambutan: semua elemen sesudah paragraf penanda. Ditahan
               transparan di ruang aslinya (opacity saja, layout tidak
               bergeser) lalu dimunculkan halus sesudah mengetik selesai. */
            var sisaEls = [], lewati = true;
            for (var c = 0; c < wadah.children.length; c++) {
                if (lewati) { if (wadah.children[c] === antre[antre.length - 1].el) lewati = false; continue; }
                sisaEls.push(wadah.children[c]);
            }
            sisaEls.forEach(function (el, urut) {
                el.classList.add('sisa-sambutan-tunggu');
                el.style.transitionDelay = (urut * 90) + 'ms';
                el.setAttribute('aria-hidden', 'true');
            });
            antre.forEach(function (item) {
                item.el.style.minHeight = item.el.getBoundingClientRect().height + 'px';
                item.el.setAttribute('aria-label', item.teks + item.sisa);
                item.el.textContent = '';
            });
            function pasang() {
                var item = antre[idx];
                ketik = document.createElement('span');
                ketik.setAttribute('aria-hidden', 'true');
                kursor = document.createElement('span');
                kursor.className = 'kursor-ketik-sambutan';
                kursor.setAttribute('aria-hidden', 'true');
                item.el.appendChild(ketik);
                item.el.appendChild(kursor);
                if (item.sisa) {
                    sisaSpan = document.createElement('span');
                    sisaSpan.className = 'sisa-sambutan-tunggu';
                    sisaSpan.setAttribute('aria-hidden', 'true');
                    sisaSpan.textContent = item.sisa;
                    item.el.appendChild(sisaSpan);
                }
            }
            function tuntaskan() {
                if (selesai) return;
                selesai = true;
                if (timer) clearTimeout(timer);
                function bersihkan() {
                    antre.forEach(function (item) {
                        item.el.innerHTML = item.asli;
                        item.el.style.minHeight = '';
                        item.el.removeAttribute('aria-label');
                    });
                    sisaEls.forEach(function (el) {
                        el.classList.remove('sisa-sambutan-tunggu', 'sisa-sambutan-muncul');
                        el.style.transitionDelay = '';
                        el.removeAttribute('aria-hidden');
                    });
                }
                if (!mulai) { bersihkan(); return; }
                /* Mengetik selesai: tampilkan teks ketik penuh, cabut kursor,
                   lalu sisa sambutan memudar masuk berurutan. */
                var terakhir = antre[antre.length - 1];
                if (ketik) ketik.textContent = terakhir.teks;
                if (kursor) kursor.remove();
                requestAnimationFrame(function () {
                    if (sisaSpan) sisaSpan.classList.add('sisa-sambutan-muncul');
                    sisaEls.forEach(function (el) {
                        el.classList.add('sisa-sambutan-muncul');
                        el.removeAttribute('aria-hidden');
                    });
                });
                setTimeout(bersihkan, document.documentElement.classList.contains('akses-animasi') ? 0 : 900 + sisaEls.length * 90);
            }
            function langkah() {
                if (selesai) return;
                var item = antre[idx];
                i++;
                ketik.textContent = item.teks.slice(0, i);
                if (i >= item.teks.length) {
                    if (idx + 1 >= antre.length) { tuntaskan(); return; }
                    if (kursor) kursor.remove();
                    idx++; i = 0; pasang();
                    timer = setTimeout(langkah, 220);
                    return;
                }
                var jeda = /[.,!?]/.test(item.teks.charAt(i - 1)) ? 160 : 32;
                timer = setTimeout(langkah, jeda);
            }
            pasang();
            /* Sakelar Kurangi animasi: teks sambutan penuh + sisanya
               langsung tampil, mengetik berhenti di tempat. */
            document.addEventListener('akses-animasi', function (e) { if (e.detail && e.detail.aktif) { io.disconnect(); tuntaskan(); } });
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) {
                    if (!e.isIntersecting || selesai) return;
                    io.disconnect();
                    mulai = true;
                    timer = setTimeout(langkah, 250);
                });
            }, { threshold: 0.35 });
            io.observe(bagian);
            /* Pengaman: bila tidak pernah masuk layar, kembalikan teks penuh
               agar tidak tertahan kosong (mis. JS lain mengganggu observer). */
            setTimeout(function () { io.disconnect(); tuntaskan(); }, 60000);
        });
    })();
</script>
<script>
    /* Animasi menghitung angka ringkasan Statistik (keputusan Ahmad 22 Des
       2026): total jiwa, laki-laki, perempuan, dan KK menghitung naik
       sekali saat bagian masuk layar, sekitar 1,5 detik dan melambat di
       akhir. APBDes dan kartu "Belum tersedia" tidak ikut. Reduced-motion
       / tanpa IntersectionObserver -> angka tampil langsung seperti biasa.
       Nilai diambil dari teks yang dirender server (dinamis dari data),
       format ribuan Indonesia (titik). */
    (function () {
        if (window.__aksesKurangiAnimasi || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) return;
        if (!('IntersectionObserver' in window)) return;
        document.addEventListener('DOMContentLoaded', function () {
            if (window.__aksesKurangiAnimasi) return;
            var bagian = document.querySelector('.statistik-desa');
            if (!bagian) return;
            var kartu = bagian.querySelectorAll('.grid-angka-desa .kartu-angka-desa');
            if (kartu.length < 2) return;
            function angkaDari(teks) {
                var bersih = (teks || '').replace(/[^\d]/g, '');
                return bersih ? parseInt(bersih, 10) : null;
            }
            function format(n) {
                return String(Math.round(n)).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }
            var target = [];
            /* Kartu pertama: total jiwa + rincian laki-laki/perempuan.
               Kartu kedua: kepala keluarga. Kartu dusun/RW-RT tidak ikut. */
            [0, 1].forEach(function (idx) {
                var el = kartu[idx].querySelector('.angka-desa');
                if (!el) return;
                var nilai = angkaDari(el.textContent);
                if (nilai === null || nilai <= 0) return;
                el.setAttribute('aria-label', el.textContent.trim());
                var span = document.createElement('span');
                span.className = 'hitung-angka';
                span.setAttribute('aria-hidden', 'true');
                span.textContent = '0';
                el.textContent = '';
                el.appendChild(span);
                target.push({ el: span, nilai: nilai });
            });
            var rinci = kartu[0].querySelector('.rinci-angka-desa');
            if (rinci) {
                var cocok = (rinci.textContent || '').match(/Laki-laki\s*([\d.]+)[\s\S]*Perempuan\s*([\d.]+)/);
                if (cocok) {
                    rinci.setAttribute('aria-label', rinci.textContent.replace(/\s+/g, ' ').trim());
                    rinci.innerHTML = 'Laki-laki <span class="hitung-angka" aria-hidden="true">0</span> &middot; Perempuan <span class="hitung-angka" aria-hidden="true">0</span>';
                    var spanRinci = rinci.querySelectorAll('.hitung-angka');
                    target.splice(1, 0,
                        { el: spanRinci[0], nilai: angkaDari(cocok[1]) },
                        { el: spanRinci[1], nilai: angkaDari(cocok[2]) });
                }
            }
            if (!target.length) return;
            var selesai = false;
            function tuntaskan() {
                if (selesai) return;
                selesai = true;
                target.forEach(function (t) { t.el.textContent = format(t.nilai); });
            }
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) {
                    if (!e.isIntersecting || selesai) return;
                    io.disconnect();
                    var durasi = 1500, awal = null;
                    function langkah(waktu) {
                        if (selesai) return;
                        if (awal === null) awal = waktu;
                        var p = Math.min((waktu - awal) / durasi, 1);
                        var eased = 1 - Math.pow(1 - p, 3);
                        target.forEach(function (t) { t.el.textContent = format(t.nilai * eased); });
                        if (p < 1) requestAnimationFrame(langkah);
                        else tuntaskan();
                    }
                    requestAnimationFrame(langkah);
                });
            }, { threshold: 0.35 });
            io.observe(bagian);
            /* Sakelar Kurangi animasi: angka akhir langsung tampil. */
            document.addEventListener('akses-animasi', function (e) { if (e.detail && e.detail.aktif) { io.disconnect(); tuntaskan(); } });
            /* Pengaman: angka tidak boleh tertahan 0 bila observer gagal. */
            setTimeout(function () { io.disconnect(); tuntaskan(); }, 60000);
        });
    })();
</script>
<script>
    /* Animasi zoom peta Lokasi Kantor Desa seperti jatuh dari langit
       (keputusan Ahmad 22 Des 2026): peta mulai dari kawasan desa
       (3 tingkat zoom lebih jauh), lalu mendekat turun ke titik kantor
       sekitar 2 detik, sekali saja saat masuk layar. Sesudahnya diam
       dan bisa digeser warga seperti biasa. Reduced-motion / tanpa
       IntersectionObserver -> peta langsung di titik akhir. */
    (function () {
        if (window.__aksesKurangiAnimasi || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) return;
        if (!('IntersectionObserver' in window)) return;
        document.addEventListener('DOMContentLoaded', function () {
            /* Widget peta menyetel ulang tampilannya 300ms sesudah dimuat;
               tunggu lewat dulu agar setelan jauh ini tidak tertimpa. */
            setTimeout(function () {
                if (window.__aksesKurangiAnimasi) return;
                var wadah = document.getElementById('map_canvas');
                var peta = window.lokasi_kantor;
                if (!wadah || !peta || typeof peta.flyTo !== 'function') return;
                var tujuan = (typeof window.posisi !== 'undefined') ? window.posisi : peta.getCenter();
                var zoomAkhir = (typeof window.zoom === 'number') ? window.zoom : peta.getZoom();
                var zoomAwal = Math.max(zoomAkhir - 3, 1);
                if (zoomAwal >= zoomAkhir) return;
                var sudah = false;
                try { peta.setView(tujuan, zoomAwal, { animate: false }); } catch (e) { return; }
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (e) {
                        if (!e.isIntersecting || sudah) return;
                        sudah = true;
                        io.disconnect();
                        peta.invalidateSize();
                        peta.flyTo(tujuan, zoomAkhir, { duration: 2, easeLinearity: 0.25 });
                    });
                }, { threshold: 0.35 });
                io.observe(wadah);
                /* Sakelar Kurangi animasi: peta langsung ke titik akhir,
                   zoom jatuh yang sedang berjalan dihentikan. */
                document.addEventListener('akses-animasi', function (e) {
                    if (!(e.detail && e.detail.aktif)) return;
                    sudah = true;
                    io.disconnect();
                    try { peta.stop(); } catch (e) {}
                    peta.setView(tujuan, zoomAkhir, { animate: false });
                });
                /* Pengaman: peta tidak boleh tertahan jauh bila observer gagal. */
                setTimeout(function () {
                    if (sudah) return;
                    sudah = true;
                    io.disconnect();
                    peta.setView(tujuan, zoomAkhir, { animate: false });
                }, 60000);
            }, 600);
        });
    })();
</script>
@endif
@if (theme_config('jam', true))
    <script type="text/javascript">
        window.setTimeout("renderDate()", 1);
        days = new Array("Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jum'at", "Sabtu");
        months = new Array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");

        function renderDate() {
            var mydate = new Date();
            var year = mydate.getYear();
            if (year < 2000) {
                if (document.all)
                    year = "19" + year;
                else
                    year += 1900;
            }
            var day = mydate.getDay();
            var month = mydate.getMonth();
            var daym = mydate.getDate();
            if (daym < 10)
                daym = "0" + daym;
            var hours = mydate.getHours();
            var minutes = mydate.getMinutes();
            var seconds = mydate.getSeconds();
            if (hours <= 9)
                hours = "0" + hours;
            if (minutes <= 9)
                minutes = "0" + minutes;
            if (seconds <= 9)
                seconds = "0" + seconds;
            $('#jam').html('<b class="white">' + days[day] + ", " + daym + " " + months[month] + " " + year + "<br>" + hours + " : " + minutes + " : " + seconds + '</b>');
            setTimeout("renderDate()", 1000)
        }
    </script>
@endif
<div id="fb-root"></div>
<script async defer crossorigin="anonymous" src="https://connect.facebook.net/id_ID/sdk.js#xfbml=1&version=v3.2&appId=147912828718&autoLogAppEvents=1"></script>

<!-- lazy load images -->
<script src="{{ theme_asset('js/yall/yall.min.js') }}"></script>

<style>
    img.yall_loaded {
        animation: progressiveReveal 0.2s linear;
    }

    @keyframes progressiveReveal {
        0% {
            opacity: 0;
            transform: scale(1.05)
        }

        to {
            opacity: 1;
            transform: scale(1)
        }
    }

    embed-responsive {
        position: relative;
        display: block;
        height: 0;
        padding: 0;
        overflow: hidden;
        padding-bottom: 56.25%;
        /* For a 16:9 ratio */
    }

    embed-responsive iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: 0;
    }
</style>

<script>
    let yall_option = {
        useLoading: true
    }
    var lazyload = new yall(yall_option);

    window.addEventListener('DOMContentLoaded', (e) => {
        lazyload.run();
    });
</script>

<!--[if lt IE 9]>
<script src="{{ theme_asset('js/html5shiv.min.js') }}"></script>
<script src="{{ theme_asset('js/respond.min.js') }}"></script>
<![endif]-->
{!! view('admin.layouts.components.token') !!}
