@php
    // ==== PENGATURAN HELPDESK (ubah di sini) ====
    // Nomor WhatsApp Pemdes. Kosong = otomatis pakai nomor telepon desa dari OpenSID.
    $hd_wa = '';
    // Jam layanan yang ditampilkan di popup. CEK dan sesuaikan dengan jam kantor desa.
    $hd_jam = 'Senin–Jumat, 08.00–15.00 WIB';
    // =============================================
    $hd_nomor = preg_replace('/\D+/', '', $hd_wa !== '' ? $hd_wa : ($desa['telepon'] ?? ''));
    if ($hd_nomor !== '' && strpos($hd_nomor, '0') === 0) {
        $hd_nomor = '62' . substr($hd_nomor, 1);
    }
    $hd_nama = ucwords(setting('sebutan_desa')) . ($desa['nama_desa'] ? ' ' . $desa['nama_desa'] : '');
@endphp
<style>
/* Helpdesk: tombol bantuan mengambang + panel popup di semua halaman.
   Hapus @include('theme::partials.helpdesk') di template.blade.php untuk mematikan. */
.helpdesk { position: fixed; right: 20px; bottom: 20px; z-index: 1100; font-family: var(--font, inherit); }
.helpdesk-pemicu { display: inline-flex; align-items: center; gap: 8px; height: 50px; padding: 0 20px; border: 0; border-radius: 999px; cursor: pointer; font-size: 14px; font-weight: 700; color: #fff; background: linear-gradient(180deg, #1ccb97, #0fa57c); box-shadow: 0 12px 28px -10px rgba(8, 40, 30, .6); transition: transform .15s, filter .15s; }
.helpdesk-pemicu:hover { filter: brightness(1.06); transform: translateY(-1px); }
.helpdesk-pemicu i { font-size: 18px; }
.helpdesk-panel { position: absolute; right: 0; bottom: 64px; width: 360px; max-width: calc(100vw - 32px); max-height: min(560px, calc(100vh - 110px)); overflow-y: auto; border: 1px solid var(--color-border); border-radius: 18px; background: var(--color-surface); color: var(--color-text); box-shadow: 0 24px 60px -20px rgba(0, 0, 0, .45); }
.helpdesk-panel[hidden] { display: none; }
.helpdesk-kepala { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 16px 18px; border-radius: 17px 17px 0 0; background: linear-gradient(135deg, #04291f, #0b4d38 60%, #0f7a58); color: #fff; }
.helpdesk-judul { font-size: 16px; font-weight: 700; }
.helpdesk-judul i { margin-right: 6px; }
.helpdesk-tutup { width: 32px; height: 32px; border: 0; border-radius: 50%; cursor: pointer; color: #fff; background: rgba(255, 255, 255, .16); }
.helpdesk-tutup:hover { background: rgba(255, 255, 255, .28); }
.helpdesk-isi { padding: 16px 18px 18px; }
.helpdesk-sapa { margin: 0 0 6px; font-size: 14.5px; }
.helpdesk-jam { margin: 0 0 14px; font-size: 12.5px; color: var(--color-text-muted); }
.helpdesk-aksi { display: flex; flex-direction: column; gap: 8px; }
.helpdesk-tombol { display: flex; align-items: center; gap: 10px; padding: 11px 14px; border: 1px solid var(--color-border); border-radius: 12px; font-size: 14px; font-weight: 600; color: var(--color-text) !important; background: var(--color-surface); text-decoration: none !important; transition: background .15s, border-color .15s; }
.helpdesk-tombol:hover { background: var(--color-accent-soft); border-color: var(--color-accent); }
.helpdesk-tombol i { width: 18px; text-align: center; color: var(--color-accent); }
.helpdesk-wa { color: #fff !important; border-color: transparent; background: #12a37a; }
.helpdesk-wa i { color: #fff; }
.helpdesk-wa:hover { background: #0e8e6a; border-color: transparent; }
.helpdesk-sub { margin: 18px 0 8px; font-size: 13px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--color-text-muted); }
.helpdesk-faq { border-top: 1px solid var(--color-border); }
.helpdesk-faq summary { padding: 11px 0; cursor: pointer; font-size: 14px; font-weight: 600; list-style-position: inside; }
.helpdesk-faq p { margin: 0 0 12px; font-size: 13.5px; line-height: 1.6; color: var(--color-text-muted); }
/* Tombol "ke atas" bawaan digeser naik supaya tidak bertumpuk */
body .scrollToTop { bottom: 84px !important; right: 24px !important; }
@media (max-width: 560px) {
    .helpdesk { right: 14px; bottom: 14px; }
    .helpdesk-pemicu span { display: none; }
    .helpdesk-pemicu { width: 52px; height: 52px; padding: 0; justify-content: center; }
    body .scrollToTop { right: 18px !important; bottom: 78px !important; }
}
@media print { .helpdesk { display: none !important; } }
@media (prefers-reduced-motion: reduce) { .helpdesk-pemicu { transition: none; } }
</style>
<div class="helpdesk" id="helpdesk" data-wa="{{ $hd_nomor }}" data-nama="{{ $hd_nama }}">
    <section class="helpdesk-panel" id="helpdesk-panel" role="dialog" aria-label="Pusat bantuan {{ $hd_nama }}" hidden>
        <header class="helpdesk-kepala">
            <span class="helpdesk-judul"><i class="fa fa-comments" aria-hidden="true"></i> Ada yang bisa dibantu?</span>
            <button type="button" class="helpdesk-tutup" aria-label="Tutup bantuan"><i class="fa fa-times" aria-hidden="true"></i></button>
        </header>
        <div class="helpdesk-isi">
            <p class="helpdesk-sapa">Halo! Pilih bantuan di bawah, atau hubungi kami langsung.</p>
            <p class="helpdesk-jam"><i class="fa fa-clock-o" aria-hidden="true"></i> Jam layanan: {{ $hd_jam }}</p>
            <div class="helpdesk-aksi">
                @if ($hd_nomor !== '')
                    <a class="helpdesk-tombol helpdesk-wa" id="helpdesk-wa" href="https://wa.me/{{ $hd_nomor }}" target="_blank" rel="noopener noreferrer"><i class="fa fa-whatsapp" aria-hidden="true"></i> Chat WhatsApp Pemdes</a>
                @endif
                <a class="helpdesk-tombol" href="{{ site_url('pengaduan') }}#buat"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Buat Pengaduan</a>
                @if ((bool) setting('layanan_mandiri'))
                    <a class="helpdesk-tombol" href="{{ site_url('layanan-mandiri') }}"><i class="fa fa-file-text-o" aria-hidden="true"></i> Layanan Mandiri</a>
                @endif
            </div>
            <h3 class="helpdesk-sub">Pertanyaan umum</h3>
            <details class="helpdesk-faq">
                <summary>Bagaimana cara mengurus surat?</summary>
                <p>Masuk ke <b>Layanan Mandiri</b> dengan akun Anda, lalu pilih surat yang dibutuhkan. Belum punya akun? Pilih <b>Daftar Akun Baru</b> di halaman Layanan Mandiri.</p>
            </details>
            <details class="helpdesk-faq">
                <summary>Bagaimana menyampaikan keluhan atau saran?</summary>
                <p>Pilih <b>Buat Pengaduan</b> di atas. Tulis keluhan, aspirasi, atau saran Anda dan kirim. Mohon jangan menulis NIK atau data pribadi sensitif di kolom pesan.</p>
            </details>
            <details class="helpdesk-faq">
                <summary>Di mana alamat kantor desa?</summary>
                <p>{{ $hd_nama }}, {{ ucwords(setting('sebutan_kecamatan_singkat') . ' ' . $desa['nama_kecamatan']) }}, {{ ucwords(setting('sebutan_kabupaten_singkat') . ' ' . $desa['nama_kabupaten']) }}. Lihat peta dan alamat lengkap di halaman beranda bagian Lokasi Kantor.</p>
            </details>
            <details class="helpdesk-faq">
                <summary>Kapan kantor desa buka?</summary>
                <p>{{ $hd_jam }}. Di luar jam itu, kirim pesan lewat WhatsApp atau Buat Pengaduan, nanti dibalas pada jam layanan berikutnya.</p>
            </details>
        </div>
    </section>
    <button type="button" class="helpdesk-pemicu" id="helpdesk-pemicu" aria-expanded="false" aria-controls="helpdesk-panel">
        <i class="fa fa-comments" aria-hidden="true"></i><span>Bantuan</span>
    </button>
</div>
<script>
    (function () {
        var kotak = document.getElementById('helpdesk');
        if (!kotak) return;
        var pemicu = document.getElementById('helpdesk-pemicu');
        var panel = document.getElementById('helpdesk-panel');
        var wa = document.getElementById('helpdesk-wa');
        function buka(tampil) {
            panel.hidden = !tampil;
            kotak.classList.toggle('terbuka', tampil);
            pemicu.setAttribute('aria-expanded', tampil ? 'true' : 'false');
            if (tampil && wa) {
                var pesan = 'Halo Pemdes ' + kotak.getAttribute('data-nama') + ', saya ingin bertanya.\n(Dari halaman: ' + location.href + ')';
                wa.href = 'https://wa.me/' + kotak.getAttribute('data-wa') + '?text=' + encodeURIComponent(pesan);
            }
        }
        pemicu.addEventListener('click', function () { buka(panel.hidden); });
        panel.querySelector('.helpdesk-tutup').addEventListener('click', function () { buka(false); pemicu.focus(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !panel.hidden) { buka(false); pemicu.focus(); } });
        document.addEventListener('click', function (e) { if (!panel.hidden && !kotak.contains(e.target)) buka(false); });
    })();
</script>
