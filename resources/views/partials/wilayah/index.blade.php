@extends('theme::layouts.right-sidebar')

@push('styles')
    <style>
        .wil-ringkas { display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 12px; margin: 0 0 22px; }
        .wil-kartu { background: var(--aksen-latar); border: 1px solid var(--garis-kuat); border-radius: 16px; padding: 16px 12px; text-align: center; }
        .wil-kartu b { display: block; font-size: 26px; line-height: 1.2; color: var(--aksen); font-family: var(--font-judul); }
        .wil-kartu span { font-size: 13px; color: var(--redup); }
        .wil-profil { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-bottom: 26px; }
        .wil-profil h3 { font-size: 17px; margin: 0 0 10px; color: var(--judul); }
        .wil-profil table { width: 100%; font-size: 14.5px; }
        .wil-profil td { padding: 7px 4px; border-bottom: 1px solid var(--garis); color: var(--teks); vertical-align: top; }
        .wil-profil td:first-child { width: 42%; color: var(--redup); }
        .wil-sub { font-size: 18px; margin: 6px 0 12px; color: var(--judul); }
    </style>
@endpush

@section('content')
    @php
        $nilai = fn ($kunci) => theme_config($kunci) ?: '-';
    @endphp
    <div class="single_page_area">
        <h2 class="post_titile">{{ $heading }}</h2>
        <div class="box-body">
            <p>
                {{ ucwords(setting('sebutan_desa')) }} {{ $desa['nama_desa'] ?? 'Sukasetia' }} berada di
                Kecamatan Cisayong, Kabupaten Tasikmalaya, Provinsi Jawa Barat.
            </p>

            <div class="wil-ringkas" id="wilRingkas">
                <div class="wil-kartu"><b>{{ $nilai('luas_wilayah') }}</b><span>Luas Wilayah</span></div>
                <div class="wil-kartu"><b id="sumDusun">-</b><span>Dusun</span></div>
                <div class="wil-kartu"><b id="sumRW">-</b><span>RW</span></div>
                <div class="wil-kartu"><b id="sumRT">-</b><span>RT</span></div>
                <div class="wil-kartu"><b id="sumKK">-</b><span>Kepala Keluarga</span></div>
                <div class="wil-kartu"><b id="sumJiwa">-</b><span>Jiwa</span></div>
            </div>

            <div class="wil-profil">
                <div>
                    <h3>Batas Wilayah</h3>
                    <table>
                        <tr><td>Sebelah Utara</td><td>{{ $nilai('batas_utara') }}</td></tr>
                        <tr><td>Sebelah Timur</td><td>{{ $nilai('batas_timur') }}</td></tr>
                        <tr><td>Sebelah Selatan</td><td>{{ $nilai('batas_selatan') }}</td></tr>
                        <tr><td>Sebelah Barat</td><td>{{ $nilai('batas_barat') }}</td></tr>
                    </table>
                </div>
                <div>
                    <h3>Orbitasi</h3>
                    <table>
                        <tr><td>Ke Kantor Kecamatan</td><td>{{ $nilai('jarak_kecamatan') }}</td></tr>
                        <tr><td>Ke Ibu Kota Kabupaten</td><td>{{ $nilai('jarak_kabupaten') }}</td></tr>
                    </table>
                </div>
            </div>

            <h3 class="wil-sub">Pembagian Wilayah dan Jumlah Penduduk</h3>
            <div class="table-responsive">
                <table class="table table-striped table-bordered" id="tabelData">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th colspan="8">Wilayah / Ketua</th>
                            <th class="text-center">KK</th>
                            <th class="text-center">L+P</th>
                            <th class="text-center">L</th>
                            <th class="text-center">P</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            var tabelData = $('#tabelData');
            var wilayahHTML = '';

            function loadWilayah() {
                wilayahHTML = '';

                var apiWilayah = '{{ route('api.wilayah.administratif') }}';

                $.get(apiWilayah, function(response) {

                    var wilayah = response.data;

                    tabelData.find('tbody').empty();
                    tabelData.find('tfoot').empty();

                    if (!wilayah.length) {
                        tabelData.find('tbody').append('<tr><td colspan="13" class="text-center">Tidak ada data wilayah yang tersedia</td></tr>');
                        return;
                    }

                    loadDusun(wilayah);
                });
            }

            // Tingkat 1 : Dusun
            function loadDusun(data) {
                let no = 1;
                let totalKK = 0;
                let totalPriaWanita = 0;
                let totalPria = 0;
                let totalWanita = 0;

                data.forEach(function(item, index) {
                    var row = `<tr>
                    <td class="text-center">${no}</td>
                    <td colspan="8">${item.attributes.sebutan_dusun + ' ' + item.attributes.dusun + item.attributes.kepala_nama}</td>
                    <td class="text-right">${item.attributes.keluarga_aktif_count}</td>
                    <td class="text-right">${item.attributes.penduduk_pria_wanita_count}</td>
                    <td class="text-right">${item.attributes.penduduk_pria_count}</td>
                    <td class="text-right">${item.attributes.penduduk_wanita_count}</td>
                </tr>`;

                    wilayahHTML += row;
                    totalKK += item.attributes.keluarga_aktif_count;
                    totalPriaWanita += item.attributes.penduduk_pria_wanita_count;
                    totalPria += item.attributes.penduduk_pria_count;
                    totalWanita += item.attributes.penduduk_wanita_count;
                    no++;

                    loadRW(item.attributes.rws);
                });

                tabelData.find('tbody').append(wilayahHTML);

                var jumlahRW = 0, jumlahRT = 0;
                data.forEach(function(d) {
                    (d.attributes.rws || []).forEach(function(r) {
                        if (r.rw !== '-') jumlahRW++;
                        (r.rts || []).forEach(function(t) { if (t.rt !== '-') jumlahRT++; });
                    });
                });
                var fmt = function(n) { return Number(n).toLocaleString('id-ID'); };
                $('#sumDusun').text(fmt(data.length));
                $('#sumRW').text(fmt(jumlahRW));
                $('#sumRT').text(fmt(jumlahRT));
                $('#sumKK').text(fmt(totalKK));
                $('#sumJiwa').text(fmt(totalPria + totalWanita));

                let totalPW = totalPria + totalWanita;
                var tfoot = `<tr style="font-weight:bold;">
                <td class="text-center" colspan="9">TOTAL</td>
                <td class="text-right">${totalKK}</td>
                <td class="text-right">${totalPW}</td>
                <td class="text-right">${totalPria}</td>
                <td class="text-right">${totalWanita}</td>
            </tr>`;

                tabelData.find('tbody').after(tfoot);
            }

            // Tingkat 2 : RW
            function loadRW(data) {
                let no = 1;

                data.forEach(function(item) {
                    if (item.rw !== '-') {
                        let row = `
                        <tr>
                            <td></td>
                            <td class="text-center">${no}</td>
                            <td colspan="7">${item.sebutan_rw + ' ' + item.rw + item.kepala_nama}</td>
                            <td class="text-right">${item.keluarga_aktif_count}</td>
                            <td class="text-right">${item.penduduk_pria_wanita_count}</td>
                            <td class="text-right">${item.penduduk_pria_count}</td>
                            <td class="text-right">${item.penduduk_wanita_count}</td>
                        </tr>`;

                        wilayahHTML += row;
                        no++;
                    }

                    loadRT(item.rw, item.rts);
                });
            }

            // Tingkat 3 : RT
            function loadRT(rw, data) {
                let no = 1;

                data.forEach(function(item) {
                    if (rw == item.rw && item.rt !== '-') {
                        let row = `
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="text-center">${no}</td>
                            <td colspan="6">${item.sebutan_rt + ' ' + item.rt + item.kepala_nama}</td>
                            <td class="text-right">${item.keluarga_aktif_count}</td>
                            <td class="text-right">${item.penduduk_pria_wanita_count}</td>
                            <td class="text-right">${item.penduduk_pria_count}</td>
                            <td class="text-right">${item.penduduk_wanita_count}</td>
                        </tr>`;

                        wilayahHTML += row;
                        no++;
                    }
                });
            }

            loadWilayah();
        });
    </script>
@endpush
