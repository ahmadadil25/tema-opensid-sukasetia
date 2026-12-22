@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp

<!-- widget Aparatur Desa (kartu berjalan menyamping, loop mulus) -->
<div class="single_bottom_rightbar widget-aparatur">
    <h2 class="box-title">
        <i class="fa fa-user"></i>&ensp;{{ $judul_widget }}
    </h2>
    <ul class="daftar-aparatur" tabindex="0" aria-label="Daftar aparatur desa, geser menyamping untuk melihat semuanya">
        @foreach (collect($aparatur_desa['daftar_perangkat']) as $data)
            <li>
                <img data-src="{{ $data['foto'] }}" src="{{ asset('images/img-loader.gif') }}" class="yall_lazy" alt="{{ $data['nama'] }}" loading="lazy" decoding="async">
                <span><b>{{ $data['nama'] }}</b><small>{{ $data['jabatan'] }}</small></span>
            </li>
        @endforeach
    </ul>
    <a class="lihat-semua" href="{{ site_url('pemerintah') }}">Struktur Pemerintahan</a>
</div>
<script>
(function () {
    var daftar = document.currentScript.previousElementSibling.querySelector('.daftar-aparatur');
    if (!daftar || daftar.children.length < 2) return;
    // Gandakan kartu sekali agar loop menyamping mulus tanpa lompatan.
    var asli = Array.prototype.slice.call(daftar.children);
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
        daftar.appendChild(salinan);
    });
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var berhenti = false, terlihat = true, sentuhSampai = 0, terakhir = null;
    function jeda() { berhenti = true; }
    function jalan() { berhenti = false; terakhir = null; }
    daftar.addEventListener('mouseenter', jeda);
    daftar.addEventListener('mouseleave', jalan);
    daftar.addEventListener('focusin', jeda);
    daftar.addEventListener('focusout', jalan);
    daftar.addEventListener('touchstart', function () { sentuhSampai = Infinity; }, { passive: true });
    daftar.addEventListener('touchend', function () { sentuhSampai = Date.now() + 1800; }, { passive: true });
    daftar.addEventListener('pointerdown', function () { sentuhSampai = Infinity; });
    daftar.addEventListener('pointerup', function () { sentuhSampai = Date.now() + 1800; });
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(function (entri) {
            terlihat = entri[0].isIntersecting;
            terakhir = null;
        }).observe(daftar);
    }
    function langkah(waktu) {
        requestAnimationFrame(langkah);
        if (berhenti || !terlihat || document.hidden || Date.now() < sentuhSampai) { terakhir = null; return; }
        if (terakhir === null) { terakhir = waktu; return; }
        var dt = Math.min(waktu - terakhir, 100);
        terakhir = waktu;
        daftar.scrollLeft += dt * 0.028; // pelan: sekitar 28px per detik
        var separuh = daftar.scrollWidth / 2;
        if (separuh > 0 && daftar.scrollLeft >= separuh) daftar.scrollLeft -= separuh;
    }
    requestAnimationFrame(langkah);
})();
</script>
