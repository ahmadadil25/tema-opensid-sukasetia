<section class="hari-ini" aria-label="Jadwal sholat dan cuaca">
    <div class="hari-ini-judul">
        <h2>Hari ini di Sukasetia</h2>
        <p>Jadwal sholat dan prakiraan cuaca resmi BMKG untuk desa kita.</p><p class="tautan-lengkap"><a href="https://www.bmkg.go.id/cuaca/prakiraan-cuaca/32.06.32.2009" target="_blank" rel="noopener noreferrer">Prakiraan lengkap →</a></p>
    </div>
    <div class="hari-ini-grid">
        <article class="kartu-sholat">
            <div class="kartu-atas"><h3><i class="fa fa-moon-o"></i> Jadwal Sholat</h3><div class="tanggal-sholat"><span id="tanggal-masehi"></span><span id="tanggal-hijriah"></span></div></div>
            <div class="sholat-berikutnya"><span id="nama-berikutnya">Memuat jadwal…</span><strong id="jam-berikutnya">--.--</strong><span id="hitung-mundur"></span></div>
            <div class="daftar-sholat" id="daftar-sholat"></div>
            <p class="catatan-kartu" id="imsak-terbit"></p>
            <svg class="siluet-masjid-svg" viewBox="0 0 600 70" preserveAspectRatio="none" aria-hidden="true"><path d="M0 70V52h70V34l8-14 8 14v18h84V48c0-18 18-24 42-34 24-10 38-20 42-34 4 14 18 24 42 34 24 10 42 16 42 34v4h84V34l8-14 8 14v18h70v18z"/></svg>
            <p class="catatan-kartu">Desa Sukasetia dan sekitarnya · kriteria Kemenag RI · Ashar Syafi'i</p>
        </article>
        <article class="kartu-cuaca">
            <div class="kartu-atas"><h3><i class="fa fa-cloud"></i> Cuaca Sukasetia</h3><span class="lencana-bmkg">Prakiraan BMKG</span></div>
            <p class="lokasi-cuaca">Desa Sukasetia, Kec. Cisayong</p>
            <div class="cuaca-utama"><i id="ikon-cuaca" class="fa fa-cloud"></i><strong id="suhu-cuaca">--°</strong><span id="kondisi-cuaca">Memuat cuaca…</span></div>
            <p id="hujan-berikutnya"></p>
            <div class="chip-cuaca"><span id="lembap-cuaca"></span><span id="angin-cuaca"></span></div>
            <div class="strip-cuaca" id="strip-cuaca"></div>
            <div class="ringkasan-cuaca" id="ringkasan-cuaca"></div>
            <p class="catatan-kartu" id="diperbarui-cuaca"></p>
            <p class="catatan-kartu">Sumber: <a href="https://www.bmkg.go.id/" target="_blank" rel="noopener noreferrer">BMKG</a></p>
        </article>
    </div>
</section>
<script>
(function () {
    var zona = 'Asia/Jakarta';
    function sekarangJakarta() { return new Date(new Date().toLocaleString('en-US', { timeZone: zona })); }
    function jam(teks) { return teks.replace(':', '.'); }
    var kini = sekarangJakarta();
    document.getElementById('tanggal-masehi').textContent = kini.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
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
            document.getElementById('imsak-terbit').textContent = 'Imsak ' + jam(t.Imsak) + ' · Terbit ' + jam(t.Sunrise);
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
    fetch('https://www.bmkg.go.id/publik/cuaca/32.06.32.2009')
        .then(function (r) { return r.json(); })
        .then(function (hasil) {
            var semua = [];
            hasil.data[0].cuaca.forEach(function (hari) { hari.forEach(function (slot) { semua.push(slot); }); });
            var now = sekarangJakarta(), mulai = 0;
            semua.forEach(function (slot, i) { if (new Date(slot.local_datetime.replace(' ', 'T')) <= now) mulai = i; });
            var tampil = semua.slice(mulai, mulai + 8), pertama = tampil[0];
            document.getElementById('suhu-cuaca').textContent = pertama.t + '°';
            document.getElementById('kondisi-cuaca').textContent = pertama.weather_desc;
            document.getElementById('ikon-cuaca').className = 'fa ' + ikonCuaca(pertama.weather_desc);
            document.getElementById('lembap-cuaca').textContent = 'Lembap ' + pertama.hu + '%';
            document.getElementById('angin-cuaca').textContent = 'Angin ' + String(pertama.ws).replace('.', ',') + ' km/j';
            var hujan = tampil.slice(1).filter(function (slot) { return slot.tp > 0; })[0];
            document.getElementById('hujan-berikutnya').textContent = 'Prakiraan pukul ' + pertama.local_datetime.slice(11, 16).replace(':', '.') + ' WIB' + (hujan ? ' · hujan berikutnya pukul ' + hujan.local_datetime.slice(11, 16).replace(':', '.') : '');
            var strip = document.getElementById('strip-cuaca');
            tampil.forEach(function (slot, i) {
                var item = document.createElement('div'); item.className = 'item-cuaca';
                item.innerHTML = '<span></span><i></i><strong></strong><small></small><div class="batang-hujan"><b></b></div><em></em>';
                item.querySelector('span').textContent = slot.local_datetime.slice(11, 16).replace(':', '.');
                item.querySelector('i').className = 'fa ' + ikonCuaca(slot.weather_desc);
                item.querySelector('strong').textContent = slot.t + '°'; item.querySelector('small').textContent = slot.weather_desc;
                item.querySelector('em').textContent = String(slot.tp).replace('.', ',') + ' mm'; item.querySelector('.batang-hujan b').style.height = Math.min(34, 3 + slot.tp * 3) + 'px'; strip.appendChild(item);
            });
            var ringkasan = document.getElementById('ringkasan-cuaca');
            hasil.data[0].cuaca.slice(0, 3).forEach(function (hari, i) {
                var suhu = hari.map(function (slot) { return slot.t; });
                var nama = i === 0 ? (hari.length < 8 ? 'Malam ini' : 'Hari ini') : new Date(hari[0].local_datetime.replace(' ', 'T')).toLocaleDateString('id-ID', { weekday: 'long' });
                var kotak = document.createElement('div'); kotak.innerHTML = '<span></span><strong></strong>';
                kotak.querySelector('span').textContent = nama;
                kotak.querySelector('strong').textContent = Math.max.apply(null, suhu) + '°/ ' + Math.min.apply(null, suhu) + '°';
                ringkasan.appendChild(kotak);
            });
            document.getElementById('diperbarui-cuaca').textContent = 'Prakiraan per 3 jam · diperbarui ' + kini.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }).replace(':', '.') + ' WIB';
        })
        .catch(function () { document.getElementById('kondisi-cuaca').textContent = 'Cuaca BMKG belum dapat dimuat'; });
})();
</script>
