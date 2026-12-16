@extends('theme::layouts.full-content')
@include('theme::commons.asset_highcharts')

@section('content')
    <div class="single_page_area">
        <h2 class="post_titile">Struktur Organisasi dan Tata Kerja {{ setting('sebutan_pemerintah_desa') }}
        </h2>
        <div class="box-body">
            <div id="sotk-mobile"><p class="text-center">Memuat...</p></div>
            <center class="sotk-desktop">
                <figure class="highcharts-figure" style="max-width: 100%;">
                    <div id="container-sotk"></div>
                </figure>
            </center>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            function loadHighcharts(strukturPemerintah, strukturSotk) {
                Highcharts.chart('container-sotk', {
                    chart: {
                        height: 920,
                        inverted: true
                    },

                    // Judul sudah ada sebagai h2 halaman; jangan dobel di bagan.
                    title: {
                        text: ''
                    },

                    accessibility: {
                        point: {
                            descriptionFormatter: function(point) {
                                var nodeName = point.toNode.name,
                                    nodeId = point.toNode.id,
                                    nodeDesc = nodeName === nodeId ? nodeName : nodeName + ', ' + nodeId,
                                    parentDesc = point.fromNode.id;
                                return point.index + '. ' + nodeDesc + ', reports to ' + parentDesc + '.';
                            }
                        }
                    },

                    series: [{
                        type: 'organization',
                        name: setting.sebutan_desa + ' ' + config.nama_desa,
                        keys: ['from', 'to'],
                        data: strukturSotk,
                        levels: [{
                            level: 0,
                            color: 'gold',
                            dataLabels: {
                                color: 'black'
                            },
                            height: 25
                        }, {
                            level: 1,
                            color: 'MediumTurquoise',
                            dataLabels: {
                                color: 'white'
                            },
                            height: 25
                        }, {
                            level: 2,
                            color: '#980104',
                            dataLabels: {
                                color: 'white'
                            },
                            height: 25
                        }, {
                            level: 4,
                            color: '#359154',
                            dataLabels: {
                                color: 'white'
                            },
                            height: 25
                        }],

                        linkColor: "#ccc",
                        linkLineWidth: 2,
                        linkRadius: 0,
                        nodes: strukturPemerintah,
                        colorByPoint: false,
                        color: '#007ad0',
                        dataLabels: {
                            color: 'white'
                        },
                        shadow: {
                            color: '#ccc',
                            width: 10,
                            offsetX: 0,
                            offsetY: 0
                        },
                        borderColor: 'white',
                        nodeWidth: 90
                    }],
                    tooltip: {
                        outside: true
                    },
                    exporting: {
                        allowHTML: true,
                        sourceWidth: 800,
                        sourceHeight: 600
                    }

                });
            }

            var strukturPemerintah = [];
            var strukturSotk = [];
            var baganSudahDibuat = false;

            function escapeHtml(teks) {
                return String(teks == null ? '' : teks)
                    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
            }

            // Di HP bagan Highcharts jadi bilah tipis tak terbaca; tampilkan
            // daftar vertikal berkelompok dari data API yang sama.
            function tampilkanDaftarMobile(pemerintah) {
                var grup = [
                    { judul: 'Kepala ' + setting.sebutan_desa, cocok: function(j) { return /^kepala desa/i.test(j); }, isi: [] },
                    { judul: 'Sekretaris', cocok: function(j) { return /sekretaris/i.test(j); }, isi: [] },
                    { judul: 'Kasi & Kaur', cocok: function(j) { return /\bkasi\b|\bkaur\b/i.test(j); }, isi: [] },
                    { judul: 'Staf', cocok: function(j) { return /staf|staff/i.test(j); }, isi: [] },
                    { judul: 'Kepala Wilayah', cocok: function(j) { return /kepala (wilayah|dusun)/i.test(j); }, isi: [] },
                    { judul: 'Lainnya', cocok: function() { return true; }, isi: [] }
                ];
                pemerintah.forEach(function(item) {
                    var jabatan = item.attributes.nama_jabatan || '';
                    for (var i = 0; i < grup.length; i++) {
                        if (grup[i].cocok(jabatan)) { grup[i].isi.push(item); break; }
                    }
                });
                var html = '';
                grup.forEach(function(g) {
                    if (!g.isi.length) return;
                    html += '<div class="sotk-grup"><h3>' + escapeHtml(g.judul) + '</h3>';
                    g.isi.forEach(function(item) {
                        var foto = item.attributes.foto
                            ? '<img src="' + escapeHtml(item.attributes.foto) + '" alt="Foto ' + escapeHtml(item.attributes.nama) + '" loading="lazy">'
                            : '<span class="sotk-ikon"><i class="fa fa-user"></i></span>';
                        html += '<div class="sotk-kartu">' + foto +
                            '<span><b>' + escapeHtml(item.attributes.nama) + '</b>' +
                            '<small>' + escapeHtml(item.attributes.nama_jabatan) + '</small></span></div>';
                    });
                    html += '</div>';
                });
                // Lembaga tanpa nama orang: datanya memang belum ada, jangan dikarang.
                html += '<div class="sotk-grup"><h3>Lembaga</h3>' +
                    '<div class="sotk-kartu"><span class="sotk-ikon"><i class="fa fa-university"></i></span><span><b>BPD</b></span></div>' +
                    '<div class="sotk-kartu"><span class="sotk-ikon"><i class="fa fa-users"></i></span><span><b>LPM</b></span></div></div>';
                $('#sotk-mobile').html(html);
            }

            function loadSotk() {
                const apiPemerintah = '{{ route('api.pemerintah') }}';

                $.get(apiPemerintah, function(response) {
                    const pemerintah = response.data;

                    if (!pemerintah.length) {
                        $('#sotk-mobile').html('<p class="py-2 text-center">Tidak ada SOTK yang tersedia</p>');
                        return;
                    }

                    tampilkanDaftarMobile(pemerintah);

                    const initialStructure = [{
                            id: 'BPD',
                            color: 'gold',
                            column: 0,
                            offset: '-150'
                        },
                        {
                            id: 'LPM',
                            color: 'gold',
                            column: 0,
                            dataLabels: {
                                color: 'black'
                            },
                            offset: '150'
                        }
                    ];

                    strukturPemerintah.push(...initialStructure);
                    strukturSotk.push(['BPD', 'LPM']);

                    pemerintah.forEach(item => {
                        const data = {
                            id: parseInt(item.id),
                            title: item.attributes.nama_jabatan,
                            name: item.attributes.nama,
                            image: item.attributes.foto,
                            column: item.attributes.bagan_tingkat || undefined,
                            offset: item.attributes.bagan_offset || undefined,
                            layout: item.attributes.bagan_layout || undefined,
                            color: item.attributes.bagan_warna || undefined,
                        };

                        strukturPemerintah.push(data);

                        if (item.attributes.atasan) {
                            strukturSotk.push([parseInt(item.attributes.atasan), data.id]);
                        }
                    });

                    // Bagan hanya dibuat di desktop; di HP wadahnya disembunyikan
                    // CSS, bagan yang dibuat saat tersembunyi akan berukuran 0.
                    function buatBaganBilaDesktop() {
                        if (window.innerWidth >= 768 && !baganSudahDibuat) {
                            baganSudahDibuat = true;
                            loadHighcharts(strukturPemerintah, strukturSotk);
                        }
                    }
                    buatBaganBilaDesktop();
                    var sotkResizeTimer;
                    $(window).on('resize', function() {
                        clearTimeout(sotkResizeTimer);
                        sotkResizeTimer = setTimeout(buatBaganBilaDesktop, 250);
                    });
                });
            }

            loadSotk();
        });
    </script>
@endpush
