<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    @include('theme::commons.meta')
    <!-- </head> -->
</head>

<body onLoad="renderDate()" class="{{ trim($__env->yieldContent('hero')) !== '' ? '' : 'tanpa-hero' }}">
    <div id="layer-intro" role="status" aria-label="Memuat website">
        <img src="{{ gambar_desa($desa['logo']) }}" alt="Logo Kabupaten Tasikmalaya">
        <p class="intro-judul">Website Resmi<br>Desa Sukasetia</p>
        <p class="intro-sub">Kecamatan Cisayong, Kabupaten Tasikmalaya</p>
        <div class="intro-loading" aria-hidden="true"></div>
    </div>
    <script>
        (function () {
            var intro = document.getElementById('layer-intro');
            if (!intro) return;
            if (window.__aksesKurangiAnimasi) { intro.remove(); return; }
            var sudah = false;
            try { sudah = sessionStorage.getItem('intro-sukasetia') === '1'; } catch (e) {}
            if (sudah) { intro.remove(); return; }
            try { sessionStorage.setItem('intro-sukasetia', '1'); } catch (e) {}
            var mulai = Date.now();
            function hilang() {
                if (!intro.parentNode) return;
                intro.classList.add('intro-hilang');
                setTimeout(function () { intro.remove(); }, 450);
            }
            intro.addEventListener('click', hilang);
            window.addEventListener('load', function () {
                setTimeout(hilang, Math.max(0, 900 - (Date.now() - mulai)));
            });
            setTimeout(hilang, 1600);
        })();
    </script>
    <a class="scrollToTop" href="#"><i class="fa fa-angle-up"></i></a>
    @php $ada_hero = trim($__env->yieldContent('hero')) !== ''; @endphp
    <a class="lompat" href="#konten">Lompat ke isi halaman</a>
    <header class="bar-atas">
        <div class="container bar-dalam">
            @include('theme::partials.header')
            <div class="bar-menu">
                @include('theme::partials.menu_head')
            </div>
            @include('theme::partials.rotasi-header')
            @include('theme::partials.bar_alat')
        </div>
    </header>
    @yield('hero')
    <div class="container" id="konten">
        @yield('layout')
    </div>
    <footer id="footer">
        @include('theme::partials.footer_top')
        @include('theme::partials.footer_bottom')
    </footer>
    @include('theme::commons.meta_footer')
    <script type="text/javascript">
        function formatRupiah(angka, prefix = 'Rp ') {
            var number_string = angka.toString().replace(/[^,\d]/g, ''),
                split = number_string.split(','),
                sisa = split[0].length % 3,
                rupiah = split[0].substr(0, sisa),
                ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return prefix == undefined ? rupiah : (rupiah ? 'Rp ' + rupiah : '') + ',00';
        }
    </script>
    @stack('scripts')
    <script>
        (function () {
            var root = document.documentElement;
            document.addEventListener('click', function (e) {
                var tombol = e.target.closest ? e.target.closest('.tombol-tema') : null;
                if (!tombol) return;
                var baru = root.getAttribute('data-tema') === 'terang' ? 'gelap' : 'terang';
                root.setAttribute('data-tema', baru);
                try { localStorage.setItem('tema-sukasetia', baru); } catch (err) {}
                tombol.setAttribute('aria-pressed', baru === 'gelap' ? 'true' : 'false');
            });
        })();
    </script>
    <script>
        (function () {
            var alat = document.querySelector('.bar-alat');
            var dalam = document.querySelector('.bar-dalam');
            if (!alat || !dalam) return;
            var kurangiGerak = !!window.__aksesKurangiAnimasi || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
            document.addEventListener('akses-animasi', function (e) {
                kurangiGerak = !!(e.detail && e.detail.aktif)
                    || !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
            });
            var DURASI = 260;
            var animasiSampai = 0;
            var animasiId = 0;
            var tujuanAnimasi = null;
            function perbaruiTop(panel, kepala) {
                if (panel && kepala) panel.style.top = window.innerWidth <= 991 ? kepala.getBoundingClientRect().bottom + 'px' : '';
            }
            function pindahDom(pindah, panel) {
                if (pindah) {
                    alat.classList.add('alat-di-panel');
                    panel.insertBefore(alat, panel.firstChild);
                } else {
                    alat.classList.remove('alat-di-panel');
                    dalam.appendChild(alat);
                }
            }
            // Perpindahan halus satu sumber animasi: satu loop rAF dengan
            // satu easing yang sama menggerakkan tinggi header, top panel,
            // dan transform alat + menu sekaligus. Versi sebelumnya memakai
            // transisi CSS terpisah untuk tinggi header dan transform,
            // ditambah top panel yang disalin dari dasar header tiap frame;
            // panel tertinggal satu frame dan posisi alat overshoot lalu
            // balik, sehingga gerakannya terasa bergetar di HP. Di sini
            // posisi layar tiap elemen diinterpolasi lurus dari posisi lama
            // ke posisi akhir dengan faktor easing yang sama, jadi gerakan
            // monoton tanpa bolak-balik.
            function pindahHalus(pindah, panel, kepala) {
                // Selama animasi tinggi header, matikan scroll anchoring
                // browser: tanpa ini browser menggeser scrollY berlawanan
                // arah jari tiap frame untuk menahan konten, lalu sentuhan
                // mengambil alih lagi, sehingga halaman terasa bergetar
                // (terutama panel tertutup, saat yang terlihat hanya konten
                // di bawah header). Kelas dilepas begitu animasi selesai.
                document.documentElement.classList.add('alat-animasi');
                tujuanAnimasi = pindah;
                var idSaya = ++animasiId;
                var panelTerbuka = panel.classList.contains('in') || panel.classList.contains('collapsing');
                var menu = panel.querySelector('.navbar-nav');
                // Posisi awal diukur apa adanya, termasuk transform animasi
                // sebelumnya bila arah scroll berbalik di tengah jalan, lalu
                // transform lama dibersihkan sebelum posisi akhir diukur.
                // Dulu pembalikan arah saat animasi berjalan dipindah
                // seketika tanpa animasi, itu yang terasa meloncat di HP.
                var rAlat0 = alat.getBoundingClientRect();
                var rMenu0 = panelTerbuka && menu ? menu.getBoundingClientRect() : null;
                var tinggi0 = dalam.getBoundingClientRect().height;
                var topPanel0 = panel.getBoundingClientRect().top;
                // Opasitas awal apa adanya, agar pembalikan arah di tengah
                // pudar tidak meloncat kembali ke 0 atau 1.
                var op0 = parseFloat(window.getComputedStyle(alat).opacity);
                if (isNaN(op0)) op0 = 1;
                alat.classList.remove('alat-masuk');
                alat.style.transform = '';
                alat.style.opacity = '';
                if (menu) menu.style.transform = '';
                // Panel tertutup dan alat menutup ke panel: alat jangan
                // langsung dipindah DOM, karena ia hilang seketika sementara
                // header sticky menyusut menarik konten ke atas melawan
                // momentum scroll, itu getaran arah menutup di HP. Alat
                // ditahan di header, memudar+naik selama header menyusut,
                // DOM baru dipindah di akhir animasi. Tinggi akhir diukur
                // dengan memindah sesaat lalu mengembalikan.
                var pudarKeluar = !panelTerbuka && pindah;
                pindahDom(pindah, panel);
                var tinggi1 = dalam.getBoundingClientRect().height;
                if (pudarKeluar) pindahDom(false, panel);
                dalam.style.height = tinggi0 + 'px';
                perbaruiTop(panel, kepala);
                // Dasar header akhir = dasar sekarang digeser selisih tinggi
                // header (tinggi masih ditahan di tinggi0 saat ini).
                var topPanel1 = topPanel0 + (tinggi1 - tinggi0);
                // Posisi akhir alat/menu diukur pada top panel akhir.
                panel.style.top = topPanel1 + 'px';
                var rAlat1 = alat.getBoundingClientRect();
                var rMenu1 = rMenu0 && menu ? menu.getBoundingClientRect() : null;
                panel.style.top = topPanel0 + 'px';
                var gerak = [];
                // Panel tertutup dan alat kembali ke header: alat memudar
                // masuk di loop rAF yang sama, bukan animasi CSS terpisah
                // yang easing/durasinya tidak sinkron dengan tinggi header.
                var pudarMasuk = !panelTerbuka && !pindah;
                if (panelTerbuka && rAlat0.height) {
                    gerak.push([alat, rAlat0, rAlat1]);
                    if (rMenu1) gerak.push([menu, rMenu0, rMenu1]);
                }
                gerak.forEach(function (g) {
                    g[0].style.transition = 'none';
                    g[0].style.willChange = 'transform';
                });
                animasiSampai = Date.now() + DURASI + 60;
                var mulai = null;
                function langkah(saat) {
                    if (idSaya !== animasiId) return;
                    if (mulai === null) mulai = saat;
                    var t = Math.min(1, (saat - mulai) / DURASI);
                    // Ease-out kubik: mulai mengikuti jari, melambat halus
                    // di akhir; ease-in-out lama terasa menahan lalu ngebut
                    // di tengah saat halaman sedang momentum scroll.
                    var e = 1 - Math.pow(1 - t, 3);
                    dalam.style.height = (tinggi0 + (tinggi1 - tinggi0) * e) + 'px';
                    if (pudarMasuk) {
                        var opMasuk = op0 + (1 - op0) * e;
                        alat.style.opacity = String(opMasuk);
                        alat.style.transform = 'translate3d(0,' + (-8 * (1 - opMasuk)) + 'px,0)';
                    }
                    if (pudarKeluar) {
                        var opKeluar = op0 * (1 - e);
                        alat.style.opacity = String(opKeluar);
                        alat.style.transform = 'translate3d(0,' + (-8 * (1 - opKeluar)) + 'px,0)';
                    }
                    var topPanel = topPanel0 + (topPanel1 - topPanel0) * e;
                    panel.style.top = topPanel + 'px';
                    gerak.forEach(function (g) {
                        // Posisi layar yang diinginkan diinterpolasi lurus;
                        // transform mengompensasi selisih terhadap posisi
                        // layout saat ini (yang ikut bergerak bersama panel
                        // bila elemen di dalam panel).
                        var inginX = g[1].left + (g[2].left - g[1].left) * e;
                        var inginY = g[1].top + (g[2].top - g[1].top) * e;
                        var layoutX = g[2].left;
                        var layoutY = g[2].top + (panel.contains(g[0]) ? topPanel - topPanel1 : 0);
                        g[0].style.transform = 'translate3d(' + (inginX - layoutX) + 'px,' + (inginY - layoutY) + 'px,0)';
                    });
                    if (t < 1) {
                        requestAnimationFrame(langkah);
                    } else {
                        dalam.style.height = '';
                        alat.style.opacity = '';
                        alat.style.transform = '';
                        // Pudar keluar selesai: baru sekarang alat benar-benar
                        // pindah ke panel, sudah tidak terlihat.
                        if (pudarKeluar) pindahDom(true, panel);
                        tujuanAnimasi = null;
                        gerak.forEach(function (g) {
                            g[0].style.transition = '';
                            g[0].style.transform = '';
                            g[0].style.willChange = '';
                        });
                        document.documentElement.classList.remove('alat-animasi');
                        animasiSampai = 0;
                        perbaruiTop(panel, kepala);
                        atur();
                    }
                }
                // Frame pertama diterapkan seketika agar tidak ada satu frame
                // pun elemen tampil di posisi layout barunya sebelum animasi.
                langkah(performance.now());
            }
            function atur() {
                var panel = document.querySelector('.navbar-collapse');
                var sudahPindah = alat.parentNode === panel;
                var pindah = window.innerWidth <= 991 && panel && (sudahPindah ? window.scrollY > 60 : window.scrollY > 180);
                document.body.classList.toggle('tergulir', pindah);
                var kepala = document.querySelector('.bar-atas');
                var perluPindah = panel && ((pindah && alat.parentNode !== panel) || (!pindah && alat.parentNode !== dalam));
                // Selama pudar keluar alat masih di header: scroll turun
                // berikutnya jangan memulai ulang animasi yang sama, dan
                // scroll balik ke atas harus membalikkan pudarnya walau DOM
                // belum pindah.
                var sedangKeTujuanSama = tujuanAnimasi === pindah && Date.now() < animasiSampai;
                var balikDiTengahPudar = !pindah && tujuanAnimasi === true && Date.now() < animasiSampai;
                if (balikDiTengahPudar) perluPindah = true;
                if (perluPindah && !sedangKeTujuanSama && !kurangiGerak && window.innerWidth <= 991) {
                    // Boleh menginterupsi animasi yang sedang jalan: loop
                    // lama berhenti lewat animasiId dan yang baru mulai dari
                    // posisi layar saat ini, tanpa lompatan seketika.
                    pindahHalus(pindah, panel, kepala);
                } else {
                    if (perluPindah) pindahDom(pindah, panel);
                    if (Date.now() >= animasiSampai) perbaruiTop(panel, kepala);
                }
            }
            var terjadwal = false;
            function aturTerjadwal() {
                if (terjadwal) return;
                terjadwal = true;
                requestAnimationFrame(function () { terjadwal = false; atur(); });
            }
            window.addEventListener('scroll', aturTerjadwal, { passive: true });
            window.addEventListener('resize', aturTerjadwal);
            atur();
        })();
    </script>
    <script>
        /* Bar navbar desktop mengikuti scroll (keputusan Dil 23 Des 2026):
           sesudah scroll melewati header awal, elemen header yang sama
           jadi bar ramping menempel (kelas bar-menempel, gaya di
           desa-v8.css). Hanya >=992px; mobile tidak diubah. Halaman
           dalam header-nya di dalam aliran, jadi ruang yang ditinggalkannya
           diukur dulu dan diganti padding-top body agar isi tidak
           melompat. Beranda header-nya absolute di atas hero, tidak
           perlu kompensasi. */
        (function () {
            var kepala = document.querySelector('.bar-atas');
            if (!kepala || !window.matchMedia) return;
            var mq = window.matchMedia('(min-width: 992px)');
            var menempel = false;
            function ukurRuang() {
                if (!document.body.classList.contains('tanpa-hero')) return;
                var zoom = (parseInt(document.documentElement.getAttribute('data-akses-teks'), 10) || 100) / 100;
                var tinggi = kepala.getBoundingClientRect().height / zoom;
                var margin = parseFloat(window.getComputedStyle(kepala).marginTop) || 0;
                document.body.style.setProperty('--ruang-header', (tinggi + margin) + 'px');
            }
            function atur() {
                if (!mq.matches) {
                    if (menempel) { menempel = false; document.body.classList.remove('bar-menempel'); }
                    return;
                }
                var y = window.scrollY || window.pageYOffset || 0;
                if (!menempel && y > 170) {
                    ukurRuang();
                    menempel = true;
                    document.body.classList.add('bar-menempel');
                } else if (menempel && y < 130) {
                    menempel = false;
                    document.body.classList.remove('bar-menempel');
                }
            }
            var terjadwal = false;
            function aturTerjadwal() {
                if (terjadwal) return;
                terjadwal = true;
                requestAnimationFrame(function () { terjadwal = false; atur(); });
            }
            var ubahUkuran = null;
            window.addEventListener('scroll', aturTerjadwal, { passive: true });
            window.addEventListener('resize', function () {
                aturTerjadwal();
                /* Lebar berubah saat menempel: ruang header awal bisa
                   berubah (menu baris kedua). Ukur ulang dengan melepas
                   kelas sesaat dalam tugas yang sama, tanpa kedip. */
                clearTimeout(ubahUkuran);
                ubahUkuran = setTimeout(function () {
                    if (!menempel || !mq.matches) return;
                    document.body.classList.remove('bar-menempel');
                    ukurRuang();
                    document.body.classList.add('bar-menempel');
                }, 150);
            });
            if (mq.addEventListener) mq.addEventListener('change', aturTerjadwal);
            atur();
        })();
    </script>
    <script>
        (function () {
            if (location.protocol !== 'https:') return;
            document.querySelectorAll('a[href^="http://' + location.host + '"]').forEach(function (a) {
                a.href = a.href.replace('http://', 'https://');
            });
        })();
    </script>
</body>

</html>
