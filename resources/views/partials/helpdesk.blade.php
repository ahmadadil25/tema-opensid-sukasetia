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
                <a class="helpdesk-tombol" href="{{ site_url('pengaduan') }}"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Formulir Pengaduan</a>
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
                <p>Gunakan <b>Formulir Pengaduan</b> di atas. Tulis keluhan, aspirasi, atau saran Anda dan kirim. Mohon jangan menulis NIK atau data pribadi sensitif di kolom pesan.</p>
            </details>
            <details class="helpdesk-faq">
                <summary>Di mana alamat kantor desa?</summary>
                <p>{{ $hd_nama }}, {{ ucwords(setting('sebutan_kecamatan_singkat') . ' ' . $desa['nama_kecamatan']) }}, {{ ucwords(setting('sebutan_kabupaten_singkat') . ' ' . $desa['nama_kabupaten']) }}. Lihat peta dan alamat lengkap di halaman beranda bagian Lokasi Kantor.</p>
            </details>
            <details class="helpdesk-faq">
                <summary>Kapan kantor desa buka?</summary>
                <p>{{ $hd_jam }}. Di luar jam itu, kirim pesan lewat WhatsApp atau Formulir Pengaduan, nanti dibalas pada jam layanan berikutnya.</p>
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
