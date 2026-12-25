<section class="hari-ini" aria-label="Jadwal sholat dan cuaca">
    <div class="hari-ini-grid">
        <article class="kartu-sholat">
            <div class="kartu-atas"><h3><i class="fa fa-moon-o"></i> Jadwal Sholat</h3><span class="tanggal-sholat" id="tanggal-hijriah"></span></div>
            <div class="sholat-berikutnya"><div class="berikutnya-kiri"><span id="nama-berikutnya">Memuat jadwal…</span><strong id="jam-berikutnya">--.--</strong></div><span id="hitung-mundur"></span></div>
            <div class="daftar-sholat" id="daftar-sholat"></div>
            <p class="catatan-kartu" id="imsak-terbit"></p>
        </article>
        <article class="kartu-cuaca">
            <div class="kartu-atas"><div><h3><i class="fa fa-cloud"></i> Cuaca Sukasetia</h3><p class="lokasi-cuaca">Desa Sukasetia, Kec. Cisayong</p></div><div class="chip-cuaca"><span id="chip-lembap" role="img" aria-label="Kelembapan udara" title="Kelembapan udara" hidden><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 3c3 4.2 6 7.6 6 11a6 6 0 1 1-12 0c0-3.4 3-6.8 6-11z"/></svg><span class="label-chip-cuaca">Lembap</span><span id="lembap-cuaca"></span></span><span id="chip-angin" role="img" aria-label="Kecepatan angin" title="Kecepatan angin" hidden><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M9.59 4.59A2 2 0 1 1 11 8H2"/><path d="M12.59 19.41A2 2 0 1 0 14 16H2"/><path d="M17.73 7.73A2.5 2.5 0 1 1 19.5 12H2"/></svg><span class="label-chip-cuaca">Angin</span><span id="angin-cuaca"></span></span></div></div>
            <div class="cuaca-utama"><i id="ikon-cuaca" class="fa fa-cloud" aria-hidden="true"></i><img id="ikon-meteocons-cuaca" class="ikon-meteocons-cuaca" alt="" hidden><strong id="suhu-cuaca">--°</strong><span id="kondisi-cuaca">Memuat cuaca…</span></div>
            <div class="strip-cuaca" id="strip-cuaca"></div>
            <p class="ringkasan-cuaca" id="ringkasan-cuaca"></p>
            <p class="catatan-kartu"><span id="diperbarui-cuaca"></span> · Sumber: <a href="https://www.bmkg.go.id/" target="_blank" rel="noopener noreferrer">BMKG</a></p>
        </article>
    </div>
</section>
<script>
(function () {
    var zona = 'Asia/Jakarta';
    function sekarangJakarta() { return new Date(new Date().toLocaleString('en-US', { timeZone: zona })); }
    function jam(teks) { return teks.replace(':', '.'); }
    var kini = sekarangJakarta();
    var tanggal = String(kini.getDate()).padStart(2, '0') + '-' + String(kini.getMonth() + 1).padStart(2, '0') + '-' + kini.getFullYear();
    fetch('https://api.aladhan.com/v1/timings/' + tanggal + '?latitude=-7.23133369&longitude=108.13011257&method=20')
        .then(function (r) { return r.json(); })
        .then(function (hasil) {
            var t = hasil.data.timings, hijri = hasil.data.date.hijri;
            document.getElementById('tanggal-hijriah').textContent = hijri.day + ' ' + hijri.month.en + ' ' + hijri.year + ' H';
            var daftar = [['Subuh', t.Fajr], ['Dzuhur', t.Dhuhr], ['Ashar', t.Asr], ['Maghrib', t.Maghrib], ['Isya', t.Isha]];
            var wadah = document.getElementById('daftar-sholat');
            daftar.forEach(function (item) {
                var kotak = document.createElement('div'); kotak.className = 'kotak-sholat'; kotak.dataset.nama = item[0]; kotak.dataset.jam = item[1];
                kotak.innerHTML = '<span></span><strong></strong>'; kotak.querySelector('span').textContent = item[0]; kotak.querySelector('strong').textContent = jam(item[1]); wadah.appendChild(kotak);
            });
            document.getElementById('imsak-terbit').textContent = 'Imsak ' + jam(t.Imsak) + ' · Terbit ' + jam(t.Sunrise) + ' · Kemenag RI · Ashar Syafi\'i';
            function perbarui() {
                var now = sekarangJakarta(), berikut = null;
                daftar.forEach(function (item) {
                    var bagian = item[1].split(':'), waktu = new Date(now); waktu.setHours(+bagian[0], +bagian[1], 0, 0);
                    if (!berikut && waktu > now) berikut = { nama: item[0], jam: item[1], waktu: waktu };
                });
                if (!berikut) { var b = daftar[0][1].split(':'); var besok = new Date(now); besok.setDate(besok.getDate() + 1); besok.setHours(+b[0], +b[1], 0, 0); berikut = { nama: 'Subuh', jam: daftar[0][1], waktu: besok }; }
                document.getElementById('nama-berikutnya').textContent = berikut.nama + ' berikutnya';
                document.getElementById('jam-berikutnya').textContent = jam(berikut.jam);
                var sisa = Math.max(0, Math.floor((berikut.waktu - now) / 1000));
                document.getElementById('hitung-mundur').textContent = Math.floor(sisa / 3600) + ' j ' + Math.floor(sisa % 3600 / 60) + ' m ' + (sisa % 60) + ' d lagi';
                wadah.querySelectorAll('.kotak-sholat').forEach(function (kotak) { kotak.classList.toggle('aktif', kotak.dataset.nama === berikut.nama); });
            }
            perbarui(); setInterval(perbarui, 1000);
        })
        .catch(function () { document.getElementById('nama-berikutnya').textContent = 'Jadwal sholat belum dapat dimuat'; });
    function ikonCuaca(kondisi) { if (/petir/i.test(kondisi)) return 'fa-bolt'; if (/hujan/i.test(kondisi)) return 'fa-umbrella'; if (/cerah/i.test(kondisi)) return 'fa-sun-o'; return 'fa-cloud'; }
    /* Ikon kondisi Meteocons Fill (Bas Milius, MIT; berkas di
       assets/images/meteocons beserta lisensinya). Data dan sumber
       tetap BMKG, yang diganti hanya gambar ikonnya. Ikon utama
       dan deret prakiraan beranimasi (SMIL di dalam SVG, jalan di
       img biasa). Kurangi
       animasi/prefers-reduced-motion menukar semuanya ke versi
       diam dari berkas yang sama. Bila ikon gagal dimuat, cadangan
       ikon Font Awesome lama tampil lagi, tanpa gambar rusak. */
    var basisMeteocons = '{{ theme_asset('images/meteocons/clear-day.svg') }}'.replace(/clear-day\.svg.*$/, '');
    function kurangiGerakCuaca() {
        return document.documentElement.classList.contains('akses-animasi')
            || !!window.__aksesKurangiAnimasi
            || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
    }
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
    function malamSlot(slot) {
        if (slot.image && /-pm\.svg/.test(slot.image)) return true;
        if (slot.image && /-am\.svg/.test(slot.image)) return false;
        var jamSlot = Number(String(slot.local_datetime || '').slice(11, 13));
        return jamSlot >= 18 || jamSlot < 6;
    }
    var ikonUtamaCuaca = null;
    function pasangIkonUtama(slot) {
        var img = document.getElementById('ikon-meteocons-cuaca');
        var cadangan = document.getElementById('ikon-cuaca');
        if (!img) return;
        ikonUtamaCuaca = { nama: namaMeteocons(slot.weather_desc, malamSlot(slot)), kondisi: slot.weather_desc };
        var alamat = alamatMeteocons(ikonUtamaCuaca.nama, kurangiGerakCuaca());
        img.alt = 'Ikon cuaca ' + slot.weather_desc;
        img.title = 'Cuaca ' + slot.weather_desc + ' \u00b7 data BMKG, ikon Meteocons';
        if (img.dataset.alamat === alamat && !img.hidden) return;
        img.dataset.alamat = alamat;
        /* Cadangan bawaan tema ditahan (ruangnya tetap) selama ikon
           dimuat, agar tidak berkedip; baru tampil bila gagal. */
        if (cadangan) { cadangan.hidden = false; cadangan.style.visibility = 'hidden'; }
        img.onload = function () { img.hidden = false; if (cadangan) { cadangan.hidden = true; cadangan.style.visibility = ''; } };
        img.onerror = function () { img.hidden = true; img.removeAttribute('src'); delete img.dataset.alamat; if (cadangan) { cadangan.hidden = false; cadangan.style.visibility = ''; } };
        img.src = alamat;
    }
    /* Ikon deret prakiraan per 3 jam: beranimasi seperti ikon
       utama, versi diam saat Kurangi animasi. Dimuat di latar:
       baru tampil sesudah termuat, gagal muat cadangan Font
       Awesome lama tetap tampil. */
    function pasangIkonStrip(ikon, cadangan) {
        var alamat = alamatMeteocons(ikon.dataset.nama, kurangiGerakCuaca());
        if (ikon.dataset.alamat === alamat && !ikon.hidden) return;
        ikon.dataset.alamat = alamat;
        cadangan.hidden = false; cadangan.style.visibility = 'hidden';
        ikon.onload = function () { ikon.hidden = false; cadangan.hidden = true; cadangan.style.visibility = ''; };
        ikon.onerror = function () { ikon.hidden = true; ikon.removeAttribute('src'); delete ikon.dataset.alamat; cadangan.hidden = false; cadangan.style.visibility = ''; };
        ikon.src = alamat;
    }
    /* Sakelar Kurangi animasi berubah: ikon utama dan deret
       langsung bertukar beranimasi/diam tanpa menunggu ambil
       ulang cuaca. */
    function segarkanVarianIkonUtama() {
        if (ikonUtamaCuaca) {
            pasangIkonUtama({ weather_desc: ikonUtamaCuaca.kondisi, image: null,
                local_datetime: ikonUtamaCuaca.nama.indexOf('-night') >= 0 ? '0000-00-00 20:00' : '0000-00-00 10:00' });
        }
        document.querySelectorAll('.ikon-meteocons-strip').forEach(function (ikon) {
            if (ikon.dataset.nama && ikon.previousElementSibling) pasangIkonStrip(ikon, ikon.previousElementSibling);
        });
    }
    if (window.MutationObserver) {
        new MutationObserver(segarkanVarianIkonUtama)
            .observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
    }
    if (window.matchMedia) {
        var gerakMedia = window.matchMedia('(prefers-reduced-motion: reduce)');
        if (gerakMedia.addEventListener) gerakMedia.addEventListener('change', segarkanVarianIkonUtama);
    }
    var cuacaKartuTerakhir = 0;
    var cuacaKartuSedangAmbil = false;
    var slotCuacaKartu = null;
    var slotKartuTampil = null;
    /* Daftar slot BMKG disimpan di cache bersama header rotasi dan
       digabung dengan data segar sebelum memilih. BMKG membuang slot
       yang sedang berjalan sesudah analisis barunya terbit (mis.
       pukul 09.50 respons segar langsung mulai slot 10.00), jadi
       tanpa gabungan kartu menampilkan slot berikutnya sebagai
       keadaan sekarang, berganti lebih awal dari jamnya. Slot sama
       dimenangkan data segar; slot yang sudah jauh lewat dibuang
       agar cache tidak menumpuk. */
    function waktuSlot(slot) { return new Date(String(slot.local_datetime || '').replace(' ', 'T')); }
    function gabungSlotCuaca(lama, segar) {
        var kini = sekarangJakarta();
        function rapikan(daftarSlot) {
            var peta = {};
            (daftarSlot || []).forEach(function (slot) {
                if (slot && slot.local_datetime) peta[slot.local_datetime] = slot;
            });
            return Object.keys(peta).map(function (kunci) { return peta[kunci]; })
                .sort(function (a, b) { return waktuSlot(a) - waktuSlot(b); });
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
            var pertamaSegar = waktuSlot(daftarSegar[0]);
            var berjalan = null;
            if (pertamaSegar > kini) {
                rapikan(lama).forEach(function (slot) {
                    var jam = waktuSlot(slot);
                    if (jam <= kini && jam < pertamaSegar) berjalan = slot;
                });
            }
            daftar = (berjalan ? [berjalan] : []).concat(daftarSegar);
        } else {
            daftar = rapikan(lama);
        }
        daftar = daftar.filter(function (slot) {
            var selisih = waktuSlot(slot) - kini;
            return selisih > -6 * 3600 * 1000 && selisih < 4 * 24 * 3600 * 1000;
        });
        var mulai = 0;
        daftar.forEach(function (slot, urut) { if (waktuSlot(slot) <= kini) mulai = urut; });
        return daftar.slice(mulai);
    }
    function bacaCacheSlotCuaca() {
        var slot = [], waktu = 0;
        try {
            var cache = JSON.parse(localStorage.getItem('cuaca-slot-sukasetia-v1') || 'null');
            if (cache && cache.slot && cache.slot.length) { slot = cache.slot; waktu = cache.waktu || 0; }
        } catch (e) {}
        try {
            /* Cache lama header rotasi (format ringkas) ikut digabung
               agar kunjungan pertama sesudah perbaikan ini tetap
               punya slot berjalan yang kemarin tersimpan di sana. */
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
            if (waktuSlot(daftarCache[urut]) - waktuSlot(daftarCache[urut - 1]) < 2.9 * 3600 * 1000) waktu = 0;
        }
        return { waktu: waktu, slot: daftarCache };
    }
    function simpanCacheSlotCuaca(slot, waktu) {
        try {
            localStorage.setItem('cuaca-slot-sukasetia-v1',
                JSON.stringify({ waktu: waktu, slot: slot }));
        } catch (e) {}
    }
    function tampilkanCuacaKartu(semua, waktuAmbil) {
        if (!semua || !semua.length) return;
        var now = sekarangJakarta(), mulai = -1;
        semua.forEach(function (slot, i) { if (waktuSlot(slot) <= now) mulai = i; });
        /* Belum ada slot yang jamnya sudah lewat (kunjungan pertama
           sesudah analisis BMKG baru): slot masa depan ditampilkan
           sebagai prakiraan berlabel jamnya, bukan keadaan sekarang. */
        var prakiraan = mulai < 0;
        if (prakiraan) mulai = 0;
        var tampil = semua.slice(mulai, mulai + 8), pertama = tampil[0];
        slotKartuTampil = pertama.local_datetime + (prakiraan ? '|prakiraan' : '');
        document.getElementById('suhu-cuaca').textContent = pertama.t + '°';
        document.getElementById('kondisi-cuaca').textContent = prakiraan
            ? pertama.weather_desc + ' · prakiraan mulai ' + pertama.local_datetime.slice(11, 16).replace(':', '.')
            : pertama.weather_desc;
        document.getElementById('ikon-cuaca').className = 'fa ' + ikonCuaca(pertama.weather_desc);
        pasangIkonUtama(pertama);
        var chipLembap = document.getElementById('chip-lembap'), chipAngin = document.getElementById('chip-angin');
        if (pertama.hu != null && pertama.ws != null) {
            document.getElementById('lembap-cuaca').textContent = pertama.hu + '%';
            document.getElementById('angin-cuaca').textContent = String(pertama.ws).replace('.', ',') + ' km/j';
            chipLembap.setAttribute('aria-label', 'Kelembapan udara ' + pertama.hu + ' persen');
            chipLembap.title = 'Kelembapan udara ' + pertama.hu + '%';
            chipAngin.setAttribute('aria-label', 'Kecepatan angin ' + String(pertama.ws).replace('.', ',') + ' km per jam');
            chipAngin.title = 'Kecepatan angin ' + String(pertama.ws).replace('.', ',') + ' km/jam';
            chipLembap.hidden = false; chipAngin.hidden = false;
        }
        var strip = document.getElementById('strip-cuaca'); strip.textContent = '';
        tampil.forEach(function (slot, indeks) {
            var item = document.createElement('div'); item.className = 'item-cuaca';
            var jamSlot = document.createElement('span');
            var jamSebenarnya = slot.local_datetime.slice(11, 16).replace(':', '.');
            /* Slot pertama yang sedang berlaku dilabeli Kini; keadaan
               prakiraan (belum jamnya) tetap label jam sebenarnya. */
            var aktif = indeks === 0 && !prakiraan;
            jamSlot.textContent = aktif ? 'Kini' : jamSebenarnya;
            jamSlot.title = (aktif ? 'Cuaca kini, slot ' : 'Slot ') + jamSebenarnya + ' WIB';
            if (aktif) {
                item.classList.add('item-cuaca-kini');
                item.setAttribute('aria-label', 'Cuaca kini, slot ' + jamSebenarnya + ' WIB, ' + slot.weather_desc + ', ' + slot.t + ' derajat');
            }
            var cadangan = document.createElement('i');
            cadangan.className = 'fa ' + ikonCuaca(slot.weather_desc);
            cadangan.setAttribute('aria-hidden', 'true');
            var ikon = document.createElement('img');
            ikon.className = 'ikon-meteocons-strip'; ikon.hidden = true;
            ikon.dataset.nama = namaMeteocons(slot.weather_desc, malamSlot(slot));
            ikon.alt = 'Ikon cuaca ' + slot.weather_desc;
            ikon.title = 'Cuaca ' + slot.weather_desc + ' \u00b7 data BMKG, ikon Meteocons';
            pasangIkonStrip(ikon, cadangan);
            var suhu = document.createElement('strong'); suhu.textContent = slot.t + '°';
            var kondisi = document.createElement('small'); kondisi.textContent = slot.weather_desc;
            var hujan = document.createElement('em');
            if (slot.tp == null) { hujan.style.display = 'none'; } else { hujan.textContent = String(slot.tp).replace('.', ',') + ' mm'; }
            item.appendChild(jamSlot); item.appendChild(cadangan); item.appendChild(ikon);
            item.appendChild(suhu); item.appendChild(kondisi); item.appendChild(hujan);
            strip.appendChild(item);
        });
        var perTanggal = {}, urutanTanggal = [];
        semua.forEach(function (slot) {
            var tanggal = String(slot.local_datetime).slice(0, 10);
            if (!perTanggal[tanggal]) { perTanggal[tanggal] = []; urutanTanggal.push(tanggal); }
            perTanggal[tanggal].push(slot.t);
        });
        var hariIni = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now.getDate()).padStart(2, '0');
        var ringkasan = urutanTanggal.filter(function (tanggal) { return tanggal >= hariIni; })
            .slice(0, 3).map(function (tanggal, i) {
                var suhu = perTanggal[tanggal];
                var nama = i === 0 ? 'Hari ini'
                    : new Date(tanggal + 'T00:00').toLocaleDateString('id-ID', { weekday: 'long' });
                return nama + ' ' + Math.max.apply(null, suhu) + '°/' + Math.min.apply(null, suhu) + '°';
            });
        document.getElementById('ringkasan-cuaca').textContent = ringkasan.join(' · ');
        document.getElementById('diperbarui-cuaca').textContent =
            (prakiraan
                ? 'Prakiraan mulai ' + pertama.local_datetime.slice(11, 16).replace(':', '.') + ' · diperbarui '
                : 'Diperbarui ') + new Date(waktuAmbil || Date.now())
                .toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', timeZone: 'Asia/Jakarta' })
                .replace(':', '.') + ' WIB';
    }
    /* Kartu cuaca diambil ulang bila sudah 30 menit, agar halaman
       beranda yang lama terbuka tidak menampilkan cuaca basi;
       dicek berkala dan saat tab kembali terlihat. Di antara
       pengambilan, slot dipilih ulang tiap menit dari daftar
       tersimpan agar berganti tepat di jam slot berikutnya. */
    function muatCuacaKartu() {
        if (cuacaKartuSedangAmbil) return;
        cuacaKartuSedangAmbil = true;
        cuacaKartuTerakhir = Date.now();
        fetch('https://www.bmkg.go.id/publik/cuaca/32.06.32.2009')
        .then(function (r) { return r.json(); })
        .then(function (hasil) {
            var segar = [];
            hasil.data[0].cuaca.forEach(function (hari) { hari.forEach(function (slot) { segar.push(slot); }); });
            if (!segar.length) return;
            slotCuacaKartu = gabungSlotCuaca(slotCuacaKartu || bacaCacheSlotCuaca().slot, segar);
            simpanCacheSlotCuaca(slotCuacaKartu, cuacaKartuTerakhir);
            tampilkanCuacaKartu(slotCuacaKartu, cuacaKartuTerakhir);
        })
        .catch(function () {
            if (!document.getElementById('strip-cuaca').children.length) document.getElementById('kondisi-cuaca').textContent = 'Cuaca BMKG belum dapat dimuat';
            cuacaKartuTerakhir = Date.now() - 25 * 60 * 1000;
        })
        .then(function () { cuacaKartuSedangAmbil = false; });
    }
    (function mulaiCuacaKartu() {
        var cache = bacaCacheSlotCuaca();
        if (cache.slot.length) {
            slotCuacaKartu = cache.slot;
            cuacaKartuTerakhir = cache.waktu || 0;
            tampilkanCuacaKartu(slotCuacaKartu, cuacaKartuTerakhir);
            if (Date.now() - cuacaKartuTerakhir < 30 * 60 * 1000) return;
        }
        muatCuacaKartu();
    })();
    setInterval(function () {
        if (slotCuacaKartu && slotCuacaKartu.length) {
            var now = sekarangJakarta(), pilih = null;
            slotCuacaKartu.forEach(function (slot) { if (waktuSlot(slot) <= now) pilih = slot; });
            var tanda = pilih ? pilih.local_datetime : slotCuacaKartu[0].local_datetime + '|prakiraan';
            if (tanda !== slotKartuTampil) tampilkanCuacaKartu(slotCuacaKartu, cuacaKartuTerakhir);
        }
        if (Date.now() - cuacaKartuTerakhir >= 30 * 60 * 1000) muatCuacaKartu();
    }, 60000);
    document.addEventListener('visibilitychange', function () {
        if (document.hidden) return;
        if (slotCuacaKartu && slotCuacaKartu.length) tampilkanCuacaKartu(slotCuacaKartu, cuacaKartuTerakhir);
        if (Date.now() - cuacaKartuTerakhir >= 30 * 60 * 1000) muatCuacaKartu();
    });
})();
</script>
