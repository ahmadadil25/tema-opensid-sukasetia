@extends('theme::layouts.right-sidebar')

@section('content')
    <div class="single_page_area halaman-statistik halaman-wilayah">
        <h2 class="post_titile">{{ $heading }}</h2>
        <div class="box-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered" id="tabelData">
                    <colgroup><col class="kol-no"><col><col class="kol-angka"><col class="kol-angka"><col class="kol-angka"><col class="kol-angka"><col class="kol-angka"></colgroup>
                    <thead>
                        <tr>
                            <th class="kol-no">No</th>
                            <th>Wilayah / Ketua</th>
                            <th class="angka">KK</th>
                            <th class="angka">L+P</th>
                            <th class="angka">L</th>
                            <th class="angka">P</th>
                            <th class="angka">%</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                    <tfoot></tfoot>
                </table>
            </div>
            <p class="wilayah-petunjuk">Kolom % adalah persentase penduduk wilayah terhadap total penduduk desa.</p>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            var tabelData = $('#tabelData');
            var wilayahHTML = '';

            function loadWilayah() {

                var apiWilayah = '{{ route('api.wilayah.administratif') }}';

                $.get(apiWilayah, function(response) {

                    var wilayah = response.data;

                    tabelData.find('tbody').empty();
                    tabelData.find('tfoot').empty();

                    if (!wilayah.length) {
                        tabelData.find('tbody').append('<tr><td colspan="7" class="text-center">Tidak ada data wilayah yang tersedia</td></tr>');
                        return;
                    }

                    loadDusun(wilayah);
                });
            }

            function persen(jumlah, total) {
                if (total <= 0) return '0%'; var nilai = jumlah / total * 100; return (Number.isInteger(nilai) ? nilai : nilai.toFixed(1).replace('.', ',')) + '%';
            }

            function barisWilayah(no, nama, a, tingkat, totalJiwa) {
                return `<tr class="tingkat-${tingkat}">
                    <td class="kol-no">${no}</td>
                    <td class="nama-wilayah">${nama}</td>
                    <td class="angka">${a.keluarga_aktif_count}</td>
                    <td class="angka">${a.penduduk_pria_wanita_count}</td>
                    <td class="angka">${a.penduduk_pria_count}</td>
                    <td class="angka">${a.penduduk_wanita_count}</td>
                    <td class="angka">${persen(a.penduduk_pria_wanita_count, totalJiwa)}</td>
                </tr>`;
            }

            function loadDusun(data) {
                let totalKK = 0, totalJiwa = 0, totalPria = 0, totalWanita = 0;
                data.forEach(function(item) {
                    totalKK += item.attributes.keluarga_aktif_count;
                    totalJiwa += item.attributes.penduduk_pria_wanita_count;
                    totalPria += item.attributes.penduduk_pria_count;
                    totalWanita += item.attributes.penduduk_wanita_count;
                });

                let no = 1;
                data.forEach(function(item) {
                    wilayahHTML += barisWilayah(no, item.attributes.sebutan_dusun + ' ' + item.attributes.dusun + item.attributes.kepala_nama, item.attributes, 'dusun', totalJiwa);
                    no++;
                    loadRW(item.attributes.rws, totalJiwa);
                });

                tabelData.find('tbody').append(wilayahHTML);
                tabelData.find('tfoot').html(`<tr>
                    <td class="kol-no"></td>
                    <td>TOTAL</td>
                    <td class="angka">${totalKK}</td>
                    <td class="angka">${totalJiwa}</td>
                    <td class="angka">${totalPria}</td>
                    <td class="angka">${totalWanita}</td>
                    <td class="angka">${persen(totalJiwa, totalJiwa)}</td>
                </tr>`);
            }

            function loadRW(data, totalJiwa) {
                let no = 1;
                data.forEach(function(item) {
                    if (item.rw !== '-') {
                        wilayahHTML += barisWilayah(no, item.sebutan_rw + ' ' + item.rw + item.kepala_nama, item, 'rw', totalJiwa);
                        no++;
                    }
                    loadRT(item.rw, item.rts, totalJiwa);
                });
            }

            function loadRT(rw, data, totalJiwa) {
                let no = 1;
                data.forEach(function(item) {
                    if (rw == item.rw && item.rt !== '-') {
                        wilayahHTML += barisWilayah(no, item.sebutan_rt + ' ' + item.rt + item.kepala_nama, item, 'rt', totalJiwa);
                        no++;
                    }
                });
            }

            loadWilayah();
        });
    </script>
@endpush
