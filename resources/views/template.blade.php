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
    <a class="lompat" href="#konten">Lewati ke konten</a>
    <header class="bar-atas">
        <div class="container bar-dalam">
            @include('theme::partials.header')
            <div class="bar-menu">
                @include('theme::partials.menu_head')
            </div>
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
            var kurangiGerak = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var DURASI = 300;
            var animasiSampai = 0;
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
            // Perpindahan halus (FLIP): posisi lama alat + menu diukur, DOM
            // dipindah, lalu keduanya digeser balik dengan transform dan
            // dilepas bertransisi; tinggi header dianimasikan bersamaan dan
            // top panel mengikuti dasar header tiap frame. Tanpa ini alat,
            // menu, dan panel meloncat seketika saat ambang scroll dilewati
            // (terasa terutama bila panel sedang terbuka).
            function pindahHalus(pindah, panel, kepala) {
                var panelTerbuka = panel.classList.contains('in') || panel.classList.contains('collapsing');
                var menu = panel.querySelector('.navbar-nav');
                var rAlat0 = alat.getBoundingClientRect();
                var rMenu0 = panelTerbuka && menu ? menu.getBoundingClientRect() : null;
                var tinggi0 = dalam.getBoundingClientRect().height;
                pindahDom(pindah, panel);
                var tinggi1 = dalam.getBoundingClientRect().height;
                dalam.style.height = tinggi0 + 'px';
                perbaruiTop(panel, kepala);
                var geser = [];
                if (panelTerbuka && rAlat0.height) {
                    var rAlat1 = alat.getBoundingClientRect();
                    geser.push([alat, rAlat0.left - rAlat1.left, rAlat0.top - rAlat1.top]);
                    if (rMenu0 && menu) {
                        var rMenu1 = menu.getBoundingClientRect();
                        geser.push([menu, rMenu0.left - rMenu1.left, rMenu0.top - rMenu1.top]);
                    }
                } else if (!pindah) {
                    alat.classList.remove('alat-masuk');
                    void alat.offsetWidth;
                    alat.classList.add('alat-masuk');
                }
                geser.forEach(function (g) {
                    g[0].style.transition = 'none';
                    g[0].style.transform = 'translate(' + g[1] + 'px,' + g[2] + 'px)';
                });
                void dalam.offsetHeight;
                animasiSampai = Date.now() + DURASI + 60;
                requestAnimationFrame(function () {
                    dalam.style.transition = 'height ' + DURASI + 'ms ease';
                    dalam.style.height = tinggi1 + 'px';
                    geser.forEach(function (g) {
                        g[0].style.transition = 'transform ' + DURASI + 'ms ease';
                        g[0].style.transform = '';
                    });
                    (function ikutiTop() {
                        perbaruiTop(panel, kepala);
                        if (Date.now() < animasiSampai) requestAnimationFrame(ikutiTop);
                    })();
                    setTimeout(function () {
                        dalam.style.transition = '';
                        dalam.style.height = '';
                        geser.forEach(function (g) { g[0].style.transition = ''; g[0].style.transform = ''; });
                        alat.classList.remove('alat-masuk');
                        perbaruiTop(panel, kepala);
                    }, DURASI + 80);
                });
            }
            function atur() {
                var panel = document.querySelector('.navbar-collapse');
                var sudahPindah = alat.parentNode === panel;
                var pindah = window.innerWidth <= 991 && panel && (sudahPindah ? window.scrollY > 60 : window.scrollY > 180);
                document.body.classList.toggle('tergulir', pindah);
                var kepala = document.querySelector('.bar-atas');
                var perluPindah = panel && ((pindah && alat.parentNode !== panel) || (!pindah && alat.parentNode !== dalam));
                if (perluPindah && !kurangiGerak && window.innerWidth <= 991 && Date.now() >= animasiSampai) {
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
        (function () {
            if (location.protocol !== 'https:') return;
            document.querySelectorAll('a[href^="http://' + location.host + '"]').forEach(function (a) {
                a.href = a.href.replace('http://', 'https://');
            });
        })();
    </script>
</body>

</html>
