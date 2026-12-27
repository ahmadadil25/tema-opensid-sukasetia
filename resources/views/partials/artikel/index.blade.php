@extends('theme::layouts.right-sidebar')
@push('styles')
    <style>
        .pagination {
            position: relative;
            z-index: 1000;
        }
    </style>
@endpush
@section('hero')
    @php
        $beranda = empty($judul_kategori) && empty($cari);
        // Halaman tersendiri Pendaftaran Layanan Mandiri (keputusan Ahmad
        // 19 Des 2026): alamatnya dicari dari slug artikel statis wadahnya,
        // jadi tautan ini mengikuti tanggal wadah itu dibuat dan tetap
        // benar sesudah pindah hosting. Wadah belum ada = tautan disembunyikan,
        // bukan menaut ke alamat mentok.
        $url_pendaftaran_mandiri = null;
        try {
            $wadah_pendaftaran = \App\Models\Artikel::where('slug', 'pendaftaran-layanan-mandiri')
                ->where('enabled', 1)->first();
            $url_pendaftaran_mandiri = $wadah_pendaftaran?->url_slug;
        } catch (\Throwable $e) {
            $url_pendaftaran_mandiri = null;
        }
        $nama_desa_lengkap = ucwords(setting('sebutan_desa')) . ' ' . $desa['nama_desa'];
        // Foto hero beranda: sampul album Galeri "Curug Badak" dari panel
        // admin (keputusan Dil 27 Des 2026, menggantikan foto padi artikel
        // slider). Operator mengganti sampul album itu, hero ikut berubah
        // tanpa edit tema. Album tidak ada/berkas hilang -> foto slider
        // artikel seperti sebelumnya, lalu ilustrasi bawaan (tema.css).
        $hero_gambar = null;
        $hero_keterangan = null;
        try {
            $album_curug = \App\Models\Galery::where('parrent', 0)
                ->where('enabled', 1)
                ->where('nama', 'Curug Badak')
                ->orderBy('urut')
                ->first()
                ?? \App\Models\Galery::where('parrent', 0)
                    ->where('enabled', 1)
                    ->where('slider', 1)
                    ->orderBy('urut')
                    ->first();
            if (!empty($album_curug?->gambar)) {
                foreach (['', 'sedang_'] as $awalan) {
                    $f = 'desa/upload/galeri/' . $awalan . $album_curug->gambar;
                    if (!$hero_gambar && is_file($f)) {
                        $hero_gambar = base_url($f);
                        $hero_keterangan = 'Wisata ' . trim($album_curug->nama) . ', ' . $nama_desa_lengkap;
                    }
                }
            }
        } catch (\Throwable $e) {
            $hero_gambar = null;
            $hero_keterangan = null;
        }
        if (!$hero_gambar && !empty($slider_gambar['gambar'])) {
            foreach ($slider_gambar['gambar'] as $g) {
                foreach (['', 'sedang_'] as $awalan) {
                    $f = $slider_gambar['lokasi'] . $awalan . $g['gambar'];
                    if (!$hero_gambar && is_file($f)) {
                        $hero_gambar = base_url($f);
                    }
                }
            }
        }
    @endphp
    @if ($beranda)
        <section class="hero-foto" @if ($hero_gambar) style="--hero-foto: url('{{ $hero_gambar }}')" @endif>
            <div class="container hero-isi">
                <p class="hero-tagline">Portal Resmi {{ $nama_desa_lengkap }}, {{ ucwords($desa['nama_kecamatan']) }}</p>
                <h1>Melayani Warga dengan <span>Cepat, Transparan, dan Terbuka.</span></h1>
                <p class="hero-sub">Portal informasi dan pelayanan digital resmi {{ $nama_desa_lengkap }}, {{ ucwords(setting('sebutan_kecamatan') . ' ' . $desa['nama_kecamatan']) }}, {{ ucwords(setting('sebutan_kabupaten') . ' ' . $desa['nama_kabupaten']) }}.</p>
                <div class="hero-tombol">
                    @if ((bool) setting('layanan_mandiri'))
                        <a class="btn-aksen" href="{{ site_url('layanan-mandiri') }}">Mulai Layanan Mandiri <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
                        @if ($url_pendaftaran_mandiri)
                            <a class="tautan-hero tautan-kaca" href="{{ $url_pendaftaran_mandiri }}">Daftar Akun Baru</a>
                        @endif
                    @endif
                    <a class="tautan-hero" href="{{ site_url('artikel/2026/12/14/profil-desa-sukasetia') }}">Pelajari Selengkapnya</a>
                </div>
            </div>
            @if ($hero_keterangan)
                <span class="hero-keterangan-foto"><i class="fa fa-picture-o"></i> {{ $hero_keterangan }}</span>
            @endif
        </section>
        <nav class="akses-cepat" aria-label="Akses cepat">
            <div class="container">
                @if ((bool) setting('layanan_mandiri'))
                    <a href="{{ site_url('layanan-mandiri') }}"><i class="fa fa-file-text-o" aria-hidden="true"></i><span><span class="judul-akses">Layanan Mandiri</span><small>Untuk warga terdaftar</small></span></a>
                @endif
                <a href="{{ site_url('pengaduan') }}"><i class="fa fa-comment-o" aria-hidden="true"></i><span><span class="judul-akses">Pengaduan Warga</span><small>Aspirasi, keluhan &amp; saran</small></span></a>
                <a href="{{ site_url('artikel/2026/12/14/profil-desa-sukasetia') }}"><i class="fa fa-home" aria-hidden="true"></i><span><span class="judul-akses">Profil Desa</span><small>Kenali desa kami lebih dekat</small></span></a>
                <a href="{{ site_url('galeri') }}"><i class="fa fa-picture-o" aria-hidden="true"></i><span><span class="judul-akses">Potensi &amp; Galeri</span><small>Wisata dan kegiatan desa</small></span></a>
            </div>
        </nav>
    @endif
@endsection

@section('content')
    @php
        $beranda = empty($judul_kategori) && empty($cari);
        $title = (!empty($judul_kategori)) ? $judul_kategori : 'Berita & Kegiatan Terbaru';
        if (is_array($title)) {
            foreach ($title as $item) {
                $title = $item;
            }
        }
    @endphp
    <div class="content_left" id="berita" style="margin-bottom:10px;">
        @if (!empty($teks_berjalan))
            <div class="teks-berjalan-wrap">
                <marquee onmouseover="this.stop()" onmouseout="this.start()">
                    @include('theme::layouts.teks_berjalan')
                </marquee>
            </div>
        @endif
        @if (setting('covid_data'))
            @include('theme::partials.corona-widget')
        @endif
        @if (setting('covid_desa'))
            @include('theme::partials.corona-local')
        @endif

        @if ($beranda)
            @php
                // Sambutan Kepala Desa bagian sendiri tetap di atas Berita &
                // Kegiatan Terbaru dan ditampilkan penuh di beranda (keputusan
                // Ahmad 22 Des 2026), dinamis dari artikel panel admin slug
                // sambutan-kepala-desa: operator edit judul/isi/foto artikel
                // itu, bagian ini ikut berubah. Artikel tidak ada/nonaktif ->
                // bagian disembunyikan, beranda tetap tampil.
                $sambutan_kades = null;
                try {
                    $sambutan_kades = \App\Models\Artikel::active()
                        ->where('slug', 'sambutan-kepala-desa')->first();
                } catch (\Throwable $e) {
                    $sambutan_kades = null;
                }
            @endphp
            @if ($sambutan_kades)
                @php
                    $sambutan_foto = !empty($sambutan_kades['gambar'])
                        && is_file(LOKASI_FOTO_ARTIKEL . 'sedang_' . $sambutan_kades['gambar']);
                @endphp
                <section class="sambutan-kades" aria-label="{{ $sambutan_kades['judul'] }}">
                    @if ($sambutan_foto)
                        <figure class="sambutan-kades-foto">
                            <img data-src="{{ AmbilFotoArtikel($sambutan_kades['gambar'], 'sedang') }}" src="{{ asset('images/img-loader.gif') }}" class="yall_lazy" alt="Kepala Desa Sukasetia" loading="lazy" decoding="async" />
                        </figure>
                    @endif
                    <div class="sambutan-kades-isi">
                        <p class="sambutan-kades-label"><i class="fa fa-quote-left" aria-hidden="true"></i> Sambutan Kepala Desa</p>
                        <h2>{{ $sambutan_kades['judul'] }}</h2>
                        <div class="sambutan-kades-penuh">{!! $sambutan_kades['isi'] !!}</div>
                    </div>
                </section>
            @endif
        @endif
        <div class="judul-berita">
            <div>
                <h2>{{ $title }}</h2>
                @if ($beranda)
                    <p class="subjudul-bagian">Informasi resmi, program desa, dan dokumentasi kegiatan masyarakat Sukasetia.</p>
                @else
                    @php
                        // Jumlah berita dinamis dari paginator halaman
                        // kategori/pencarian; tidak ada paginator = hanya
                        // keterangan, tanpa angka karangan.
                        $jumlah_berita = null;
                        try {
                            if (isset($links) && is_object($links) && method_exists($links, 'total')) {
                                $jumlah_berita = $links->total();
                            }
                        } catch (\Throwable $e) {
                            $jumlah_berita = null;
                        }
                    @endphp
                    <p class="subjudul-bagian">Informasi resmi dan dokumentasi kegiatan masyarakat Sukasetia.@if ($jumlah_berita !== null) <span class="jumlah-berita">{{ $jumlah_berita }} berita</span>@endif</p>
                @endif
            </div>
            @php
                // Tab "Semua" (mengarah ke Arsip) dan "Berita Desa" dihapus
                // atas keputusan Dil 23 Des 2026, permanen di repo tema agar
                // tidak hilang tertimpa push berikutnya. Kategori lain bila
                // nanti ditambah admin tetap tampil sebagai tab di sini;
                // bila tidak ada kategori lain, wadah tab tidak dirender
                // sama sekali (tidak menyisakan kotak kosong). Menu utama,
                // footer, dan bar bawah "Berita Desa" tidak ikut dihapus.
                $tab_kategori = collect($menu_kiri ?? [])
                    ->reject(fn ($kat) => ($kat['slug'] ?? '') === 'berita-desa')
                    ->take(4);
            @endphp
            @if (!$beranda && $tab_kategori->isNotEmpty())
                <div class="tab-kategori">
                    @foreach ($tab_kategori as $kat)
                        <a href="{{ ci_route('artikel/kategori/' . $kat['slug']) }}" class="{{ (!empty($judul_kategori) && $title == $kat['kategori']) ? 'aktif' : '' }}">{{ $kat['kategori'] }}</a>
                    @endforeach
                </div>
            @endif
        </div>
        @php
            // Halaman statis (Profil, Sejarah, Syarat Surat, dll.) bukan berita;
            // jangan tampil di Berita Terbaru beranda. Sambutan Kepala Desa
            // sejak 22 Des 2026 bagian sendiri di atas daftar ini, jadi tidak
            // lagi masuk daftar berita agar tidak tergeser berita baru.
            // Beranda: maksimal 10 berita terbaru dalam area gulir vertikal
            // (keputusan Ahmad 22 Des 2026). Data bawaan $artikel hanya
            // memuat satu halaman (4 kartu), jadi ambil langsung dari model
            // artikel panel admin. Saringan: halaman statis/agenda/keuangan
            // bukan berita, Sambutan Kepala Desa juga dikeluarkan karena
            // sudah tampil di bagian sendiri. Gagal baca -> cadangan data
            // bawaan, beranda tetap tampil.
            $daftar_artikel = $artikel;
            if ($beranda) {
                try {
                    $daftar_artikel = \App\Models\Artikel::active()
                        ->whereNotIn('tipe', ['agenda', 'keuangan', 'statis'])
                        ->where('slug', '!=', 'sambutan-kepala-desa')
                        ->orderByDesc('tgl_upload')->orderByDesc('id')
                        ->take(10)->get()
                        ->each(fn ($p) => $p->setAttribute('owner', $p->author->nama ?? 'ADMIN'));
                } catch (\Throwable $e) {
                    $daftar_artikel = collect($artikel)->reject(fn ($p) => ($p['tipe'] ?? '') === 'statis'
                        || ($p['slug'] ?? '') === 'sambutan-kepala-desa')->take(10);
                }
            }
        @endphp
        @if (collect($daftar_artikel)->count() > 0)
            @if ($beranda)
            <div class="bungkus-gulir-berita">
                <div class="gulir-berita" id="gulir-berita" tabindex="0" aria-label="Daftar berita terbaru, dapat digeser ke bawah">
            @endif
            <div class="daftar-artikel {{ $beranda ? 'ringkas-beranda' : '' }}">
                @foreach ($daftar_artikel as $post)
                    @include('theme::partials.artikel.list', ['post' => $post])
                @endforeach
            </div>
            @if ($beranda)
                </div>
                {{-- Petunjuk geser tampil sejak awal bila berita > 1 dan
                     area bisa digulir (skrip di bawah menyembunyikannya
                     begitu digeser / bila tidak bisa digulir). Syarat
                     lama > 4 membuat petunjuk hilang saat berita hanya 3
                     padahal kartu kedua belum terlihat (22 Des 2026). --}}
                @if (collect($daftar_artikel)->count() > 1)
                    <span class="petunjuk-gulir-berita" aria-hidden="true"><i class="fa fa-angle-down"></i> Geser untuk berita lainnya</span>
                @endif
            </div>
            <script>
            (function () {
                var gulir = document.getElementById('gulir-berita');
                if (!gulir) return;
                var bungkus = gulir.parentElement;
                function perbarui() {
                    var diUjung = gulir.scrollTop + gulir.clientHeight >= gulir.scrollHeight - 8;
                    var bisaGulir = gulir.scrollHeight > gulir.clientHeight + 8;
                    bungkus.classList.toggle('gulir-berita-ujung', diUjung || !bisaGulir);
                    // Petunjuk geser hilang begitu kotak digeser (keputusan
                    // Ahmad 22 Des 2026) dan tidak muncul lagi di halaman ini.
                    if (gulir.scrollTop > 8) {
                        bungkus.classList.add('gulir-berita-digeser');
                    }
                }
                gulir.addEventListener('scroll', perbarui, { passive: true });
                window.addEventListener('resize', perbarui);
                perbarui();
                /* Bawah Berita sejajar sidebar kanan desktop (keputusan
                   Dil 22 Des 2026): tinggi area gulir disesuaikan agar
                   tepi bawah kolom Berita (tombol Lihat semua berita)
                   sejajar tepi bawah isi sidebar kanan, tanpa ruang
                   kosong di bawahnya. Dihitung dari ukuran nyata dan
                   diulang saat sidebar berubah tinggi (agenda/aparatur/
                   sholat/cuaca/lokasi), jadi tidak dikunci angka tetap.
                   Batas bawah 716px seperti sebelumnya; mobile tidak
                   diubah (tinggi inline dibersihkan). */
                /* Sidebar kanan ada sesudah kolom ini di DOM, jadi dicari
                   saat fungsi dipanggil, bukan saat skrip pertama jalan. */
                var kanan = null;
                var kananDiamati = false;
                var mqDesktop = window.matchMedia('(min-width: 992px)');
                function sejajarkan() {
                    if (!kanan) kanan = document.querySelector('.beranda-kanan');
                    if (kanan && !kananDiamati && window.ResizeObserver) {
                        new ResizeObserver(sejajarkan).observe(kanan);
                        kananDiamati = true;
                    }
                    if (!kanan || !mqDesktop.matches) {
                        gulir.style.height = '';
                        gulir.style.maxHeight = '';
                        perbarui();
                        return;
                    }
                    var lihat = document.querySelector('.lihat-semua-berita');
                    if (!lihat) return;
                    var bawahKanan = kanan.getBoundingClientRect().bottom;
                    var anak = kanan.children;
                    for (var i = 0; i < anak.length; i++) {
                        var r = anak[i].getBoundingClientRect();
                        if (r.height > 0 && r.bottom > bawahKanan) bawahKanan = r.bottom;
                    }
                    var selisih = bawahKanan - lihat.getBoundingClientRect().bottom;
                    if (Math.abs(selisih) < 1) { perbarui(); return; }
                    var tinggi = Math.max(716, gulir.clientHeight + selisih);
                    gulir.style.height = tinggi + 'px';
                    gulir.style.maxHeight = tinggi + 'px';
                    perbarui();
                }
                window.addEventListener('resize', sejajarkan);
                window.addEventListener('load', sejajarkan);
                if (mqDesktop.addEventListener) mqDesktop.addEventListener('change', sejajarkan);
                else if (mqDesktop.addListener) mqDesktop.addListener(sejajarkan);
                sejajarkan();
                setTimeout(sejajarkan, 600);
            })();
            </script>
            @endif
            @if ($beranda)
                @php $kat_pertama = !empty($menu_kiri) ? collect($menu_kiri)->first() : null; @endphp
                @if ($kat_pertama)
                    <p class="lihat-semua-berita"><a href="{{ ci_route('artikel/kategori/' . $kat_pertama['slug']) }}">Lihat semua berita <i class="fa fa-arrow-right" aria-hidden="true"></i></a></p>
                @endif
            @else
                @include('theme::commons.page')
            @endif
        @else
            @include('theme::partials.artikel.empty', ['title' => $title])
        @endif
    </div>
@endsection
