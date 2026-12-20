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
    @include('theme::partials.helpdesk')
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
                var panelTerbuka = panel.classList.contains('in') || panel.classList.contains('collapsing');
                var menu = panel.querySelector('.navbar-nav');
                var rAlat0 = alat.getBoundingClientRect();
                var rMenu0 = panelTerbuka && menu ? menu.getBoundingClientRect() : null;
                var tinggi0 = dalam.getBoundingClientRect().height;
                var topPanel0 = panel.getBoundingClientRect().top;
                pindahDom(pindah, panel);
                var tinggi1 = dalam.getBoundingClientRect().height;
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
                if (panelTerbuka && rAlat0.height) {
                    gerak.push([alat, rAlat0, rAlat1]);
                    if (rMenu1) gerak.push([menu, rMenu0, rMenu1]);
                } else if (!pindah) {
                    alat.classList.remove('alat-masuk');
                    void alat.offsetWidth;
                    alat.classList.add('alat-masuk');
                }
                gerak.forEach(function (g) {
                    g[0].style.transition = 'none';
                    g[0].style.willChange = 'transform';
                });
                animasiSampai = Date.now() + DURASI + 60;
                var mulai = null;
                function langkah(saat) {
                    if (mulai === null) mulai = saat;
                    var t = Math.min(1, (saat - mulai) / DURASI);
                    var e = t < 0.5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2;
                    dalam.style.height = (tinggi0 + (tinggi1 - tinggi0) * e) + 'px';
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
                        gerak.forEach(function (g) {
                            g[0].style.transition = '';
                            g[0].style.transform = '';
                            g[0].style.willChange = '';
                        });
                        alat.classList.remove('alat-masuk');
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
        // Rapikan tabel di isi artikel yang strukturnya rusak (hasil tempel dari
        // editor): kumpulkan semua sel, baca jumlah kolom dari sel sebelum angka
        // pertama (No., Dusun, ... lalu "1"), lalu bangun ulang baris per kolom.
        // Tabel lalu dibungkus agar bisa digeser, bukan menimpa sidebar.
        (function () {
            function teks(c) { return c.textContent.replace(/\s+/g, ' ').trim(); }
            document.querySelectorAll('.isi-artikel table').forEach(function (tabel) {
                try {
                    if (tabel.querySelector('table')) return;
                    var sel = Array.prototype.slice.call(tabel.querySelectorAll('th, td'));
                    if (sel.length < 4 || sel.some(function (c) { return c.colSpan > 1 || c.rowSpan > 1; })) return;
                    var kolom = 0;
                    for (var i = 0; i < sel.length; i++) {
                        if (/^\d+$/.test(teks(sel[i]))) { kolom = i; break; }
                    }
                    if (kolom < 2 || sel.length % kolom !== 0) return;
                    var barisAda = tabel.rows.length;
                    var barisSeharusnya = sel.length / kolom;
                    if (barisAda === barisSeharusnya) return;
                    var tbody = document.createElement('tbody');
                    for (var j = 0; j < sel.length; j += kolom) {
                        var tr = document.createElement('tr');
                        sel.slice(j, j + kolom).forEach(function (c) {
                            var baru = document.createElement(j === 0 ? 'th' : 'td');
                            baru.innerHTML = c.innerHTML;
                            tr.appendChild(baru);
                        });
                        tbody.appendChild(tr);
                    }
                    Array.prototype.slice.call(tabel.children).forEach(function (a) {
                        if (a.tagName !== 'COLGROUP' && a.tagName !== 'CAPTION') tabel.removeChild(a);
                    });
                    tabel.appendChild(tbody);
                } catch (e) {}
            });
            document.querySelectorAll('.isi-artikel table').forEach(function (tabel) {
                if (tabel.parentNode.classList.contains('tabel-gulir')) return;
                var bungkus = document.createElement('div');
                bungkus.className = 'tabel-gulir';
                tabel.parentNode.insertBefore(bungkus, tabel);
                bungkus.appendChild(tabel);
            });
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
