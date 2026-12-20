@php
    defined('BASEPATH') || exit('No direct script access allowed');

    // Nomor diambil dari pengaturan tema; jika kosong, pakai telepon desa.
    $hd_aktif = theme_config('helpdesk_aktif', true);
    $hd_mentah = trim((string) theme_config('helpdesk_nomor'));
    if ($hd_mentah === '' && !empty($desa['telepon'])) {
        $hd_mentah = $desa['telepon'];
    }
    $hd_nomor = preg_replace('/\D+/', '', $hd_mentah);
    if (strpos($hd_nomor, '0') === 0) {
        $hd_nomor = '62' . substr($hd_nomor, 1);
    } elseif (strpos($hd_nomor, '8') === 0) {
        $hd_nomor = '62' . $hd_nomor;
    }
    $hd_pesan = trim((string) theme_config('helpdesk_pesan')) ?: 'Halo Admin Desa, saya ingin bertanya.';
    $hd_jam = trim((string) theme_config('helpdesk_jam'));
    $hd_link = $hd_nomor ? 'https://wa.me/' . $hd_nomor . '?text=' . rawurlencode($hd_pesan) : '';
@endphp

@if ($hd_aktif && $hd_link)
    <div class="helpdesk" id="helpdesk">
        <div class="helpdesk-popup" id="helpdesk-popup" role="dialog" aria-label="Helpdesk Desa" aria-hidden="true">
            <div class="helpdesk-kepala">
                <div>
                    <strong>Helpdesk Desa</strong>
                    <span>Ada yang bisa kami bantu?</span>
                </div>
                <button type="button" class="helpdesk-tutup" id="helpdesk-tutup" aria-label="Tutup"><i class="fa fa-times"></i></button>
            </div>
            <div class="helpdesk-isi">
                <p>Tanyakan layanan surat, data kependudukan, atau informasi desa lainnya langsung ke admin lewat WhatsApp.</p>
                @if ($hd_jam)
                    <p class="helpdesk-jam"><i class="fa fa-clock-o"></i> {{ $hd_jam }}</p>
                @endif
                <a class="helpdesk-wa" href="{{ $hd_link }}" target="_blank" rel="noopener noreferrer">
                    <i class="fa fa-whatsapp"></i> Chat via WhatsApp
                </a>
                <a class="helpdesk-alt" href="{{ site_url('pengaduan') }}">Atau sampaikan lewat Pengaduan</a>
            </div>
        </div>
        <button type="button" class="helpdesk-fab" id="helpdesk-fab" aria-expanded="false" aria-controls="helpdesk-popup" aria-label="Buka helpdesk">
            <i class="fa fa-whatsapp"></i><span>Bantuan</span>
        </button>
    </div>
    <script>
        (function() {
            var kotak = document.getElementById('helpdesk');
            var fab = document.getElementById('helpdesk-fab');
            var popup = document.getElementById('helpdesk-popup');
            if (!kotak || !fab || !popup) return;

            function atur(buka) {
                kotak.classList.toggle('terbuka', buka);
                fab.setAttribute('aria-expanded', buka ? 'true' : 'false');
                popup.setAttribute('aria-hidden', buka ? 'false' : 'true');
            }
            fab.addEventListener('click', function() { atur(!kotak.classList.contains('terbuka')); });
            document.getElementById('helpdesk-tutup').addEventListener('click', function() { atur(false); });
            document.addEventListener('keydown', function(e) { if (e.key === 'Escape') atur(false); });
            document.addEventListener('click', function(e) { if (!kotak.contains(e.target)) atur(false); });
        })();
    </script>
@endif
