@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp

<!-- widget Aparatur Desa (kartu berjalan menyamping, loop mulus) -->
<div class="single_bottom_rightbar widget-aparatur">
    <h2 class="box-title">
        <i class="fa fa-user"></i>&ensp;{{ $judul_widget }}
    </h2>
    <ul class="daftar-aparatur" tabindex="0" aria-label="Daftar aparatur desa, geser menyamping untuk melihat semuanya">
        @foreach (collect($aparatur_desa['daftar_perangkat']) as $data)
            @php $jabatan_tampil = str_replace('Kepala Wilayah', 'Kawil', $data['jabatan']); @endphp
            <li>
                <img data-src="{{ $data['foto'] }}" src="{{ asset('images/img-loader.gif') }}" class="yall_lazy" alt="{{ $data['nama'] }}" loading="lazy" decoding="async">
                <span><b title="{{ $data['nama'] }}">{{ $data['nama'] }}</b><small title="{{ $data['jabatan'] }}">{{ $jabatan_tampil }}</small></span>
            </li>
        @endforeach
    </ul>
</div>
<script>
(function () {
    var daftar = document.currentScript.previousElementSibling.querySelector('.daftar-aparatur');
    if (!daftar || daftar.children.length < 2) return;
    // Gandakan kartu sekali agar loop menyamping mulus tanpa lompatan.
    var asli = Array.prototype.slice.call(daftar.children);
    var salinanPertama = null;
    asli.forEach(function (li) {
        var salinan = li.cloneNode(true);
        salinan.setAttribute('aria-hidden', 'true');
        var img = salinan.querySelector('img');
        if (img && img.getAttribute('data-src')) {
            img.src = img.getAttribute('data-src');
            img.removeAttribute('data-src');
            img.classList.remove('yall_lazy');
            img.alt = '';
        }
        if (!salinanPertama) salinanPertama = salinan;
        daftar.appendChild(salinan);
    });
    var gerakMedia = window.matchMedia('(prefers-reduced-motion: reduce)');
    var berhenti = false, terlihat = true, sentuhSampai = 0, terakhir = null;
    var aksesBerhenti = !!window.__aksesKurangiAnimasi || gerakMedia.matches;
    /* Sakelar Kurangi animasi dua arah: dinyalakan berhenti, dimatikan
       berjalan lagi tanpa muat ulang. prefers-reduced-motion sistem
       tetap menang selama menyala. */
    document.addEventListener('akses-animasi', function (e) {
        aksesBerhenti = !!(e.detail && e.detail.aktif) || gerakMedia.matches;
        terakhir = null;
        posisi = daftar.scrollLeft;
    });
    if (gerakMedia.addEventListener) {
        gerakMedia.addEventListener('change', function () {
            aksesBerhenti = !!window.__aksesKurangiAnimasi || gerakMedia.matches;
            terakhir = null;
            posisi = daftar.scrollLeft;
        });
    }
    /* Akumulator pecahan: tambahan <1px per frame hilang bila langsung
       ditambahkan ke scrollLeft yang dibulatkan browser. */
    var posisi = daftar.scrollLeft;
    function jeda() { berhenti = true; }
    function jalan() { berhenti = false; terakhir = null; posisi = daftar.scrollLeft; }
    daftar.addEventListener('mouseenter', jeda);
    daftar.addEventListener('mouseleave', jalan);
    daftar.addEventListener('focusin', jeda);
    daftar.addEventListener('focusout', jalan);
    daftar.addEventListener('touchstart', function () { sentuhSampai = Infinity; }, { passive: true });
    daftar.addEventListener('touchend', function () { sentuhSampai = Date.now() + 1800; }, { passive: true });
    daftar.addEventListener('pointerdown', function () { sentuhSampai = Infinity; });
    daftar.addEventListener('pointerup', function () { sentuhSampai = Date.now() + 1800; });
    daftar.addEventListener('scroll', function () {
        if (berhenti || Date.now() < sentuhSampai) posisi = daftar.scrollLeft;
    }, { passive: true });
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(function (entri) {
            terlihat = entri[0].isIntersecting;
            terakhir = null;
        }).observe(daftar);
    }
    function langkah(waktu) {
        requestAnimationFrame(langkah);
        if (aksesBerhenti || berhenti || !terlihat || document.hidden || Date.now() < sentuhSampai) { terakhir = null; return; }
        if (terakhir === null) { terakhir = waktu; return; }
        var dt = Math.min(waktu - terakhir, 100);
        terakhir = waktu;
        posisi += dt * 0.028; // pelan: sekitar 28px per detik
        var jarakLoop = salinanPertama ? salinanPertama.offsetLeft - asli[0].offsetLeft : 0;
        if (jarakLoop > 0 && posisi >= jarakLoop) posisi -= jarakLoop;
        daftar.scrollLeft = posisi;
    }
    requestAnimationFrame(langkah);
})();
</script>
