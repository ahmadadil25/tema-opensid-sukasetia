{{-- Sidebar kanan desktop (keputusan Ahmad 22 Des 2026): tampil di semua
     halaman, urutan Agenda -> Aparatur -> Jadwal Sholat -> Cuaca ->
     Lokasi Kantor Desa. Di beranda Lokasi tetap dirender terpisah sesudah
     Statistik (urutan mobile tidak berubah) lalu dipindah JS ke bawah
     Cuaca pada desktop, jadi di sana $dengan_lokasi = false. Di halaman
     lain sidebar ini khusus desktop; mobile tidak berubah (disembunyikan
     CSS pada <=991px lewat kelas sidebar-halaman). --}}
<aside class="beranda-kanan{{ empty($dengan_lokasi) ? '' : ' sidebar-halaman' }}" aria-label="Informasi harian desa">
    <section class="agenda-kegiatan" aria-label="Agenda dan kegiatan terdekat">
        @includeIf('theme::widgets.agenda', ['judul_widget' => 'Agenda & Kegiatan Terdekat'])
    </section>
    @includeIf('theme::widgets.aparatur_desa', ['judul_widget' => 'Aparatur Desa'])
    @include('theme::partials.hari-ini')
    @if (!empty($dengan_lokasi))
        <section class="lokasi-kantor" aria-label="Lokasi kantor desa">
            @includeIf('theme::widgets.peta_lokasi_kantor', ['judul_widget' => 'Lokasi Kantor Desa'])
        </section>
        <script>
            /* Sidebar halaman lain disembunyikan di mobile, jadi peta bisa
               terinisialisasi pada kotak tersembunyi. Begitu jendela melebar
               ke desktop, hitung ulang ukuran tile agar peta mengisi kotak. */
            (function () {
                if (!window.matchMedia) return;
                var mq = window.matchMedia('(min-width: 992px)');
                function segarkan() {
                    if (!mq.matches) return;
                    if (window.lokasi_kantor && window.lokasi_kantor.invalidateSize) {
                        requestAnimationFrame(function () {
                            window.lokasi_kantor.invalidateSize({ animate: false, pan: false });
                        });
                    }
                }
                if (mq.addEventListener) mq.addEventListener('change', segarkan);
                else if (mq.addListener) mq.addListener(segarkan);
            })();
        </script>
    @endif
</aside>
