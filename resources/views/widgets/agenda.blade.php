@push('styles')
    <style type="text/css">
        #agenda .tab-content {
            margin-top: 0px;
        }
    </style>
@endpush

@php
    $bulan_singkat = ['JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGU', 'SEP', 'OKT', 'NOV', 'DES'];
    $kelompok_agenda = [
        'hari-ini' => ['label' => 'Hari ini', 'daftar' => $hari_ini ?? []],
        'yad' => ['label' => 'Mendatang', 'daftar' => $yad ?? []],
        'lama' => ['label' => 'Lama', 'daftar' => $lama ?? []],
    ];
    // Hanya kelompok yang berisi yang tampil; yang pertama berisi jadi tab aktif.
    $kelompok_agenda = array_filter($kelompok_agenda, fn ($k) => count($k['daftar']) > 0);
    $tab_aktif = array_key_first($kelompok_agenda);
@endphp

<div class="single_bottom_rightbar">
    <h2><i class="fa fa-calendar"></i>&ensp;{{ $judul_widget }}</h2>
    <p class="subjudul-bagian">Jadwal kegiatan pemerintahan desa dan kolaborasi KKN Kelompok 46 Unsil.</p>
    <div id="agenda" class="box-body">
        @if (count($kelompok_agenda) > 0)
            <ul class="nav nav-tabs" role="tablist">
                @foreach ($kelompok_agenda as $id => $kelompok)
                    <li class="{{ $id === $tab_aktif ? 'active' : '' }}" role="presentation">
                        <a data-toggle="tab" href="#{{ $id }}" role="tab">{{ $kelompok['label'] }}</a>
                    </li>
                @endforeach
            </ul>
            <div class="tab-content">
                @foreach ($kelompok_agenda as $id => $kelompok)
                    <div id="{{ $id }}" class="tab-pane fade {{ $id === $tab_aktif ? 'in active' : '' }}" role="tabpanel">
                        {{-- Batas gulir Agenda (keputusan Dil 22 Des 2026):
                             daftar tiap tab dibatasi sekitar 3 kartu dengan
                             gulir di dalam kotaknya, agar agenda sebanyak
                             apa pun tidak menumpuk mendorong Berita/widget
                             sidebar. Tinggi persisnya dihitung skrip di
                             bawah dari 3 kartu pertama + intipan kartu
                             berikutnya; isi sedikit tingginya menyesuaikan. --}}
                        <div class="bungkus-gulir-agenda">
                        <div class="gulir-agenda" tabindex="0" aria-label="Daftar agenda {{ $kelompok['label'] }}, dapat digeser ke bawah">
                        <div class="agenda-list">
                            @foreach ($kelompok['daftar'] as $agenda)
                                @php $tgl = strtotime($agenda['tgl_agenda']); @endphp
                                <article class="agenda-card">
                                    <time class="date-badge" datetime="{{ date('Y-m-d', $tgl) }}">
                                        <span class="month">{{ $bulan_singkat[date('n', $tgl) - 1] }}</span>
                                        <span class="day">{{ date('j', $tgl) }}</span>
                                        <span class="year">{{ date('Y', $tgl) }}</span>
                                    </time>
                                    <div class="agenda-body">
                                        <h4><a href="{{ site_url('artikel/' . buat_slug($agenda)) }}">{{ $agenda['judul'] }}</a></h4>
                                        <div class="agenda-meta-row">
                                            @if (!empty($agenda['lokasi_kegiatan']))
                                                <span class="agenda-meta-item"><i class="fa fa-map-marker" aria-hidden="true"></i> {{ $agenda['lokasi_kegiatan'] }}</span>
                                            @endif
                                            @if (!empty($agenda['koordinator_kegiatan']))
                                                <span class="agenda-meta-item"><i class="fa fa-users" aria-hidden="true"></i> {{ $agenda['koordinator_kegiatan'] }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                        </div>
                        @if (count($kelompok['daftar']) > 1)
                            <span class="petunjuk-gulir-agenda" aria-hidden="true"><i class="fa fa-angle-down"></i> Geser untuk agenda lainnya</span>
                        @endif
                        </div>
                    </div>
                @endforeach
            </div>
            <script>
            (function () {
                var bungkusDaftar = document.querySelectorAll('#agenda .bungkus-gulir-agenda');
                if (!bungkusDaftar.length) return;

                function aturSatu(bungkus) {
                    var gulir = bungkus.querySelector('.gulir-agenda');
                    if (!gulir) return;
                    var kartu = gulir.querySelectorAll('.agenda-card');
                    /* Batas sekitar 3 kartu utuh + intipan kartu
                       berikutnya, dihitung dari ukuran nyata agar pas
                       di mobile, sidebar desktop, dan teks diperbesar.
                       Isi 3 ke bawah: tinggi menyesuaikan, tanpa gulir. */
                    if (kartu.length > 3 && gulir.clientHeight > 0) {
                        var awal = kartu[0].getBoundingClientRect().top;
                        var akhir = kartu[2].getBoundingClientRect().bottom;
                        /* Teks diperbesar memakai zoom pada body, jadi
                           ukuran rect ikut membesar; bagi faktor zoom
                           agar max-height CSS tidak ter-zoom dua kali. */
                        var faktor = kartu[0].offsetHeight > 0
                            ? kartu[0].getBoundingClientRect().height / kartu[0].offsetHeight
                            : 1;
                        if (!faktor || faktor < 0.5 || faktor > 2) faktor = 1;
                        var batas = Math.round((akhir - awal) / faktor + 36) + 'px';
                        if (gulir.style.maxHeight !== batas) {
                            gulir.style.maxHeight = batas;
                        }
                    } else if (gulir.style.maxHeight) {
                        gulir.style.maxHeight = '';
                    }
                    var bisaGulir = gulir.scrollHeight > gulir.clientHeight + 8;
                    var diUjung = gulir.scrollTop + gulir.clientHeight >= gulir.scrollHeight - 8;
                    bungkus.classList.toggle('gulir-agenda-bisa', bisaGulir);
                    bungkus.classList.toggle('gulir-agenda-ujung', diUjung || !bisaGulir);
                    if (gulir.scrollTop > 8) {
                        bungkus.classList.add('gulir-agenda-digeser');
                    }
                }

                function aturSemua() {
                    bungkusDaftar.forEach(aturSatu);
                }

                bungkusDaftar.forEach(function (bungkus) {
                    var gulir = bungkus.querySelector('.gulir-agenda');
                    if (!gulir) return;
                    gulir.addEventListener('scroll', function () { aturSatu(bungkus); }, { passive: true });
                    if (window.ResizeObserver) {
                        new ResizeObserver(function () { aturSatu(bungkus); }).observe(gulir);
                    }
                });

                /* Ganti tab: daftar tab itu kembali ke atas dan
                   petunjuknya dinilai ulang untuk tab tersebut. */
                document.querySelectorAll('#agenda .nav-tabs a[data-toggle="tab"]').forEach(function (tautan) {
                    tautan.addEventListener('click', function () {
                        var pane = document.querySelector(tautan.getAttribute('href'));
                        if (!pane) return;
                        var bungkus = pane.querySelector('.bungkus-gulir-agenda');
                        var gulir = pane.querySelector('.gulir-agenda');
                        if (gulir) gulir.scrollTop = 0;
                        if (bungkus) bungkus.classList.remove('gulir-agenda-digeser');
                        setTimeout(aturSemua, 60);
                        setTimeout(aturSemua, 350);
                    });
                });

                window.addEventListener('resize', aturSemua);
                /* Ukuran teks aksesibilitas berubah: hitung ulang batas. */
                if (window.MutationObserver) {
                    new MutationObserver(function () { setTimeout(aturSemua, 60); })
                        .observe(document.documentElement, { attributes: true, attributeFilter: ['data-akses-teks'] });
                }
                if (document.fonts && document.fonts.ready) {
                    document.fonts.ready.then(aturSemua);
                }
                aturSemua();
                setTimeout(aturSemua, 400);
            })();
            </script>
        @else
            <p class="agenda-kosong">Belum ada agenda. Kegiatan desa yang dijadwalkan akan muncul di sini.</p>
        @endif
    </div>
</div>
