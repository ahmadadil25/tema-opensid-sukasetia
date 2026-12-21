@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp

<script defer src="{{ theme_asset('js/wow.min.js') }}"></script>
<script defer src="{{ theme_asset('js/slick.min.js') }}"></script>
<script defer src="{{ theme_asset('js/custom.js') }}&amp;r=20261221a"></script>
<script>
    if (window.jQuery && $.fn.dataTable) {
        $.extend($.fn.dataTable.defaults, {
            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "Semua"]
            ],
            pageLength: 10,
            language: {
                url: "{{ asset('bootstrap/js/dataTables.indonesian.lang') }}",
            }
        });
    }
</script>
@if (!setting('inspect_element'))
    <script src="{{ asset('js/disabled.min.js') }}"></script>
@endif

<div class="helpdesk" id="helpdesk" data-wa="" data-nama="Desa Sukasetia">
    <section class="helpdesk-panel" id="helpdesk-panel" role="dialog" aria-label="Pusat bantuan Desa Sukasetia" hidden>
        <header class="helpdesk-kepala">
            <span class="helpdesk-judul"><i class="fa fa-comments" aria-hidden="true"></i> Ada yang bisa dibantu?</span>
            <button type="button" class="helpdesk-tutup" aria-label="Tutup bantuan"><i class="fa fa-times" aria-hidden="true"></i></button>
        </header>
        <div class="helpdesk-isi">
            <p class="helpdesk-sapa">Halo! Pilih bantuan di bawah, atau hubungi kami langsung.</p>
            <p class="helpdesk-jam"><i class="fa fa-clock-o" aria-hidden="true"></i> Jam layanan: Senin–Jumat, 08.00–15.00 WIB</p>
            <div class="helpdesk-aksi">
                                <a class="helpdesk-tombol" href="{{ site_url('pengaduan') }}"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Formulir Pengaduan</a>
                                    <a class="helpdesk-tombol" href="{{ site_url('layanan-mandiri') }}"><i class="fa fa-file-text-o" aria-hidden="true"></i> Layanan Mandiri</a>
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
                <p>Desa Sukasetia, Kec. Cisayong, Kab. Tasikmalaya. Lihat peta dan alamat lengkap di halaman beranda bagian Lokasi Kantor.</p>
            </details>
            <details class="helpdesk-faq">
                <summary>Kapan kantor desa buka?</summary>
                <p>Senin–Jumat, 08.00–15.00 WIB. Di luar jam itu, kirim pesan lewat WhatsApp atau Formulir Pengaduan, nanti dibalas pada jam layanan berikutnya.</p>
            </details>
        </div>
    </section>
    <button type="button" class="helpdesk-pemicu" id="helpdesk-pemicu" aria-expanded="false" aria-controls="helpdesk-panel" aria-label="Bantuan">
        <i class="fa fa-comments" aria-hidden="true"></i>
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
