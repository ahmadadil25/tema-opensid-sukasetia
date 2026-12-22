@extends('theme::template')

@section('layout')
    <section>
        <div class="content_bottom">
            @if (empty($judul_kategori) && empty($cari) && $__env->yieldContent('hero'))
                <div class="beranda-utama">
                    <div class="beranda-grid">
                        <div class="beranda-kiri">
                            @yield('content')
                        </div>
                        <aside class="beranda-kanan" aria-label="Informasi harian desa">
                            <section class="agenda-kegiatan" aria-label="Agenda dan kegiatan terdekat">
                                @includeIf('theme::widgets.agenda', ['judul_widget' => 'Agenda & Kegiatan Terdekat'])
                            </section>
                            @includeIf('theme::widgets.aparatur_desa', ['judul_widget' => 'Aparatur Desa'])
                            @include('theme::partials.hari-ini')
                        </aside>
                    </div>
                    @include('theme::partials.umkm-beranda')
                    @include('theme::partials.statistik-desa')
                    <section class="lokasi-kantor" aria-label="Lokasi kantor desa">
                        @includeIf('theme::widgets.peta_lokasi_kantor', ['judul_widget' => 'Lokasi Kantor Desa'])
                    </section>
                    <script>
                        /* Lokasi Kantor Desa di paling bawah kolom kanan, di bawah
                           Cuaca, khusus desktop (keputusan Ahmad 22 Des 2026).
                           Di mobile urutannya tetap seperti semula (sesudah
                           Statistik), jadi node hanya dipindah pada >=992px dan
                           dikembalikan bila jendela menyempit melewati batas itu. */
                        (function () {
                            var lokasi = document.querySelector('.beranda-utama > .lokasi-kantor');
                            var kanan = document.querySelector('.beranda-kanan');
                            if (!lokasi || !kanan || !window.matchMedia) return;
                            var asal = lokasi.parentNode;
                            var penanda = document.createComment('lokasi-kantor-asal');
                            asal.insertBefore(penanda, lokasi);
                            var mq = window.matchMedia('(min-width: 992px)');
                            function atur() {
                                if (mq.matches) {
                                    if (lokasi.parentNode !== kanan) kanan.appendChild(lokasi);
                                } else if (lokasi.parentNode !== asal) {
                                    asal.insertBefore(lokasi, penanda.nextSibling);
                                }
                                /* Ukuran kotak peta berubah sesudah pindah kolom;
                                   hitung ulang tile tanpa mengubah pusat/zoom,
                                   animasi zoom jatuh dari langit tetap jalan. */
                                if (window.lokasi_kantor && window.lokasi_kantor.invalidateSize) {
                                    requestAnimationFrame(function () {
                                        window.lokasi_kantor.invalidateSize({ animate: false, pan: false });
                                    });
                                }
                            }
                            atur();
                            if (mq.addEventListener) mq.addEventListener('change', atur);
                            else if (mq.addListener) mq.addListener(atur);
                        })();
                    </script>
                    <script>
                        /* Agenda & Kegiatan di atas Berita khusus mobile
                           (keputusan Ahmad 22 Des 2026): node agenda yang
                           sama dipindah ke kolom kiri tepat sebelum judul
                           Berita pada <=767px (lebar bar menu bawah), dan
                           dikembalikan ke kolom kanan bila jendela melebar.
                           Desktop/tablet urutannya tetap seperti semula;
                           sambutan dan teks berjalan tidak berpindah. */
                        (function () {
                            var agenda = document.querySelector('.beranda-kanan > .agenda-kegiatan');
                            var judulBerita = document.querySelector('#berita .judul-berita');
                            if (!agenda || !judulBerita || !window.matchMedia) return;
                            var asal = agenda.parentNode;
                            var penanda = document.createComment('agenda-kegiatan-asal');
                            asal.insertBefore(penanda, agenda);
                            var mq = window.matchMedia('(max-width: 767px)');
                            function atur() {
                                if (mq.matches) {
                                    if (agenda.parentNode !== judulBerita.parentNode) {
                                        judulBerita.parentNode.insertBefore(agenda, judulBerita);
                                    }
                                } else if (agenda.parentNode !== asal) {
                                    asal.insertBefore(agenda, penanda.nextSibling);
                                }
                            }
                            atur();
                            if (mq.addEventListener) mq.addEventListener('change', atur);
                            else if (mq.addListener) mq.addListener(atur);
                        })();
                    </script>
                </div>
            @else
                {{-- Sidebar kanan hanya di beranda (keputusan Ahmad 22 Des 2026 malam, membatalkan sidebar semua halaman):
                     halaman artikel/kategori/arsip tampil full-content. --}}
                <div class="row tata-utama">
                    <div class="col-lg-12 col-md-12">
                        <div class="content_left">
                            @yield('content')
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
