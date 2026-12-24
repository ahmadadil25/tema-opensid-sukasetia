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
    <p class="subjudul-bagian">Jadwal kegiatan Pemerintah Desa Sukasetia untuk warga.</p>
    <div id="agenda" class="box-body">
        @if (count($kelompok_agenda) > 0)
            <ul class="nav nav-tabs" role="tablist">
                @foreach ($kelompok_agenda as $id => $kelompok)
                    <li class="{{ $id === $tab_aktif ? 'active' : '' }}" role="presentation">
                        <a data-toggle="tab" href="#{{ $id }}" role="tab" aria-selected="{{ $id === $tab_aktif ? 'true' : 'false' }}">{{ $kelompok['label'] }}</a>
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
                             berikutnya. Tinggi wadahnya tetap sama untuk
                             semua tab (keputusan Dil 23 Des 2026) agar isi
                             di bawah Agenda tidak bergerak naik-turun saat
                             tab berganti otomatis; tab berisi sedikit
                             tidak menyusut. --}}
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

                /* Tinggi wadah daftar tetap sama untuk semua tab
                   (keputusan Dil 23 Des 2026): tab berganti otomatis
                   tiap 5 detik, jadi tinggi yang beda antar tab membuat
                   isi di bawah Agenda (Berita di mobile, widget sidebar
                   di desktop) bergerak naik-turun terus. Targetnya
                   tinggi tab tertinggi, dibatasi sekitar 3 kartu utuh +
                   intipan kartu berikutnya; tab berisi banyak tetap
                   gulir di dalam, tab berisi sedikit ruangnya sama
                   tidak menyusut. Dihitung ulang saat lebar/teks
                   berubah, sama antar tab pada keadaan yang sama. */
                function ukurPane(pane) {
                    var gulir = pane.querySelector('.gulir-agenda');
                    var daftar = pane.querySelector('.agenda-list');
                    var kartu = pane.querySelectorAll('.agenda-card');
                    if (!gulir || !daftar || !kartu.length) return 0;
                    /* Pane tab yang tidak aktif disembunyikan Bootstrap;
                       ukur dengan menampilkannya sesaat tak terlihat
                       selebar wadahnya, lalu kembalikan persis. */
                    var tersembunyi = getComputedStyle(pane).display === 'none';
                    var gayaLama = pane.getAttribute('style');
                    if (tersembunyi) {
                        var lebar = pane.parentNode ? pane.parentNode.clientWidth : 0;
                        pane.style.display = 'block';
                        pane.style.visibility = 'hidden';
                        pane.style.position = 'absolute';
                        pane.style.left = '-9999px';
                        pane.style.top = '0';
                        if (lebar) pane.style.width = lebar + 'px';
                    }
                    var celah = parseFloat(getComputedStyle(daftar).rowGap) || 0;
                    var gayaGulir = getComputedStyle(gulir);
                    var bantalan = (parseFloat(gayaGulir.paddingTop) || 0)
                        + (parseFloat(gayaGulir.paddingBottom) || 0);
                    var tinggiKartu = [];
                    kartu.forEach(function (k) { tinggiKartu.push(k.offsetHeight); });
                    /* Ukur isi sebenarnya dari scrollHeight sesudah
                       batas tinggi dilepas sesaat: hitungan manual
                       kartu+celah+bantalan meleset sekitar 8px dari
                       isi asli (margin daftar/kartu), membuat tab
                       Mendatang bisa digulir 8px tidak berguna dan
                       scrollbarnya muncul sendiri. */
                    var tinggiLama = gulir.style.height;
                    var maksLama = gulir.style.maxHeight;
                    gulir.style.height = 'auto';
                    gulir.style.maxHeight = 'none';
                    var isi = gulir.scrollHeight;
                    gulir.style.height = tinggiLama;
                    gulir.style.maxHeight = maksLama;
                    var batas = isi;
                    if (tinggiKartu.length > 3) {
                        batas = tinggiKartu[0] + tinggiKartu[1] + tinggiKartu[2]
                            + celah * 2 + 36 + bantalan;
                    }
                    if (tersembunyi) {
                        if (gayaLama === null) pane.removeAttribute('style');
                        else pane.setAttribute('style', gayaLama);
                    }
                    return Math.min(isi, batas);
                }

                function perbaruiPetunjuk(bungkus) {
                    var gulir = bungkus.querySelector('.gulir-agenda');
                    if (!gulir) return;
                    var bisaGulir = gulir.scrollHeight > gulir.clientHeight + 24;
                    var diUjung = gulir.scrollTop + gulir.clientHeight >= gulir.scrollHeight - 8;
                    bungkus.classList.toggle('gulir-agenda-bisa', bisaGulir);
                    bungkus.classList.toggle('gulir-agenda-ujung', diUjung || !bisaGulir);
                    if (gulir.scrollTop > 8) {
                        bungkus.classList.add('gulir-agenda-digeser');
                    }
                }

                function aturSatu(bungkus) {
                    perbaruiPetunjuk(bungkus);
                }

                var tinggiTetapAgenda = 0;
                var kunciTinggiAgenda = '';
                function aturSemua(paksa) {
                    /* Tinggi hanya dihitung ulang bila lebar wadah
                       atau ukuran teks berubah, bukan tiap ganti tab:
                       pengukuran pane tersembunyi kurang akurat dan
                       hitungan ulang saat tab berganti membuat tinggi
                       antar tab beda lagi (313 vs 290) sehingga isi
                       di bawah Agenda tetap bergerak. */
                    var wadah = document.getElementById('agenda');
                    var kunci = (wadah ? wadah.clientWidth : 0) + '|'
                        + (document.documentElement.getAttribute('data-akses-teks') || '');
                    if (!paksa && kunci === kunciTinggiAgenda && tinggiTetapAgenda > 0) {
                        bungkusDaftar.forEach(perbaruiPetunjuk);
                        return;
                    }
                    kunciTinggiAgenda = kunci;
                    var target = 0;
                    document.querySelectorAll('#agenda .tab-pane').forEach(function (pane) {
                        target = Math.max(target, ukurPane(pane));
                    });
                    if (target > 0) {
                        /* Bantalan ekstra 12px: isi tab tertinggi pas
                           di dalam wadah, tidak ada sisa gulir kecil
                           yang tidak berguna. */
                        target = Math.round(target) + 12;
                        if (target !== tinggiTetapAgenda) {
                            tinggiTetapAgenda = target;
                            bungkusDaftar.forEach(function (bungkus) {
                                var gulir = bungkus.querySelector('.gulir-agenda');
                                if (!gulir) return;
                                gulir.style.height = target + 'px';
                                gulir.style.maxHeight = target + 'px';
                            });
                        }
                    }
                    bungkusDaftar.forEach(perbaruiPetunjuk);
                }


                /* Animasi kartu Agenda (keputusan Dil 23 Des 2026):
                   kartu yang terlihat muncul memudar + naik halus
                   bergantian saat bagian Agenda pertama masuk layar
                   dan saat ganti tab. Hanya 4 kartu pertama (3 utuh +
                   intipan) yang dianimasikan agar kartu di bawah batas
                   gulir tidak bergerak aneh saat digeser. Kurangi
                   animasi aksesibilitas / prefers-reduced-motion:
                   kartu langsung tampil tanpa kelas animasi. Tanpa JS
                   kartu tetap terlihat karena kelasnya dari sini. */
                var kurangiAnimasi = window.__aksesKurangiAnimasi
                    || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

                function siapkanAnimasi(pane) {
                    if (kurangiAnimasi || !pane) return [];
                    var kartu = Array.prototype.slice.call(pane.querySelectorAll('.agenda-card'), 0, 4);
                    kartu.forEach(function (k, i) {
                        k.classList.remove('agenda-animasi-masuk');
                        k.style.setProperty('--agenda-tunda', (i * 70) + 'ms');
                        k.classList.add('agenda-siap-animasi');
                    });
                    return kartu;
                }

                var tokenAnimasiKartu = 0;
                function jalankanAnimasi(kartu) {
                    if (!kartu.length) return;
                    var token = ++tokenAnimasiKartu;
                    /* Paksa reflow agar keadaan awal terdaftar sebelum
                       transisi masuk dimulai. */
                    void kartu[0].offsetHeight;
                    window.requestAnimationFrame(function () {
                        kartu.forEach(function (k) { k.classList.add('agenda-animasi-masuk'); });
                    });
                    setTimeout(function () {
                        if (token !== tokenAnimasiKartu) return;
                        kartu.forEach(function (k) {
                            k.classList.remove('agenda-siap-animasi', 'agenda-animasi-masuk');
                            k.style.removeProperty('--agenda-tunda');
                        });
                        aturSemua();
                    }, 700);
                }

                /* Sakelar Kurangi animasi dinyalakan di tengah halaman:
                   kartu agenda langsung tampil, animasi dibatalkan. */
                document.addEventListener('akses-animasi', function (e) {
                    if (!(e.detail && e.detail.aktif)) {
                        /* Dimatikan kembali: animasi kartu/tab dan tab
                           otomatis hidup lagi tanpa muat ulang, kecuali
                           prefers-reduced-motion sistem masih menyala. */
                        kurangiAnimasi = !!(window.matchMedia
                            && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
                        if (!kurangiAnimasi) {
                            var daftarTabHidup = document.querySelector('#agenda .nav-tabs');
                            if (daftarTabHidup) daftarTabHidup.classList.remove('tab-indikator-diam');
                            if (typeof jadwalkanOtomatis === 'function') jadwalkanOtomatis();
                        }
                        return;
                    }
                    kurangiAnimasi = true;
                    if (typeof hentikanOtomatis === 'function') hentikanOtomatis();
                    document.querySelectorAll('#agenda .agenda-card').forEach(function (k) {
                        k.classList.remove('agenda-siap-animasi', 'agenda-animasi-masuk');
                        k.style.removeProperty('--agenda-tunda');
                    });
                    document.querySelectorAll('#agenda .nav-tabs > li').forEach(function (li) {
                        li.classList.remove('tab-agenda-siap', 'tab-agenda-masuk');
                        li.style.removeProperty('--tab-agenda-tunda');
                    });
                    var daftarTab = document.querySelector('#agenda .nav-tabs');
                    if (daftarTab) daftarTab.classList.add('tab-indikator-diam');
                });

                /* Animasi tab Agenda tampil satu persatu (keputusan
                   Dil 23 Des 2026): tombol tab yang terlihat (Hari
                   ini/Mendatang/Lama sesuai isi) muncul memudar + naik
                   berurutan saat bagian Agenda pertama masuk layar,
                   sekali saja, lalu kartu menyusul bergantian.
                   Penanda aktif berupa pil yang meluncur mengikuti tab
                   terpilih. Tanpa JS tab tetap terlihat; kurangi
                   animasi: tab langsung tampil, penanda langsung
                   pindah tanpa meluncur. */
                var daftarTabAgenda = document.querySelector('#agenda .nav-tabs');
                var itemTabAgenda = daftarTabAgenda
                    ? Array.prototype.slice.call(daftarTabAgenda.querySelectorAll(':scope > li'))
                    : [];
                var indikatorTab = null;

                function pindahIndikator(item, diam) {
                    if (!daftarTabAgenda || !indikatorTab || !item) return;
                    if (diam) daftarTabAgenda.classList.add('tab-indikator-diam');
                    indikatorTab.style.width = item.offsetWidth + 'px';
                    indikatorTab.style.height = item.offsetHeight + 'px';
                    indikatorTab.style.transform = 'translate(' + item.offsetLeft + 'px,' + item.offsetTop + 'px)';
                    if (diam) {
                        void indikatorTab.offsetHeight;
                        window.requestAnimationFrame(function () {
                            if (!kurangiAnimasi) daftarTabAgenda.classList.remove('tab-indikator-diam');
                        });
                    }
                }

                function itemTabAktif() {
                    return daftarTabAgenda ? daftarTabAgenda.querySelector(':scope > li.active') : null;
                }

                if (daftarTabAgenda && itemTabAgenda.length) {
                    indikatorTab = document.createElement('span');
                    indikatorTab.className = 'indikator-tab-agenda';
                    indikatorTab.setAttribute('aria-hidden', 'true');
                    daftarTabAgenda.insertBefore(indikatorTab, daftarTabAgenda.firstChild);
                    pindahIndikator(itemTabAktif(), true);
                    if (kurangiAnimasi) {
                        daftarTabAgenda.classList.add('tab-indikator-aktif', 'tab-indikator-diam');
                    } else {
                        itemTabAgenda.forEach(function (li, i) {
                            li.style.setProperty('--tab-agenda-tunda', (i * 110) + 'ms');
                            li.classList.add('tab-agenda-siap');
                        });
                    }
                }

                function jalankanAnimasiTab() {
                    if (!daftarTabAgenda || kurangiAnimasi) return;
                    void daftarTabAgenda.offsetHeight;
                    window.requestAnimationFrame(function () {
                        itemTabAgenda.forEach(function (li) { li.classList.add('tab-agenda-masuk'); });
                        /* Pil penanda muncul mengikuti tab aktifnya. */
                        var aktif = itemTabAktif();
                        var urutanAktif = aktif ? itemTabAgenda.indexOf(aktif) : 0;
                        if (indikatorTab) indikatorTab.style.transitionDelay = '0ms,0ms,0ms,' + (urutanAktif * 110) + 'ms';
                        daftarTabAgenda.classList.add('tab-indikator-aktif');
                    });
                    setTimeout(function () {
                        itemTabAgenda.forEach(function (li) {
                            li.classList.remove('tab-agenda-siap', 'tab-agenda-masuk');
                            li.style.removeProperty('--tab-agenda-tunda');
                        });
                        if (indikatorTab) indikatorTab.style.transitionDelay = '';
                        pindahIndikator(itemTabAktif(), true);
                    }, itemTabAgenda.length * 110 + 600);
                }

                var paneAktif = document.querySelector('#agenda .tab-pane.active');
                var kartuAwal = siapkanAnimasi(paneAktif);
                var wadahAgenda = document.getElementById('agenda');
                function mulaiAnimasiAgenda() {
                    jalankanAnimasiTab();
                    /* Kartu menyusul sesudah tab tampil satu persatu. */
                    var tundaKartu = kurangiAnimasi ? 0 : itemTabAgenda.length * 110 + 120;
                    setTimeout(function () { jalankanAnimasi(kartuAwal); }, tundaKartu);
                }
                if (wadahAgenda && (kartuAwal.length || itemTabAgenda.length)) {
                    if (window.IntersectionObserver) {
                        var pengamat = new IntersectionObserver(function (entri) {
                            if (entri[0].isIntersecting) {
                                pengamat.disconnect();
                                mulaiAnimasiAgenda();
                            }
                        }, { threshold: 0.15 });
                        pengamat.observe(wadahAgenda);
                    } else {
                        mulaiAnimasiAgenda();
                    }
                }

                bungkusDaftar.forEach(function (bungkus) {
                    var gulir = bungkus.querySelector('.gulir-agenda');
                    if (!gulir) return;
                    gulir.addEventListener('scroll', function () { aturSatu(bungkus); }, { passive: true });
                    if (window.ResizeObserver) {
                        /* Lebar wadah berubah (Agenda dipindah ke kolom
                           kiri di mobile, jendela diubah): hitung ulang
                           tinggi tetapnya, sama untuk semua tab. Hanya
                           perubahan lebar, perubahan tinggi akibat
                           penetapan target/pindah tab tidak memicu
                           hitungan ulang. */
                        var lebarTerakhir = gulir.clientWidth;
                        new ResizeObserver(function () {
                            if (Math.abs(gulir.clientWidth - lebarTerakhir) > 1) {
                                lebarTerakhir = gulir.clientWidth;
                                aturSemua();
                            }
                        }).observe(gulir);
                    }
                });

                /* Tab Agenda berganti otomatis (keputusan Dil 23 Des
                   2026): tiap 5 detik pindah berurutan di antara tab
                   yang tampil/berisi, hanya saat bagian Agenda
                   terlihat dan tab browser aktif. Berhenti sementara
                   saat disentuh/diarahkan kursor/fokus/digeser, dan
                   berhenti sampai halaman dimuat ulang sesudah
                   pengguna mengetuk tab sendiri agar tidak melawan
                   pilihannya. Tab yang sudah aktif diketuk berkali-
                   kali tidak mengulang animasi, penanda diam, daftar
                   tidak kembali ke atas. Kurangi animasi: tidak ada
                   pergantian otomatis. Pergantian tidak mencuri fokus
                   dan tidak diumumkan ke pembaca layar. */
                var tautanTabAgenda = Array.prototype.slice.call(
                    document.querySelectorAll('#agenda .nav-tabs a[data-toggle="tab"]'));
                var timerOtomatis = null;
                var timerKartuTab = null;
                var otomatisDihentikanManual = false;
                var agendaTerlihat = false;
                var kursorDiAgenda = false;
                var fokusDiAgenda = false;
                var sentuhDiAgenda = false;
                var pindahOtomatis = false;
                var abaikanGulirSampai = 0;

                function bolehOtomatis() {
                    return !kurangiAnimasi && !otomatisDihentikanManual
                        && tautanTabAgenda.length > 1 && agendaTerlihat
                        && !document.hidden && !kursorDiAgenda
                        && !fokusDiAgenda && !sentuhDiAgenda;
                }
                function hentikanOtomatis() {
                    if (timerOtomatis) { clearTimeout(timerOtomatis); timerOtomatis = null; }
                }
                function jadwalkanOtomatis() {
                    hentikanOtomatis();
                    if (!bolehOtomatis()) return;
                    timerOtomatis = setTimeout(function () {
                        timerOtomatis = null;
                        if (!bolehOtomatis()) return;
                        var aktif = itemTabAktif();
                        var urutan = aktif ? itemTabAgenda.indexOf(aktif) : -1;
                        var berikut = tautanTabAgenda[(urutan + 1) % tautanTabAgenda.length];
                        if (berikut) {
                            pindahOtomatis = true;
                            berikut.click();
                            pindahOtomatis = false;
                        }
                        jadwalkanOtomatis();
                    }, 5000);
                }
                /* Interaksi pengguna menggeser hitung mundur dari awal. */
                function tundaOtomatis() {
                    if (bolehOtomatis()) jadwalkanOtomatis();
                    else hentikanOtomatis();
                }

                if (wadahAgenda) {
                    wadahAgenda.addEventListener('mouseenter', function () { kursorDiAgenda = true; hentikanOtomatis(); });
                    wadahAgenda.addEventListener('mouseleave', function () { kursorDiAgenda = false; jadwalkanOtomatis(); });
                    wadahAgenda.addEventListener('focusin', function () { fokusDiAgenda = true; hentikanOtomatis(); });
                    wadahAgenda.addEventListener('focusout', function (e) {
                        if (!wadahAgenda.contains(e.relatedTarget)) { fokusDiAgenda = false; jadwalkanOtomatis(); }
                    });
                    wadahAgenda.addEventListener('touchstart', function () { sentuhDiAgenda = true; hentikanOtomatis(); }, { passive: true });
                    wadahAgenda.addEventListener('touchend', function () { sentuhDiAgenda = false; jadwalkanOtomatis(); }, { passive: true });
                    wadahAgenda.addEventListener('touchcancel', function () { sentuhDiAgenda = false; jadwalkanOtomatis(); }, { passive: true });
                    if (window.IntersectionObserver) {
                        new IntersectionObserver(function (entri) {
                            agendaTerlihat = entri[0].isIntersecting;
                            if (agendaTerlihat) jadwalkanOtomatis();
                            else hentikanOtomatis();
                        }, { threshold: 0.15 }).observe(wadahAgenda);
                    } else {
                        agendaTerlihat = true;
                        jadwalkanOtomatis();
                    }
                }
                document.addEventListener('visibilitychange', function () {
                    if (document.hidden) hentikanOtomatis();
                    else jadwalkanOtomatis();
                });
                /* Menggeser daftar kartu menunda pergantian berikutnya;
                   reset daftar saat pindah tab tidak ikut menunda. */
                bungkusDaftar.forEach(function (bungkus) {
                    var gulir = bungkus.querySelector('.gulir-agenda');
                    if (!gulir) return;
                    gulir.addEventListener('scroll', function () {
                        if (Date.now() < abaikanGulirSampai) return;
                        tundaOtomatis();
                    }, { passive: true });
                });

                /* Ganti tab: daftar tab itu kembali ke atas dan
                   petunjuknya dinilai ulang untuk tab tersebut. */
                tautanTabAgenda.forEach(function (tautan) {
                    tautan.addEventListener('click', function () {
                        /* Tab yang sudah aktif: jangan ulangi apa pun. */
                        if (tautan.parentNode.classList.contains('active')) return;
                        if (!pindahOtomatis) {
                            /* Pilihan pengguna sendiri: otomatis berhenti
                               sampai halaman dimuat ulang. */
                            otomatisDihentikanManual = true;
                            hentikanOtomatis();
                        }
                        var pane = document.querySelector(tautan.getAttribute('href'));
                        if (!pane) return;
                        tautanTabAgenda.forEach(function (t) {
                            t.setAttribute('aria-selected', t === tautan ? 'true' : 'false');
                        });
                        var bungkus = pane.querySelector('.bungkus-gulir-agenda');
                        var gulir = pane.querySelector('.gulir-agenda');
                        abaikanGulirSampai = Date.now() + 150;
                        if (gulir) gulir.scrollTop = 0;
                        if (bungkus) bungkus.classList.remove('gulir-agenda-digeser');
                        /* Penanda aktif meluncur ke tab terpilih. */
                        pindahIndikator(tautan.parentNode, kurangiAnimasi);
                        var kartuTab = siapkanAnimasi(pane);
                        /* Tunggu pane tab benar-benar tampil (transisi tab
                           Bootstrap) agar animasi kartunya terlihat, bukan
                           berjalan saat pane masih tersembunyi. Klik cepat
                           membatalkan jadwal kartu sebelumnya. */
                        if (timerKartuTab) clearTimeout(timerKartuTab);
                        timerKartuTab = setTimeout(function () { jalankanAnimasi(kartuTab); }, 200);
                        /* Tinggi tetap tidak dihitung ulang saat ganti
                           tab, cukup petunjuk gesernya dinilai ulang
                           sesudah pane tampil. */
                        setTimeout(function () { bungkusDaftar.forEach(perbaruiPetunjuk); }, 350);
                    });
                });

                var timerUbahUkuran = null;
                window.addEventListener('resize', function () {
                    aturSemua();
                    pindahIndikator(itemTabAktif(), true);
                    /* Ukuran akhir sesudah jendela berhenti diubah /
                       Agenda selesai dipindah antar kolom. */
                    if (timerUbahUkuran) clearTimeout(timerUbahUkuran);
                    timerUbahUkuran = setTimeout(function () {
                        aturSemua();
                        pindahIndikator(itemTabAktif(), true);
                    }, 350);
                });
                /* Ukuran teks aksesibilitas berubah: hitung ulang batas. */
                if (window.MutationObserver) {
                    new MutationObserver(function () { setTimeout(function () { aturSemua(); pindahIndikator(itemTabAktif(), true); }, 60); })
                        .observe(document.documentElement, { attributes: true, attributeFilter: ['data-akses-teks'] });
                }
                if (document.fonts && document.fonts.ready) {
                    document.fonts.ready.then(function () { aturSemua(true); pindahIndikator(itemTabAktif(), true); });
                }
                aturSemua();
                setTimeout(aturSemua, 400);
                setTimeout(aturSemua, 1200);
                window.addEventListener('load', function () { aturSemua(true); });
            })();
            </script>
        @else
            <p class="agenda-kosong">Belum ada agenda. Kegiatan desa yang dijadwalkan akan muncul di sini.</p>
        @endif
    </div>
</div>
