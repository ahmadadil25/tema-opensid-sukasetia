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
            function atur() {
                var panel = document.querySelector('.navbar-collapse');
                var sudahPindah = alat.parentNode === panel;
                var pindah = window.innerWidth <= 991 && panel && (sudahPindah ? window.scrollY > 60 : window.scrollY > 180);
                document.body.classList.toggle('tergulir', pindah);
                var kepala = document.querySelector('.bar-atas');
                if (panel && kepala) panel.style.top = window.innerWidth <= 991 ? kepala.getBoundingClientRect().bottom + 'px' : '';
                if (pindah && alat.parentNode !== panel) {
                    alat.classList.add('alat-di-panel');
                    panel.insertBefore(alat, panel.firstChild);
                } else if (!pindah && alat.parentNode !== dalam) {
                    alat.classList.remove('alat-di-panel');
                    dalam.appendChild(alat);
                }
            }
            window.addEventListener('scroll', atur, { passive: true });
            window.addEventListener('resize', atur);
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
