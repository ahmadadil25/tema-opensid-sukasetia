@extends('theme::layouts.full-content')
@include('theme::commons.asset_peta')

@section('content')
    <div class="single_category wow fadeInDown">
        <h2> <span class="bold_line"><span></span></span> <span class="solid_line"></span> <span class="title_text">Pembangunan</span></h2>
    </div>

    <div class="box box-primary">
        <div class="box-body">
            <div class="row" id="pembangunan-list">
            </div>

            @include('theme::commons.pagination')
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            function loadPembangunan(params = {}) {
                const pageSize = {{ theme_config('jumlah_pembangunan_perhalaman') }};
                var apiPembangunan = `{{ route('api.pembangunan') }}?page[size]=${pageSize}`;

                $('#pagination-container').hide();

                $.get(apiPembangunan, params, function(data) {
                    var pembangunan = data.data;
                    var pembangunanList = $('#pembangunan-list');

                    pembangunanList.empty();

                    if (!pembangunan.length) {
                        pembangunanList.html(`<div class="pembangunan-kosong"><i class="fa fa-building-o" aria-hidden="true"></i><b>Belum ada data pembangunan</b>Data kegiatan pembangunan desa akan tampil di sini setelah diisi petugas melalui panel admin.</div>`);
                        return;
                    }

                    pembangunan.forEach(function(item) {
                        var a = item.attributes;
                        var url = SITE_URL + 'pembangunan/' + a.slug;
                        var fotoKosong = !a.foto || /no[-_ ]?image|not[-_ ]?available|placeholder|404-image|image-not-found/i.test(a.foto);
                        var fotoHTML = fotoKosong
                            ? `<div class="foto-kosong"><i class="fa fa-picture-o" aria-hidden="true"></i><span>Foto belum tersedia</span></div>`
                            : `<img src="${a.foto}" alt="Foto ${a.judul}" loading="lazy"/>`;
                        var keterangan = (a.keterangan || '').length > 140 ? a.keterangan.substring(0, 140) + '...' : (a.keterangan || '');
                        var pembangunanHTML = `
                        <article class="kartu-pembangunan">
                            ${fotoHTML}
                            <div class="isi-kartu">
                                <h3>${a.judul}</h3>
                                <p class="meta-kartu"><i class="fa fa-map-marker" aria-hidden="true"></i>${a.lokasi || 'Lokasi belum diisi'}</p>
                                <p class="meta-kartu"><i class="fa fa-calendar" aria-hidden="true"></i>Tahun anggaran ${a.tahun_anggaran || '-'}</p>
                                ${keterangan ? `<p class="meta-kartu">${keterangan}</p>` : ''}
                                <a href="${url}" class="btn btn-primary">Selengkapnya</a>
                            </div>
                        </article>`;
                        pembangunanList.append(pembangunanHTML);
                    });

                    initPagination(data);
                });
            }

            $('.pagination').on('click', '.btn-page', function() {
                var params = {};
                var page = $(this).data('page');

                params['page[number]'] = page;

                loadPembangunan(params);
            });

            loadPembangunan();
        });
    </script>
@endpush
