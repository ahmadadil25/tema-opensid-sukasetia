@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp
{{-- Panel aksesibilitas (keputusan Ahmad 22 Des 2026): ringkas buatan
     sendiri, tanpa plugin/pihak ketiga. Pilihan warga tersimpan di
     localStorage dan dibaca lebih dulu di commons/meta.blade.php agar
     berlaku sebelum animasi halaman berjalan. --}}
<div class="aksesibilitas" id="aksesibilitas">
    <section class="akses-panel" id="akses-panel" role="dialog" aria-label="Pengaturan aksesibilitas" hidden>
        <header class="akses-kepala">
            <span class="akses-judul">Aksesibilitas</span>
            <button type="button" class="akses-tutup" id="akses-tutup" aria-label="Tutup pengaturan aksesibilitas"><i class="fa fa-times" aria-hidden="true"></i></button>
        </header>
        <div class="akses-isi">
            <p class="akses-sapa">Atur tampilan agar lebih nyaman dibaca. Pilihan tersimpan di perangkat ini.</p>
            <div class="akses-grup" role="group" aria-labelledby="akses-label-teks">
                <span class="akses-label" id="akses-label-teks">Ukuran teks</span>
                <div class="akses-segmen">
                    <button type="button" class="akses-pilihan" data-akses-teks="100" aria-pressed="true">100%</button>
                    <button type="button" class="akses-pilihan" data-akses-teks="115" aria-pressed="false">115%</button>
                    <button type="button" class="akses-pilihan" data-akses-teks="130" aria-pressed="false">130%</button>
                </div>
            </div>
            <button type="button" class="akses-sakelar" data-akses-sakelar="kontras" aria-pressed="false">
                <span class="akses-sakelar-teks"><b>Kontras tinggi</b><small>Warna teks dan latar dibuat lebih tegas.</small></span>
                <span class="akses-status" aria-hidden="true">Mati</span>
            </button>
            <button type="button" class="akses-sakelar" data-akses-sakelar="animasi" aria-pressed="false">
                <span class="akses-sakelar-teks"><b>Kurangi animasi</b><small>Gerakan dan animasi halaman dimatikan.</small></span>
                <span class="akses-status" aria-hidden="true">Mati</span>
            </button>
            <button type="button" class="akses-sakelar" data-akses-sakelar="tautan" aria-pressed="false">
                <span class="akses-sakelar-teks"><b>Sorot tautan</b><small>Tautan dan tombol diberi penanda jelas.</small></span>
                <span class="akses-status" aria-hidden="true">Mati</span>
            </button>
            <button type="button" class="akses-sakelar" data-akses-sakelar="lega" aria-pressed="false">
                <span class="akses-sakelar-teks"><b>Teks lega</b><small>Jarak antarbaris dan antarhuruf dilebarkan.</small></span>
                <span class="akses-status" aria-hidden="true">Mati</span>
            </button>
            <button type="button" class="akses-atur-ulang" id="akses-atur-ulang">Atur ulang ke normal</button>
        </div>
    </section>
    <button type="button" class="akses-pemicu" id="akses-pemicu" aria-expanded="false" aria-controls="akses-panel">
        <svg class="akses-ikon" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><circle cx="12" cy="4.6" r="2.1" fill="currentColor"/><path fill="currentColor" d="M20.4 8.2c-2.7.7-5.5 1-8.4 1s-5.7-.3-8.4-1l-.5 2c2.4.6 4.8 1 7.2 1.1v3.4l-2.5 6.1 1.9.8 2.3-5.4 2.3 5.4 1.9-.8-2.5-6.1v-3.4c2.4-.1 4.8-.5 7.2-1.1l-.5-2z"/></svg>
        <span>Aksesibilitas</span>
    </button>
</div>
<script>
    (function () {
        var kotak = document.getElementById('aksesibilitas');
        if (!kotak) return;
        var pemicu = document.getElementById('akses-pemicu');
        var panel = document.getElementById('akses-panel');
        var tutup = document.getElementById('akses-tutup');
        var KUNCI = 'aksesibilitas-sukasetia';
        var bawaan = { teks: 100, kontras: false, animasi: false, tautan: false, lega: false };
        var keadaan = { teks: 100, kontras: false, animasi: false, tautan: false, lega: false };
        try {
            var tersimpan = JSON.parse(localStorage.getItem(KUNCI) || '{}');
            if ([100, 115, 130].indexOf(tersimpan.teks) >= 0) keadaan.teks = tersimpan.teks;
            ['kontras', 'animasi', 'tautan', 'lega'].forEach(function (k) { keadaan[k] = tersimpan[k] === true; });
        } catch (e) {}
        function terapkan(simpan) {
            var root = document.documentElement;
            var animasiSebelum = root.classList.contains('akses-animasi');
            root.setAttribute('data-akses-teks', String(keadaan.teks));
            root.classList.toggle('akses-kontras', keadaan.kontras);
            root.classList.toggle('akses-animasi', keadaan.animasi);
            root.classList.toggle('akses-tautan', keadaan.tautan);
            root.classList.toggle('akses-lega', keadaan.lega);
            window.__aksesKurangiAnimasi = keadaan.animasi;
            kotak.querySelectorAll('[data-akses-teks]').forEach(function (tombol) {
                tombol.setAttribute('aria-pressed', Number(tombol.getAttribute('data-akses-teks')) === keadaan.teks ? 'true' : 'false');
            });
            kotak.querySelectorAll('[data-akses-sakelar]').forEach(function (tombol) {
                var aktif = keadaan[tombol.getAttribute('data-akses-sakelar')];
                tombol.setAttribute('aria-pressed', aktif ? 'true' : 'false');
                var status = tombol.querySelector('.akses-status');
                if (status) status.textContent = aktif ? 'Aktif' : 'Mati';
            });
            if (simpan) {
                try { localStorage.setItem(KUNCI, JSON.stringify(keadaan)); } catch (e) {}
            }
            /* Animasi yang sedang berjalan/tertunda (menulis sambutan,
               menghitung statistik, zoom peta, aparatur berjalan) berhenti
               dan menampilkan keadaan akhir begitu sakelar dinyalakan. */
            if (keadaan.animasi && !animasiSebelum) {
                document.dispatchEvent(new CustomEvent('akses-animasi', { detail: { aktif: true } }));
            }
        }
        function buka(tampil) {
            panel.hidden = !tampil;
            kotak.classList.toggle('terbuka', tampil);
            pemicu.setAttribute('aria-expanded', tampil ? 'true' : 'false');
            if (tampil) tutup.focus();
        }
        pemicu.addEventListener('click', function () { buka(panel.hidden); });
        tutup.addEventListener('click', function () { buka(false); pemicu.focus(); });
        kotak.querySelectorAll('[data-akses-teks]').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                keadaan.teks = Number(tombol.getAttribute('data-akses-teks'));
                terapkan(true);
            });
        });
        kotak.querySelectorAll('[data-akses-sakelar]').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                var kunci = tombol.getAttribute('data-akses-sakelar');
                keadaan[kunci] = !keadaan[kunci];
                terapkan(true);
            });
        });
        document.getElementById('akses-atur-ulang').addEventListener('click', function () {
            keadaan = { teks: bawaan.teks, kontras: false, animasi: false, tautan: false, lega: false };
            terapkan(true);
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !panel.hidden) { buka(false); pemicu.focus(); }
        });
        document.addEventListener('click', function (e) {
            if (!panel.hidden && !kotak.contains(e.target)) buka(false);
        });
        terapkan(false);
    })();
</script>
