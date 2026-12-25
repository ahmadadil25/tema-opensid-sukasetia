@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp

<script defer src="{{ theme_asset('js/wow.min.js') }}"></script>
<script defer src="{{ theme_asset('js/slick.min.js') }}"></script>
<script defer src="{{ theme_asset('js/custom.js') }}&amp;r=20261222p90"></script>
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
            <div class="helpdesk-aksi">
                                <button type="button" class="helpdesk-tombol helpdesk-chat" id="helpdesk-chat"><i class="fa fa-comments" aria-hidden="true"></i> <span>Chat Petugas (Uji Coba)</span></button>
                                <p class="helpdesk-chat-catatan">Chat ini masih uji coba. Jangan kirim NIK, nomor KK, PIN, kata sandi, atau foto KTP.</p>
                                <p class="helpdesk-chat-status" id="helpdesk-chat-status" role="status" hidden></p>
                                <a class="helpdesk-tombol" href="{{ site_url('pengaduan') }}"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Formulir Pengaduan</a>
                                    <a class="helpdesk-tombol" href="{{ site_url('layanan-mandiri') }}"><i class="fa fa-file-text-o" aria-hidden="true"></i> Layanan Mandiri</a>
                            </div>
            <h3 class="helpdesk-sub">Pertanyaan umum</h3>
            @php
                // FAQ dinamis (22 Des 2026): operator mengedit artikel statis
                // slug faq-bantuan-website di panel admin. Format: Heading 2/3
                // = pertanyaan, paragraf di bawahnya = jawaban. Artikel
                // kosong/tidak ada/gagal dibaca -> FAQ cadangan di bawah ini.
                $faq_bantuan = [];
                try {
                    $artikel_faq = \App\Models\Artikel::where('slug', 'faq-bantuan-website')
                        ->where('enabled', 1)->first();
                    if ($artikel_faq && trim((string) $artikel_faq->isi) !== '') {
                        if (preg_match_all('/<h[23][^>]*>(.*?)<\/h[23]>\s*(.*?)(?=<h[23][^>]*>|\z)/is', $artikel_faq->isi, $cocok, PREG_SET_ORDER)) {
                            foreach (array_slice($cocok, 0, 12) as $item) {
                                $tanya = trim(html_entity_decode(strip_tags($item[1]), ENT_QUOTES, 'UTF-8'));
                                $jawab = trim(strip_tags($item[2], '<p><br><b><strong><i><em><ul><ol><li>'));
                                $jawab = preg_replace('/<(p|b|strong|i|em|ul|ol|li)\s[^>]*>/i', '<$1>', $jawab);
                                if ($tanya !== '' && trim(strip_tags($jawab)) !== '') {
                                    $faq_bantuan[] = ['tanya' => $tanya, 'jawab' => $jawab];
                                }
                            }
                        }
                    }
                } catch (\Throwable $e) {
                    $faq_bantuan = [];
                }
                if (empty($faq_bantuan)) {
                    $faq_bantuan = [
                        ['tanya' => 'Bagaimana cara mengurus surat?', 'jawab' => '<p>Masuk ke <b>Layanan Mandiri</b> dengan akun Anda, lalu pilih surat yang dibutuhkan. Belum punya akun? Pilih <b>Daftar Akun Baru</b> di halaman Layanan Mandiri.</p>'],
                        ['tanya' => 'Bagaimana menyampaikan keluhan atau saran?', 'jawab' => '<p>Gunakan <b>Formulir Pengaduan</b> di atas. Tulis keluhan, aspirasi, atau saran Anda dan kirim. Mohon jangan menulis NIK atau data pribadi sensitif di kolom pesan.</p>'],
                        ['tanya' => 'Di mana alamat kantor desa?', 'jawab' => '<p>Desa Sukasetia, Kec. Cisayong, Kab. Tasikmalaya. Lihat peta dan alamat lengkap di halaman beranda bagian Lokasi Kantor.</p>'],
                        ['tanya' => 'Kapan kantor desa buka?', 'jawab' => '<p>Informasi jam layanan akan diperbarui. Untuk saat ini, sampaikan keperluan Anda lewat Formulir Pengaduan atau hubungi Pemerintah Desa Sukasetia.</p>'],
                    ];
                }
            @endphp
            @foreach ($faq_bantuan as $faq)
            <details class="helpdesk-faq">
                <summary>{{ $faq['tanya'] }}</summary>
                <div class="helpdesk-faq-jawaban">{!! $faq['jawab'] !!}</div>
            </details>
            @endforeach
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
        var chat = document.getElementById('helpdesk-chat');
        var chatLabel = chat ? chat.querySelector('span') : null;
        var chatStatus = document.getElementById('helpdesk-chat-status');
        var tawkState = 'idle'; /* idle | loading | ready | error */
        var tawkPending = false;
        var tawkTimer = null;
        var tawkScript = null;
        function chatSetStatus(pesan) {
            if (!chatStatus) return;
            chatStatus.textContent = pesan || '';
            chatStatus.hidden = !pesan;
        }
        function chatReset() {
            if (chat) chat.disabled = false;
            if (chatLabel) chatLabel.textContent = 'Chat Petugas (Uji Coba)';
        }
        function sembunyikanBubble() {
            document.documentElement.classList.remove('tawk-chat-terbuka');
            try { if (window.Tawk_API && Tawk_API.hideWidget) Tawk_API.hideWidget(); } catch (e) {}
        }
        function tawkGagal() {
            if (tawkTimer) { clearTimeout(tawkTimer); tawkTimer = null; }
            tawkState = 'error';
            tawkPending = false;
            if (tawkScript && tawkScript.parentNode) tawkScript.parentNode.removeChild(tawkScript);
            tawkScript = null;
            chatReset();
            buka(true);
            chatSetStatus('Chat belum bisa dimuat. Coba lagi, atau sampaikan keperluan Anda lewat Formulir Pengaduan di bawah ini.');
        }
        function bukaChat() {
            try {
                if (!window.Tawk_API || !Tawk_API.maximize) throw new Error('tawk belum siap');
                buka(false);
                document.documentElement.classList.add('tawk-chat-terbuka');
                if (Tawk_API.showWidget) Tawk_API.showWidget();
                Tawk_API.maximize();
                chatReset();
                chatSetStatus('');
            } catch (e) { tawkGagal(); }
        }
        function muatTawk() {
            if (tawkState === 'loading' || tawkState === 'ready') return;
            tawkState = 'loading';
            window.Tawk_API = window.Tawk_API || {};
            window.Tawk_LoadStart = new Date();
            /* Sembunyikan sebelum widget sempat tampil, supaya tombol tawk
               tidak berkedip saat panel Bantuan pertama dibuka. */
            Tawk_API.onBeforeLoad = sembunyikanBubble;
            Tawk_API.onLoad = function () {
                if (tawkTimer) { clearTimeout(tawkTimer); tawkTimer = null; }
                tawkState = 'ready';
                sembunyikanBubble();
                if (tawkPending) { tawkPending = false; bukaChat(); }
            };
            Tawk_API.onChatMinimized = sembunyikanBubble;
            Tawk_API.onChatEnded = sembunyikanBubble;
            if (tawkScript && tawkScript.parentNode) tawkScript.parentNode.removeChild(tawkScript);
            tawkScript = document.createElement('script');
            tawkScript.async = true;
            tawkScript.src = 'https://embed.tawk.to/6b290559ac552a43c3687274/1kac3pqsh';
            tawkScript.charset = 'UTF-8';
            tawkScript.setAttribute('crossorigin', '*');
            tawkScript.onerror = function () { if (tawkPending) tawkGagal(); else { tawkState = 'error'; if (tawkTimer) clearTimeout(tawkTimer); } };
            tawkTimer = setTimeout(function () {
                if (tawkState !== 'ready') { if (tawkPending) tawkGagal(); else tawkState = 'error'; }
            }, 15000);
            var pertama = document.getElementsByTagName('script')[0];
            pertama.parentNode.insertBefore(tawkScript, pertama);
        }
        function buka(tampil) {
            panel.hidden = !tampil;
            kotak.classList.toggle('terbuka', tampil);
            pemicu.setAttribute('aria-expanded', tampil ? 'true' : 'false');
            if (tampil && wa) {
                var pesan = 'Halo Pemdes ' + kotak.getAttribute('data-nama') + ', saya ingin bertanya.\n(Dari halaman: ' + location.href + ')';
                wa.href = 'https://wa.me/' + kotak.getAttribute('data-wa') + '?text=' + encodeURIComponent(pesan);
            }
            if (tampil && tawkState === 'idle') muatTawk();
        }
        pemicu.addEventListener('click', function () { buka(panel.hidden); });
        if (chat) chat.addEventListener('click', function () {
            chatSetStatus('');
            if (tawkState === 'ready') { bukaChat(); return; }
            tawkPending = true;
            chat.disabled = true;
            if (chatLabel) chatLabel.textContent = 'Memuat chat…';
            chatSetStatus('Memuat chat uji coba…');
            muatTawk();
        });
        panel.querySelector('.helpdesk-tutup').addEventListener('click', function () { buka(false); pemicu.focus(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !panel.hidden) { buka(false); pemicu.focus(); } });
        document.addEventListener('click', function (e) { if (!panel.hidden && !kotak.contains(e.target)) buka(false); });
    })();
</script>

@include('theme::partials.aksesibilitas')

@include('theme::partials.bar-bawah')
