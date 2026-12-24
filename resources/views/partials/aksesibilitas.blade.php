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
            <div class="akses-grup" role="group" aria-labelledby="akses-label-tema">
                <span class="akses-label" id="akses-label-tema">Tema tampilan</span>
                <div class="akses-segmen akses-segmen-tema">
                    <button type="button" class="akses-pilihan" data-akses-tema="terang" aria-pressed="true"><i class="fa fa-sun-o" aria-hidden="true"></i> Terang</button>
                    <button type="button" class="akses-pilihan" data-akses-tema="gelap" aria-pressed="false"><i class="fa fa-moon-o" aria-hidden="true"></i> Gelap</button>
                </div>
            </div>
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
    {{-- Tombol ikon saja simbol kursi roda (umpan balik Ahmad 22 Des 2026);
         nama tetap terbaca pembaca layar lewat aria-label. viewBox
         digeser 1.9/0.8 agar gambar kursi roda tepat di tengah
         lingkaran (kotak gambar aslinya tidak simetris). --}}
    <button type="button" class="akses-pemicu" id="akses-pemicu" aria-expanded="false" aria-controls="akses-panel" aria-label="Aksesibilitas" title="Aksesibilitas">
        <span class="akses-penanda" id="akses-penanda" aria-hidden="true" hidden></span>
        <svg class="akses-ikon" viewBox="1.9 0.8 24 24" aria-hidden="true" focusable="false"><circle cx="14" cy="3.6" r="2" fill="currentColor"/><path d="M14 6.5v5.5h5l2.2 5" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"/><path d="M14 9h4.2" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round"/><path d="M16.9 13.4a5.9 5.9 0 1 0 1.2 5.4" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round"/></svg>
    </button>
</div>
<script>
    (function () {
        var kotak = document.getElementById('aksesibilitas');
        if (!kotak) return;
        var pemicu = document.getElementById('akses-pemicu');
        var panel = document.getElementById('akses-panel');
        var tutup = document.getElementById('akses-tutup');
        var penanda = document.getElementById('akses-penanda');
        var KUNCI = 'aksesibilitas-sukasetia';
        var bawaan = { teks: 100, kontras: false, animasi: false, tautan: false, lega: false };
        var keadaan = { teks: 100, kontras: false, animasi: false, tautan: false, lega: false };
        try {
            var tersimpan = JSON.parse(localStorage.getItem(KUNCI) || '{}');
            if ([100, 115, 130].indexOf(tersimpan.teks) >= 0) keadaan.teks = tersimpan.teks;
            ['kontras', 'animasi', 'tautan', 'lega'].forEach(function (k) { keadaan[k] = tersimpan[k] === true; });
        } catch (e) {}
        /* Tema terang/gelap memakai mekanisme yang sama dengan saklar
           tema di header/panel menu: atribut data-tema di <html> dan
           kunci localStorage 'tema-sukasetia' (dibaca lebih dulu di
           commons/meta.blade.php, jadi tidak berkedip saat muat).
           Pilihan di panel ini dan saklar lain disinkronkan dua arah;
           tema bukan fitur aksesibilitas khusus, jadi tidak dihitung
           di lencana angka dan tidak diubah Atur ulang. */
        function sinkronTema() {
            var tema = document.documentElement.getAttribute('data-tema') === 'gelap' ? 'gelap' : 'terang';
            kotak.querySelectorAll('[data-akses-tema]').forEach(function (tombol) {
                tombol.setAttribute('aria-pressed', tombol.getAttribute('data-akses-tema') === tema ? 'true' : 'false');
            });
            document.querySelectorAll('.tombol-tema').forEach(function (tombol) {
                tombol.setAttribute('aria-pressed', tema === 'gelap' ? 'true' : 'false');
            });
        }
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
            /* Penanda aktif di ikon: jumlah fitur yang menyala, agar
               warga tidak lupa ada pengaturan yang masih aktif. */
            var jumlahAktif = (keadaan.teks !== 100 ? 1 : 0)
                + (keadaan.kontras ? 1 : 0) + (keadaan.animasi ? 1 : 0)
                + (keadaan.tautan ? 1 : 0) + (keadaan.lega ? 1 : 0);
            if (penanda) {
                penanda.textContent = String(jumlahAktif);
                penanda.hidden = jumlahAktif === 0;
            }
            pemicu.classList.toggle('ada-aktif', jumlahAktif > 0);
            var namaPemicu = jumlahAktif > 0
                ? 'Aksesibilitas, ada ' + jumlahAktif + ' fitur aktif'
                : 'Aksesibilitas';
            pemicu.setAttribute('aria-label', namaPemicu);
            pemicu.setAttribute('title', namaPemicu);
            if (simpan) {
                try { localStorage.setItem(KUNCI, JSON.stringify(keadaan)); } catch (e) {}
            }
            /* Animasi yang sedang berjalan/tertunda (menulis sambutan,
               menghitung statistik, zoom peta, aparatur berjalan) berhenti
               dan menampilkan keadaan akhir begitu sakelar dinyalakan. */
            if (keadaan.animasi !== animasiSebelum) {
                document.dispatchEvent(new CustomEvent('akses-animasi', { detail: { aktif: keadaan.animasi } }));
            }
        }
        function buka(tampil) {
            panel.hidden = !tampil;
            kotak.classList.toggle('terbuka', tampil);
            pemicu.setAttribute('aria-expanded', tampil ? 'true' : 'false');
            if (tampil) tutup.focus();
        }
        /* Klik/ketuk tidak boleh menyisakan cincin fokus di pinggir
           tombol sesudah panel ditutup; fokus keyboard tetap bercincin. */
        pemicu.addEventListener('click', function () {
            pemicu.classList.add('akses-tanpa-cincin');
            buka(panel.hidden);
        });
        pemicu.addEventListener('blur', function () {
            pemicu.classList.remove('akses-tanpa-cincin');
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Tab') pemicu.classList.remove('akses-tanpa-cincin');
        });
        tutup.addEventListener('click', function () {
            buka(false);
            pemicu.classList.add('akses-tanpa-cincin');
            pemicu.focus();
        });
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
        kotak.querySelectorAll('[data-akses-tema]').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                var tema = tombol.getAttribute('data-akses-tema');
                document.documentElement.setAttribute('data-tema', tema);
                try { localStorage.setItem('tema-sukasetia', tema); } catch (e) {}
                sinkronTema();
            });
        });
        /* Saklar tema lain mengubah data-tema: panel ikut menyesuaikan. */
        if (window.MutationObserver) {
            new MutationObserver(sinkronTema).observe(document.documentElement, {
                attributes: true, attributeFilter: ['data-tema']
            });
        }
        /* Tab lain mengganti tema: terapkan juga di tab ini. */
        window.addEventListener('storage', function (e) {
            if (e.key === 'tema-sukasetia' && (e.newValue === 'terang' || e.newValue === 'gelap')) {
                document.documentElement.setAttribute('data-tema', e.newValue);
                sinkronTema();
            }
        });
        document.getElementById('akses-atur-ulang').addEventListener('click', function () {
            keadaan = { teks: bawaan.teks, kontras: false, animasi: false, tautan: false, lega: false };
            terapkan(true);
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !panel.hidden) {
                buka(false);
                pemicu.classList.remove('akses-tanpa-cincin');
                pemicu.focus();
            }
        });
        document.addEventListener('click', function (e) {
            if (!panel.hidden && !kotak.contains(e.target)) {
                buka(false);
                pemicu.classList.add('akses-tanpa-cincin');
            }
        });
        terapkan(false);
        sinkronTema();
    })();
</script>
