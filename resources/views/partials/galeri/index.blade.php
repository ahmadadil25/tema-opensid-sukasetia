
@extends('theme::layouts.full-content')

@push('styles')
<style>
    /* ===== GALLERY MAIN ===== */
    .village-gallery {
        --gallery-green: #174637;
        --gallery-accent: #4d8067;
        --gallery-bg: #f5f8f6;
        --gallery-text: #24372e;

        color: var(--gallery-text);
        padding-bottom: 35px;
    }

    .village-gallery * {
        box-sizing: border-box;
    }

    .gallery-heading {
        margin-bottom: 28px;
        padding: 10px 0 20px;
        border-bottom: 1px solid #dce6df;
    }

    .gallery-eyebrow {
        display: inline-block;
        color: var(--gallery-accent);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .gallery-heading h2 {
        color: var(--gallery-green);
        font-size: clamp(25px, 4vw, 36px);
        font-weight: 800;
        margin: 0 0 9px;
        line-height: 1.25;
    }

    .gallery-heading p {
        color: #748078;
        font-size: 14px;
        margin: 0;
    }

    .gallery-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .gallery-toolbar-info {
        font-size: 13px;
        color: #718077;
    }

    .gallery-search {
        width: 100%;
        max-width: 310px;
        position: relative;
    }

    .gallery-search input {
        width: 100%;
        height: 43px;
        border: 1px solid #dce5df;
        border-radius: 9px;
        padding: 0 15px 0 40px;
        outline: none;
        background: #fff;
        color: #26392f;
        font-size: 13px;
        transition: .2s;
    }

    .gallery-search input:focus {
        border-color: var(--gallery-accent);
        box-shadow: 0 0 0 3px rgba(77,128,103,.10);
    }

    .gallery-search span {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #89978e;
        pointer-events: none;
    }

    /* ===== MASONRY GRID ===== */
    #galeri-list {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
        min-height: 100px;
    }

    .gallery-item {
        min-width: 0;
        animation: galleryAppear .45s ease both;
    }

    @keyframes galleryAppear {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .gallery-card {
        display: block;
        height: 100%;
        overflow: hidden;
        background: #fff;
        border-radius: 13px;
        border: 1px solid #e7ece8;
        text-decoration: none !important;
        color: inherit !important;
        box-shadow: 0 3px 12px rgba(26,57,41,.035);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .gallery-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px rgba(26,57,41,.11);
    }

    .gallery-image-wrap {
        position: relative;
        overflow: hidden;
        height: 235px;
        background: #e9efeb;
    }

    .gallery-image {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .5s ease;
        cursor: zoom-in;
    }

    .gallery-card:hover .gallery-image {
        transform: scale(1.06);
    }

    .gallery-image-placeholder {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #8b9a90;
        font-size: 35px;
    }

    .gallery-overlay {
        position: absolute;
        inset: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        background: rgba(16,44,31,.35);
        opacity: 0;
        transition: opacity .25s;
        pointer-events: none;
    }

    .gallery-overlay span {
        background: rgba(255,255,255,.95);
        color: var(--gallery-green);
        width: 43px;
        height: 43px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 18px;
    }

    .gallery-card:hover .gallery-overlay {
        opacity: 1;
    }

    .gallery-card-body {
        padding: 17px 18px;
    }

    .gallery-label {
        display: inline-block;
        color: var(--gallery-accent);
        background: #edf5ef;
        border-radius: 5px;
        padding: 4px 9px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .7px;
        text-transform: uppercase;
        margin-bottom: 9px;
    }

    .gallery-title {
        color: #26392f;
        font-size: 15px;
        font-weight: 750;
        line-height: 1.5;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .gallery-card-footer {
        border-top: 1px solid #edf0ed;
        margin-top: 12px;
        padding-top: 11px;
        color: #89968e;
        font-size: 11px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .gallery-card-footer span:last-child {
        color: var(--gallery-accent);
        font-weight: 700;
    }

    /* ===== EMPTY AND LOADING ===== */
    .gallery-message {
        grid-column: 1 / -1;
        text-align: center;
        background: #fff;
        padding: 45px 20px;
        border: 1px solid #e6ece7;
        border-radius: 12px;
        color: #75847a;
    }

    .gallery-message .message-icon {
        display: block;
        font-size: 36px;
        margin-bottom: 12px;
    }

    /* ===== LIGHTBOX ===== */
    .gallery-lightbox {
        position: fixed;
        inset: 0;
        z-index: 99999;
        background: rgba(8,18,13,.94);
        display: none;
        justify-content: center;
        align-items: center;
        padding: 65px 20px 35px;
    }

    .gallery-lightbox.active {
        display: flex;
        animation: lightboxFade .2s ease;
    }

    @keyframes lightboxFade {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .lightbox-content {
        max-width: 1050px;
        width: 100%;
        text-align: center;
    }

    .lightbox-content img {
        max-width: 100%;
        max-height: 76vh;
        object-fit: contain;
        border-radius: 7px;
        box-shadow: 0 10px 50px rgba(0,0,0,.3);
    }

    .lightbox-caption {
        color: #fff;
        font-size: 14px;
        margin-top: 15px;
    }

    .lightbox-close {
        position: absolute;
        top: 18px;
        right: 25px;
        color: #fff;
        background: transparent;
        border: 0;
        font-size: 35px;
        cursor: pointer;
        line-height: 1;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 991px) {
        #galeri-list {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
        }
    }

    @media (max-width: 575px) {
        #galeri-list {
            grid-template-columns: 1fr;
            gap: 17px;
        }

        .gallery-image-wrap {
            height: 225px;
        }

        .gallery-toolbar {
            align-items: stretch;
        }

        .gallery-search {
            max-width: none;
        }

        .gallery-heading {
            margin-bottom: 20px;
        }
    }
</style>
@endpush


@section('content')

<div class="village-gallery">

    <!-- HEADER -->
    <div class="gallery-heading">
        <span class="gallery-eyebrow">Dokumentasi Desa Sukasetia</span>

        <h2>
            @if ($is_detail)
                <a href="{{ ci_route('galeri') }}"
                   style="color:inherit;text-decoration:none;">
                    Album Galeri
                </a>
            @else
                Galeri Desa
            @endif
            {{ $title_galeri }}
        </h2>

        <p>
            Kumpulan dokumentasi kegiatan, keindahan, dan kehidupan
            masyarakat Desa Sukasetia.
        </p>
    </div>

    <!-- TOOLBAR -->
    <div class="gallery-toolbar">

        <div class="gallery-toolbar-info">
            <span id="gallery-count">Memuat dokumentasi...</span>
        </div>

        <div class="gallery-search">
            <span>⌕</span>
            <input
                type="search"
                id="gallery-search"
                placeholder="Cari nama album..."
                autocomplete="off"
            >
        </div>

    </div>

    <!-- GALLERY -->
    <div id="galeri-list"></div>

    @include('theme::commons.pagination')

</div>

<!-- LIGHTBOX -->
<div class="gallery-lightbox" id="gallery-lightbox">

    <button class="lightbox-close"
            type="button"
            aria-label="Tutup">&times;</button>

    <div class="lightbox-content">
        <img src="" id="lightbox-image" alt="Foto galeri">
        <div class="lightbox-caption" id="lightbox-caption"></div>
    </div>

</div>

@endsection


@push('scripts')
<script>
$(document).ready(function () {

    const parent = @json($parent);
    const routeGaleri = @json(ci_route('internal_api.galeri'));

    let pageSizes = 6;
    let currentData = [];
    let currentPage = 1;

    if (parent) {
        pageSizes = 10;
    }

    const galeriList = document.getElementById('galeri-list');
    const galleryCount = document.getElementById('gallery-count');
    const searchInput = document.getElementById('gallery-search');

    /* ===== LOAD GALLERY ===== */
    function loadGaleri(pageNumber) {

        currentPage = pageNumber;

        galleryCount.textContent = 'Memuat dokumentasi...';

        galeriList.innerHTML = `
            <div class="gallery-message">
                <span class="message-icon">◌</span>
                <strong>Memuat galeri...</strong>
                <p>Mohon tunggu sebentar.</p>
            </div>
        `;

        let url = routeGaleri;

        if (parent) {
            url += '/' + encodeURIComponent(parent);
        }

        url += '?sort=-tgl_upload&page[number]='
            + pageNumber
            + '&page[size]='
            + pageSizes;

        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',

            success: function (data) {

                currentData = data.data || [];

                displayGaleri(currentData);

                if (typeof initPagination === 'function') {
                    initPagination(data);
                }
            },

            error: function () {

                galeriList.innerHTML = `
                    <div class="gallery-message">
                        <span class="message-icon">!</span>
                        <strong>Gagal memuat galeri</strong>
                        <p>Silakan coba beberapa saat lagi.</p>
                        <button type="button"
                                class="btn btn-success btn-sm"
                                id="gallery-retry">
                            Coba Lagi
                        </button>
                    </div>
                `;

                galleryCount.textContent = 'Terjadi kesalahan';
            }
        });
    }


    /* ===== DISPLAY GALLERY ===== */
    function displayGaleri(items) {

        galeriList.innerHTML = '';

        galleryCount.textContent =
            items.length + ' album ditemukan';

        if (!items.length) {

            galeriList.innerHTML = `
                <div class="gallery-message">
                    <span class="message-icon">▧</span>
                    <strong>Album tidak ditemukan</strong>
                    <p>Belum ada dokumentasi yang tersedia.</p>
                </div>
            `;

            return;
        }

        items.forEach(function (item) {

            const attributes = item.attributes || {};

            const name = attributes.nama || 'Album tanpa judul';
            const imageUrl = attributes.src_gambar || '';
            const detailUrl = attributes.url_detail || '#';

            const card = document.createElement('article');
            card.className = 'gallery-item';

            const link = document.createElement('a');
            link.className = 'gallery-card';
            link.href = detailUrl;

            const imageWrap = document.createElement('div');
            imageWrap.className = 'gallery-image-wrap';

            if (imageUrl) {

                const image = document.createElement('img');

                image.className = 'gallery-image';
                image.src = imageUrl;
                image.alt = name;
                image.loading = 'lazy';

                image.onerror = function () {
                    image.style.display = 'none';

                    const placeholder = document.createElement('div');
                    placeholder.className = 'gallery-image-placeholder';
                    placeholder.textContent = '▧';

                    imageWrap.insertBefore(placeholder, imageWrap.firstChild);
                };

                imageWrap.appendChild(image);

                const overlay = document.createElement('div');
                overlay.className = 'gallery-overlay';

                const zoomIcon = document.createElement('span');
                zoomIcon.textContent = '⌕';

                overlay.appendChild(zoomIcon);
                imageWrap.appendChild(overlay);

                image.addEventListener('click', function (event) {
                    event.preventDefault();
                    event.stopPropagation();

                    openLightbox(imageUrl, name);
                });

            } else {

                const placeholder = document.createElement('div');
                placeholder.className = 'gallery-image-placeholder';
                placeholder.textContent = '▧';

                imageWrap.appendChild(placeholder);
            }

            const body = document.createElement('div');
            body.className = 'gallery-card-body';

            const label = document.createElement('span');
            label.className = 'gallery-label';
            label.textContent = 'Dokumentasi Desa';

            const title = document.createElement('h3');
            title.className = 'gallery-title';
            title.textContent = name;

            const footer = document.createElement('div');
            footer.className = 'gallery-card-footer';

            const left = document.createElement('span');
            left.textContent = 'Galeri Sukasetia';

            const right = document.createElement('span');
            right.textContent = 'Lihat album →';

            footer.appendChild(left);
            footer.appendChild(right);

            body.appendChild(label);
            body.appendChild(title);
            body.appendChild(footer);

            link.appendChild(imageWrap);
            link.appendChild(body);

            card.appendChild(link);

            galeriList.appendChild(card);
        });
    }


    /* ===== SEARCH ===== */
    searchInput.addEventListener('input', function () {

        const keyword = this.value.toLowerCase().trim();

        const filtered = currentData.filter(function (item) {

            const name = (
                item.attributes.nama || ''
            ).toLowerCase();

            return name.includes(keyword);
        });

        displayGaleri(filtered);
    });


    /* ===== LIGHTBOX ===== */
    const lightbox = document.getElementById('gallery-lightbox');
    const lightboxImage = document.getElementById('lightbox-image');
    const lightboxCaption = document.getElementById('lightbox-caption');

    function openLightbox(src, caption) {

        lightboxImage.src = src;
        lightboxCaption.textContent = caption;

        lightbox.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {

        lightbox.classList.remove('active');
        lightboxImage.src = '';

        document.body.style.overflow = '';
    }

    document.querySelector('.lightbox-close')
        .addEventListener('click', closeLightbox);

    lightbox.addEventListener('click', function (event) {

        if (event.target === lightbox) {
            closeLightbox();
        }
    });

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            closeLightbox();
        }
    });


    /* ===== PAGINATION ===== */
    $('.pagination').on('click', '.btn-page', function () {

        const page = $(this).data('page');

        searchInput.value = '';

        loadGaleri(page);
    });


    /* ===== RETRY ===== */
    $(document).on('click', '#gallery-retry', function () {
        loadGaleri(currentPage);
    });


    /* ===== INITIAL LOAD ===== */
    loadGaleri(1);

});
</script>
@endpush
