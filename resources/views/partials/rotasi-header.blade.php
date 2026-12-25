@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp
{{-- Rotasi info pojok kanan atas header mobile (keputusan Ahmad 22 Des
     2026): menggantikan hamburger navbar atas (menu sekarang dibuka dari
     bar bawah). Berganti tanggal+jam WIB, sholat berikutnya, dan cuaca
     Sukasetia. Sumber sholat/cuaca sama dengan kartu beranda
     (partials/hari-ini, yang tidak diubah); hasil fetch di-cache
     localStorage agar tidak mengambil data berat di tiap halaman.
     Hanya tampil <=767px (CSS desa-v8.css); desktop tidak berubah. --}}
@php
    $rotasi_zona = new DateTimeZone('Asia/Jakarta');
    $rotasi_kini = new DateTime('now', $rotasi_zona);
    $rotasi_hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', "Jum'at", 'Sabtu'];
    $rotasi_bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $rotasi_tanggal = $rotasi_hari[(int) $rotasi_kini->format('w')] . ', ' . $rotasi_kini->format('j')
        . ' ' . $rotasi_bulan[(int) $rotasi_kini->format('n') - 1] . ' ' . $rotasi_kini->format('Y');
    $rotasi_jam = $rotasi_kini->format('H.i') . ' WIB';
@endphp
<button type="button" class="rotasi-header" id="rotasi-header"
    aria-label="Info tanggal, jadwal sholat, dan cuaca. Ketuk untuk info berikutnya"
    title="Ketuk untuk info berikutnya">
    <i class="fa fa-calendar-o rotasi-ikon" id="rotasi-ikon" aria-hidden="true"></i>
    <img class="rotasi-ikon-cuaca" id="rotasi-ikon-cuaca" alt="" hidden>
    <span class="rotasi-isi" aria-hidden="true">
        <span class="rotasi-atas" id="rotasi-atas">{{ $rotasi_tanggal }}</span>
        <span class="rotasi-bawah" id="rotasi-bawah">{{ $rotasi_jam }}</span>
    </span>
</button>
<script>
    (function () {
        var kotak = document.getElementById('rotasi-header');
        if (!kotak) return;
        var ikon = document.getElementById('rotasi-ikon');
        var ikonCuacaImg = document.getElementById('rotasi-ikon-cuaca');
        var atas = document.getElementById('rotasi-atas');
        var bawah = document.getElementById('rotasi-bawah');
        var zona = 'Asia/Jakarta';
        var hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', "Jum'at", 'Sabtu'];
        var bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        function sekarangJakarta() { return new Date(new Date().toLocaleString('en-US', { timeZone: zona })); }
        function dua(n) { return String(n).padStart(2, '0'); }
        function slideJam() {
            var kini = sekarangJakarta();
            return {
                jenis: 'jam',
                ikon: 'fa-calendar-o',
                atas: hari[kini.getDay()] + ', ' + kini.getDate() + ' ' + bulan[kini.getMonth()] + ' ' + kini.getFullYear(),
                bawah: dua(kini.getHours()) + '.' + dua(kini.getMinutes()) + ' WIB'
            };
        }
        var slide = [slideJam()];
        var indeks = 0;
        var mulai = false;
        function kurangiGerak() {
            return document.documentElement.classList.contains('akses-animasi')
                || !!window.__aksesKurangiAnimasi
                || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
        }
        function tampilkan(i, animasi) {
            indeks = ((i % slide.length) + slide.length) % slide.length;
            var tujuan = indeks;
            var s = slide[indeks];
            function pasang() {
                /* Slide jam selalu dihitung ulang tepat sebelum tampil,
                   bukan memakai data tersimpan dari pembaruan terakhir,
                   agar menitnya tidak pernah basi. */
                if (tujuan === 0) { slide[0] = slideJam(); s = slide[0]; }
                /* Slide sholat juga dihitung ulang dari jam realtime
                   tepat sebelum tampil: halaman yang dibiarkan terbuka
                   melewati waktu sholat langsung berganti ke sholat
                   berikutnya pada rotasi berikutnya, tanpa muat ulang.
                   Slide cuaca dicek umurnya, diambil ulang bila cache
                   30 menitnya sudah kedaluwarsa. */
                if (s.jenis === 'sholat' && timingsSholat) { slide[tujuan] = slideSholat(timingsSholat); s = slide[tujuan]; }
                if (s.jenis === 'cuaca') { segarkanSlideCuaca(); periksaCuaca(); s = slide[tujuan]; }
                ikon.className = 'fa ' + s.ikon + ' rotasi-ikon';
                /* Slide cuaca memakai ikon Meteocons beranimasi bila
                   sudah termuat (versi diam saat Kurangi animasi);
                   selain itu ikon Font Awesome lama. Data tetap BMKG. */
                var alamatCuaca = s.jenis === 'cuaca' && s.nama
                    ? alamatMeteocons(s.nama, kurangiGerak()) : null;
                if (alamatCuaca && gambarCuacaSiap[alamatCuaca] !== true && gambarCuacaSiap[alamatCuaca] !== false) {
                    /* Ikon masih dimuat: cadangan bawaan tema ditahan
                       agar tidak berkedip, ruangnya tetap. */
                    siapkanGambarCuaca(alamatCuaca);
                    if (ikonCuacaImg) ikonCuacaImg.hidden = true;
                    ikon.hidden = false;
                    ikon.style.visibility = 'hidden';
                } else if (alamatCuaca && gambarCuacaSiap[alamatCuaca] === true && ikonCuacaImg) {
                    if (ikonCuacaImg.dataset.alamat !== alamatCuaca) {
                        ikonCuacaImg.dataset.alamat = alamatCuaca;
                        ikonCuacaImg.src = alamatCuaca;
                    }
                    ikonCuacaImg.alt = 'Ikon cuaca ' + s.kondisi;
                    ikonCuacaImg.title = 'Cuaca ' + s.kondisi + ' \u00b7 data BMKG, ikon Meteocons';
                    ikonCuacaImg.hidden = false;
                    ikon.hidden = true;
                    ikon.style.visibility = '';
                } else {
                    if (ikonCuacaImg) ikonCuacaImg.hidden = true;
                    ikon.hidden = false;
                    ikon.style.visibility = '';
                }
                atas.textContent = s.atas;
                bawah.textContent = s.bawah;
                kotak.classList.remove('rotasi-ganti');
            }
            if (animasi && !kurangiGerak()) {
                kotak.classList.add('rotasi-ganti');
                setTimeout(pasang, 220);
            } else {
                pasang();
            }
        }
        var tanggalTerakhir = null;
        function segarkanJam() {
            slide[0] = slideJam();
            /* Lewat tengah malam tanggal ikut berganti dan jadwal
               sholat hari baru dimuat ulang. */
            var kini = sekarangJakarta();
            var tanggal = kini.getFullYear() + '-' + dua(kini.getMonth() + 1) + '-' + dua(kini.getDate());
            if (tanggalTerakhir && tanggalTerakhir !== tanggal && mulai) muatSholat();
            tanggalTerakhir = tanggal;
            if (mulai) periksaCuaca();
            if (indeks === 0) tampilkan(0, false);
            else if (slide[indeks] && slide[indeks].jenis === 'sholat') tampilkan(indeks, false);
            else if (slide[indeks] && slide[indeks].jenis === 'cuaca') tampilkan(indeks, false);
        }
        var timerJam = null;
        function jadwalkanJam() {
            if (timerJam) clearTimeout(timerJam);
            /* Selaraskan ke pergantian menit berikutnya (detik/milidetik
               sama di semua zona, WIB tanpa DST), bukan interval tetap
               dari muat halaman yang membuat menit terlambat sampai
               belasan detik. Bantalan kecil agar sudah masuk menit baru. */
            var kini = new Date();
            var sisa = 60000 - (kini.getSeconds() * 1000 + kini.getMilliseconds()) + 50;
            timerJam = setTimeout(function () { segarkanJam(); jadwalkanJam(); }, sisa);
        }
        /* Sholat berikutnya: hitungan dan koordinat sama dengan kartu
           beranda (Aladhan metode 20 = Kemenag, Ashar Syafi'i). */
        function slideSholat(timings) {
            var daftar = [['Subuh', timings.Fajr], ['Dzuhur', timings.Dhuhr], ['Ashar', timings.Asr],
                ['Maghrib', timings.Maghrib], ['Isya', timings.Isha]];
            var kini = sekarangJakarta(), berikut = null;
            daftar.forEach(function (item) {
                var jam = String(item[1]).slice(0, 5), bagian = jam.split(':');
                var waktu = new Date(kini); waktu.setHours(+bagian[0], +bagian[1], 0, 0);
                if (!berikut && waktu > kini) berikut = { nama: item[0], jam: jam };
            });
            if (!berikut) berikut = { nama: 'Subuh besok', jam: String(daftar[0][1]).slice(0, 5) };
            /* Susunan meniru slide jam (nama di baris kecil, jam besar
               + WIB) agar "Sholat Subuh besok" tidak terpotong dan
               jamnya tidak hilang di ruang widget yang sempit. */
            return { jenis: 'sholat', ikon: 'fa-moon-o', atas: 'Sholat ' + berikut.nama, bawah: berikut.jam.replace(':', '.') + ' WIB' };
        }
        var timingsSholat = null;
        var sholatSedangAmbil = false;
        function muatSholat() {
            if (sholatSedangAmbil) return;
            var kini = sekarangJakarta();
            var tanggal = dua(kini.getDate()) + '-' + dua(kini.getMonth() + 1) + '-' + kini.getFullYear();
            function pakai(timings) {
                if (!timings || !timings.Fajr) return;
                timingsSholat = timings;
                slide.splice(1, slide.length > 1 && slide[1].jenis === 'sholat' ? 1 : 0, slideSholat(timings));
                if (slide[indeks] && slide[indeks].jenis === 'sholat') tampilkan(indeks, false);
            }
            try {
                var cache = JSON.parse(localStorage.getItem('rotasi-sholat-sukasetia') || 'null');
                if (cache && cache.tanggal === tanggal && cache.timings) { pakai(cache.timings); return; }
            } catch (e) {}
            sholatSedangAmbil = true;
            fetch('https://api.aladhan.com/v1/timings/' + tanggal + '?latitude=-7.23133369&longitude=108.13011257&method=20')
                .then(function (r) { return r.json(); })
                .then(function (hasil) {
                    var timings = hasil && hasil.data && hasil.data.timings;
                    if (!timings) return;
                    try { localStorage.setItem('rotasi-sholat-sukasetia', JSON.stringify({ tanggal: tanggal, timings: timings })); } catch (e) {}
                    pakai(timings);
                })
                .catch(function () { /* gagal: rotasi tanggal+jam dan cuaca saja */ })
                .then(function () { sholatSedangAmbil = false; });
        }
        /* Cuaca: BMKG adm4 sama dengan kartu beranda, cache 30 menit. */
        function ikonCuaca(kondisi) {
            if (/petir/i.test(kondisi)) return 'fa-bolt';
            if (/hujan/i.test(kondisi)) return 'fa-umbrella';
            if (/cerah/i.test(kondisi)) return 'fa-sun-o';
            return 'fa-cloud';
        }
        /* Keterangan BMKG dipendekkan agar muat di widget sempit tanpa
           terpotong; suhu selalu tampil, keterangan lengkapnya tetap
           ada di kartu cuaca beranda. */
        function kondisiSingkat(kondisi) {
            var k = String(kondisi).toLowerCase();
            if (k.indexOf('petir') >= 0) return 'Petir';
            if (k.indexOf('hujan') >= 0) return 'Hujan';
            if (k.indexOf('cerah') >= 0) return 'Cerah';
            if (k.indexOf('berawan') >= 0) return 'Berawan';
            if (k.indexOf('kabut') >= 0 || k.indexOf('kabur') >= 0) return 'Kabut';
            if (k.indexOf('asap') >= 0) return 'Asap';
            return kondisi;
        }
        /* Ikon Meteocons Fill (Bas Milius, MIT; berkas di
           assets/images/meteocons beserta lisensinya), beranimasi
           untuk slide cuaca, versi diam saat Kurangi animasi.
           Dimuat di latar dulu; slide baru memakainya sesudah
           termuat, gagal muat tetap ikon Font Awesome lama. */
        var basisMeteocons = '{{ theme_asset('images/meteocons/clear-day.svg') }}'.replace(/clear-day\.svg.*$/, '');
        function namaMeteocons(kondisi, malam) {
            var k = String(kondisi || '').toLowerCase();
            var akhiran = malam ? '-night' : '-day';
            if (k.indexOf('petir') >= 0) return k.indexOf('hujan') >= 0 ? 'thunderstorms-rain' : 'thunderstorms';
            if (k.indexOf('hujan ringan') >= 0) return 'drizzle';
            if (k.indexOf('hujan') >= 0) return 'rain';
            if (k.indexOf('kabut') >= 0) return 'fog';
            if (k.indexOf('asap') >= 0) return 'smoke';
            if (k.indexOf('kabur') >= 0) return 'haze';
            if (k.indexOf('berawan tebal') >= 0) return 'overcast' + akhiran;
            if (k.indexOf('cerah berawan') >= 0) return 'partly-cloudy' + akhiran;
            if (k.indexOf('cerah') >= 0) return 'clear' + akhiran;
            return 'cloudy';
        }
        function alamatMeteocons(nama, diam) {
            return basisMeteocons + (diam ? 'diam%2F' : '') + nama + '.svg';
        }
        var gambarCuacaSiap = {};
        function siapkanGambarCuaca(alamat) {
            if (!alamat || alamat in gambarCuacaSiap) return alamat;
            gambarCuacaSiap[alamat] = 'muat';
            var muat = new Image();
            muat.onload = function () {
                gambarCuacaSiap[alamat] = true;
                if (slide[indeks] && slide[indeks].jenis === 'cuaca') tampilkan(indeks, false);
            };
            muat.onerror = function () {
                gambarCuacaSiap[alamat] = false;
                if (slide[indeks] && slide[indeks].jenis === 'cuaca') tampilkan(indeks, false);
            };
            muat.src = alamat;
            return alamat;
        }
        function pakaiCuaca(suhu, kondisi, gambar, waktu, atasCuaca) {
            if (suhu === null || suhu === undefined || !kondisi) return;
            var malam = gambar && /-pm\.svg/.test(gambar) ? true
                : gambar && /-am\.svg/.test(gambar) ? false
                : (function () { var j = Number(String(waktu || '').slice(11, 13)); return j >= 18 || j < 6; })();
            var nama = namaMeteocons(kondisi, malam);
            siapkanGambarCuaca(alamatMeteocons(nama, kurangiGerak()));
            var s = { jenis: 'cuaca', ikon: ikonCuaca(kondisi), kondisi: kondisi, nama: nama, atas: atasCuaca || 'Cuaca Sukasetia', bawah: suhu + '° ' + kondisiSingkat(kondisi) };
            var ada = -1;
            slide.forEach(function (item, i) { if (item.jenis === 'cuaca') ada = i; });
            if (ada >= 0) slide[ada] = s; else slide.push(s);
            if (slide[indeks] && slide[indeks].jenis === 'cuaca') tampilkan(indeks, false);
        }
        var slotCuaca = null;
        var cuacaSedangSegar = false;
        /* Daftar slot BMKG disimpan di cache bersama kartu cuaca
           beranda dan digabung dengan data segar sebelum memilih.
           BMKG membuang slot yang sedang berjalan sesudah analisis
           barunya terbit (mis. pukul 09.50 respons segar langsung
           mulai slot 10.00); tanpa gabungan slide melompat ke slot
           berikutnya sebelum jamnya. Slot sama dimenangkan data
           segar; slot yang sudah jauh lewat dibuang. */
        function waktuSlotCuaca(slot) { return new Date(String(slot.local_datetime || '').replace(' ', 'T')); }
        function gabungSlotCuaca(lama, segar) {
            var kini = sekarangJakarta();
            function rapikan(daftarSlot) {
                var peta = {};
                (daftarSlot || []).forEach(function (slot) {
                    if (slot && slot.local_datetime) peta[slot.local_datetime] = slot;
                });
                return Object.keys(peta).map(function (kunci) { return peta[kunci]; })
                    .sort(function (a, b) { return waktuSlotCuaca(a) - waktuSlotCuaca(b); });
            }
            var daftarSegar = rapikan(segar);
            var daftar;
            if (daftarSegar.length) {
                /* Grid jam analisis BMKG bisa bergeser (mis. cache lama
                   10.00/13.00/16.00, data segar 11.00/14.00/17.00).
                   Slot lama masa depan yang tidak segrid dibuang agar
                   deret tidak selang-seling dua grid; yang dipertahankan
                   hanya slot lama yang sedang berjalan bila slot itu
                   hilang dari data segar (slot segar pertama masih di
                   masa depan), supaya tampilan tidak melompat sebelum
                   jam slot berikutnya. */
                var pertamaSegar = waktuSlotCuaca(daftarSegar[0]);
                var berjalan = null;
                if (pertamaSegar > kini) {
                    rapikan(lama).forEach(function (slot) {
                        var jam = waktuSlotCuaca(slot);
                        if (jam <= kini && jam < pertamaSegar) berjalan = slot;
                    });
                }
                daftar = (berjalan ? [berjalan] : []).concat(daftarSegar);
            } else {
                daftar = rapikan(lama);
            }
            daftar = daftar.filter(function (slot) {
                var selisih = waktuSlotCuaca(slot) - kini;
                return selisih > -6 * 3600 * 1000 && selisih < 4 * 24 * 3600 * 1000;
            });
            var mulai = 0;
            daftar.forEach(function (slot, urut) { if (waktuSlotCuaca(slot) <= kini) mulai = urut; });
            return daftar.slice(mulai);
        }
        function bacaCacheSlotCuaca() {
            var slot = [], waktu = 0;
            try {
                var cache = JSON.parse(localStorage.getItem('cuaca-slot-sukasetia-v1') || 'null');
                if (cache && cache.slot && cache.slot.length) { slot = cache.slot; waktu = cache.waktu || 0; }
            } catch (e) {}
            try {
                /* Cache lama header sendiri (format ringkas) ikut
                   digabung agar slot berjalan yang tersimpan di sana
                   tidak hilang pada kunjungan pertama sesudah ini. */
                var lama = JSON.parse(localStorage.getItem('rotasi-cuaca-sukasetia') || 'null');
                if (lama && lama.slot && lama.slot.length) {
                    slot = gabungSlotCuaca(slot.concat(lama.slot.map(function (item) {
                        return item.local_datetime ? item : {
                            local_datetime: item.waktu, t: item.t, weather_desc: item.kondisi,
                            image: item.gambar || null, hu: null, ws: null, tp: null
                        };
                    })), []);
                    waktu = Math.max(waktu, lama.waktu || 0);
                }
            } catch (e) {}
            var daftarCache = gabungSlotCuaca(slot, []);
            /* Cache lama yang terlanjur selang-seling dua grid jam
               (jarak antar slot bukan 3 jam) jangan ditunggu 30
               menit: anggap kedaluwarsa agar data segar berikutnya
               langsung membersihkannya tanpa hapus manual. */
            for (var urut = 1; urut < daftarCache.length; urut++) {
                if (waktuSlotCuaca(daftarCache[urut]) - waktuSlotCuaca(daftarCache[urut - 1]) < 2.9 * 3600 * 1000) waktu = 0;
            }
            return { waktu: waktu, slot: daftarCache };
        }
        function simpanCacheSlotCuaca(slot, waktu) {
            try {
                localStorage.setItem('cuaca-slot-sukasetia-v1',
                    JSON.stringify({ waktu: waktu, slot: slot }));
            } catch (e) {}
        }
        /* Slot BMKG per 3 jam: yang ditampilkan dipilih ulang dari
           daftar slot tersimpan tiap slide cuaca tampil, jadi lewat
           batas slot (mis. 10.00) tampilannya langsung slot baru
           tepat jamnya tanpa fetch tambahan; fetch ulang hanya
           tiap 30 menit. Belum ada slot yang jamnya sudah lewat
           (kunjungan pertama sesudah analisis baru): slot masa
           depan berlabel prakiraan jamnya, bukan keadaan sekarang. */
        function segarkanSlideCuaca() {
            if (!slotCuaca || !slotCuaca.length || cuacaSedangSegar) return;
            var kini = sekarangJakarta(), pilih = null;
            slotCuaca.forEach(function (slot) {
                if (waktuSlotCuaca(slot) <= kini) pilih = slot;
            });
            var prakiraan = !pilih;
            if (prakiraan) pilih = slotCuaca[0];
            if (!pilih) return;
            cuacaSedangSegar = true;
            pakaiCuaca(pilih.t, pilih.weather_desc, pilih.image, pilih.local_datetime,
                prakiraan ? 'Prakiraan ' + pilih.local_datetime.slice(11, 16).replace(':', '.') : null);
            cuacaSedangSegar = false;
        }
        var cuacaAmbilTerakhir = 0;
        var cuacaSedangAmbil = false;
        /* Cache cuaca 30 menit: halaman yang lama terbuka tidak boleh
           menampilkan cuaca basi selamanya. Dicek tiap pergantian
           menit, saat slide cuaca akan tampil, dan saat tab kembali
           terlihat; ambil ulang hanya bila sudah kedaluwarsa. */
        function periksaCuaca() {
            if (mulai && cuacaAmbilTerakhir && !cuacaSedangAmbil && Date.now() - cuacaAmbilTerakhir >= 30 * 60 * 1000) muatCuaca(true);
        }
        function muatCuaca(paksa) {
            if (cuacaSedangAmbil) return;
            if (!paksa) {
                var cache = bacaCacheSlotCuaca();
                if (cache.slot.length) {
                    slotCuaca = cache.slot;
                    cuacaAmbilTerakhir = cache.waktu || 0;
                    segarkanSlideCuaca();
                    if (Date.now() - cuacaAmbilTerakhir < 30 * 60 * 1000) return;
                }
            }
            cuacaSedangAmbil = true;
            cuacaAmbilTerakhir = Date.now();
            fetch('https://www.bmkg.go.id/publik/cuaca/32.06.32.2009')
                .then(function (r) { return r.json(); })
                .then(function (hasil) {
                    var segar = [];
                    hasil.data[0].cuaca.forEach(function (hariCuaca) { hariCuaca.forEach(function (slot) { segar.push(slot); }); });
                    if (!segar.length) return;
                    slotCuaca = gabungSlotCuaca(slotCuaca || bacaCacheSlotCuaca().slot, segar);
                    simpanCacheSlotCuaca(slotCuaca, cuacaAmbilTerakhir);
                    segarkanSlideCuaca();
                })
                .catch(function () {
                    /* gagal: tanpa slide cuaca, tanpa teks error; coba
                       lagi 5 menit kemudian, bukan tiap rotasi */
                    cuacaAmbilTerakhir = Date.now() - 25 * 60 * 1000;
                })
                .then(function () { cuacaSedangAmbil = false; });
        }
        function jalan() {
            if (mulai) return;
            mulai = true;
            segarkanJam();
            muatSholat();
            muatCuaca();
            jadwalkanJam();
            mulaiRotasi();
        }
        var timerRotasi = null;
        function mulaiRotasi() {
            if (timerRotasi) clearInterval(timerRotasi);
            timerRotasi = setInterval(function () {
                if (document.hidden || kurangiGerak() || slide.length < 2) return;
                tampilkan(indeks + 1, true);
            }, 5000);
        }
        kotak.addEventListener('click', function () {
            if (slide.length > 1) tampilkan(indeks + 1, true);
            /* Ketukan mengulang hitungan 5 detik agar info yang baru
               dipilih tidak langsung berganti lagi. */
            if (mulai) mulaiRotasi();
        });
        /* Tab kembali terlihat sesudah lama di latar: jam langsung
           disegarkan dan jadwal menit diselaraskan ulang, tidak
           menunggu timer yang diperlambat browser. */
        document.addEventListener('visibilitychange', function () {
            if (!document.hidden && mulai) {
                segarkanJam(); jadwalkanJam();
                if (!timingsSholat) muatSholat();
                periksaCuaca();
                if (slide[indeks] && slide[indeks].jenis === 'sholat') tampilkan(indeks, false);
                if (slide[indeks] && slide[indeks].jenis === 'cuaca') tampilkan(indeks, false);
            }
        });
        /* Sakelar Kurangi animasi dinyalakan: kembali diam di tanggal+jam. */
        document.addEventListener('akses-animasi', function (e) { if (e.detail && e.detail.aktif) tampilkan(0, false); });
        /* Sakelar berubah dua arah: slide cuaca yang sedang tampil
           langsung bertukar ikon beranimasi/diam. */
        if (window.MutationObserver) {
            new MutationObserver(function () {
                if (mulai && slide[indeks] && slide[indeks].jenis === 'cuaca') tampilkan(indeks, false);
            }).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
        }
        /* Hanya mobile: desktop tidak menampilkan widget dan tidak fetch. */
        var layarMobile = window.matchMedia ? window.matchMedia('(max-width: 767px)') : null;
        if (!layarMobile || layarMobile.matches) {
            jalan();
        } else if (layarMobile.addEventListener) {
            layarMobile.addEventListener('change', function (e) { if (e.matches) jalan(); });
        }
    })();
</script>
