@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp

<style type="text/css">
    button.btn {
        margin-left: 0px;
    }

    #collapse2 {
        margin-top: 5px;
    }

    button[aria-expanded=true] .fa-chevron-down {
        display: none;
    }

    button[aria-expanded=false] .fa-chevron-up {
        display: none;
    }

    .tabel-info {
        width: 100%;
    }

    .tabel-info,
    tr {
        border-bottom: 1px;
        border: 0px solid;
    }

    .tabel-info,
    td {
        border: 0px solid;
        height: 30px;
        padding: 5px;
    }
</style>

<!-- widget Peta Lokasi Kantor Desa -->
<div class="single_bottom_rightbar">
    <h2><i class="fa fa-map-marker"></i>&ensp;{{ $judul_widget }}</h2>
    <div class="box-body">
        <div id="map_canvas" style="height:200px;"></div>
        <a class="btn btn-aksen btn-block tautan-peta" href="https://www.google.com/maps/dir/?api=1&destination={{ $desa['lat'] }},{{ $desa['lng'] }}" rel="noopener noreferrer" target="_blank"><i class="fa fa-location-arrow"></i> Penunjuk Arah</a>
        <button class="btn btn-success btn-block" data-toggle="collapse" data-target="#collapse2" aria-expanded="false">
            Detail
            <i class="fa fa-chevron-up pull-right"></i>
            <i class="fa fa-chevron-down pull-right"></i>
        </button>
        <div id="collapse2" class="panel-collapse collapse">
            <br>
            @if (is_file(FCPATH . LOKASI_LOGO_DESA . $desa['kantor_desa']))
                <img class="img-responsive" src="{{ gambar_desa($desa['kantor_desa'], true) }}" alt="Kantor Desa">
                <hr>
            @endif
            <div class="info-desa">
                <table class="table-info">
                    <tr>
                        <td width="25%">Alamat</td>
                        <td>:</td>
                        <td width="70%">{{ $desa['alamat_kantor'] }}</td>
                    </tr>
                    <tr>
                        <td width="25%">{{ ucwords(setting('sebutan_desa')) . ' ' }}</td>
                        <td>:</td>
                        <td width="70%">{{ $desa['nama_desa'] }}</td>
                    </tr>
                    <tr>
                        <td width="25%">{{ ucwords(setting('sebutan_kecamatan')) }}</td>
                        <td>:</td>
                        <td width="70%">{{ $desa['nama_kecamatan'] }}</td>
                    </tr>
                    <tr>
                        <td width="25%">{{ ucwords(setting('sebutan_kabupaten')) }}</td>
                        <td>:</td>
                        <td width="70%">{{ $desa['nama_kabupaten'] }}</td>
                    </tr>
                    <tr>
                        <td width="25%">Kodepos</td>
                        <td>:</td>
                        <td width="70%">{{ $desa['kode_pos'] }}</td>
                    </tr>
                    <tr>
                        <td width="25%">Telepon</td>
                        <td>:</td>
                        <td width="70%">{{ $desa['telepon'] }}</td>
                    </tr>
                    <tr>
                        <td width="25%">Email</td>
                        <td>:</td>
                        <td width="70%">{{ $desa['email_desa'] }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    //Jika posisi kantor desa belum ada, maka posisi peta akan menampilkan seluruh Indonesia
    @if (!empty($desa['lat']) && !empty($desa['lng']))
        var posisi = [{{ $desa['lat'] }}, {{ $desa['lng'] }}];
        // Zoom tersimpan bisa terlalu jauh (tampil se-Indonesia); kunci ke skala desa.
        var zoom = Math.min(Math.max({{ $desa['zoom'] ?: 14 }}, 14), 16);
    @else
        var posisi = [-1.0546279422758742, 116.71875000000001];
        var zoom = 10;
    @endif

    var options = {
        maxZoom: {{ setting('max_zoom_peta') }},
        minZoom: {{ setting('min_zoom_peta') }},
    };

    var lokasi_kantor = L.map('map_canvas', options).setView(posisi, zoom);

    // Di layar sentuh, geser jari di atas peta harus menggulir halaman,
    // bukan menggeser peta. Pin dan tombol zoom tetap terlihat; peta
    // penuh dibuka lewat tombol "Buka Peta".
    if (window.matchMedia && window.matchMedia('(pointer: coarse)').matches) {
        lokasi_kantor.dragging.disable();
        if (lokasi_kantor.scrollWheelZoom) {
            lokasi_kantor.scrollWheelZoom.disable();
        }
        if (lokasi_kantor.tap) {
            lokasi_kantor.tap.disable();
        }
    }

    //Menampilkan BaseLayers Peta
    // Tanpa token Mapbox, getBaseLayers() inti memvalidasi token kosong
    // lewat AJAX sinkron ke api.mapbox.com sebelum tile dimuat; di jaringan
    // yang memblokir/melambatkan API itu peta desktop bisa kosong lama dan
    // muncul toast "Token Mapbox Tidak Valid" tiap halaman dibuka. Bila
    // token kosong langsung pakai OpenStreetMap, hasil akhirnya sama.
    @if (trim((string) setting('mapbox_key')) !== '')
        var baseLayers = getBaseLayers(lokasi_kantor, "{{ setting('mapbox_key') }}", "{{ setting('jenis_peta') }}");
    @else
        var atribusiOsm = '<a href="https://openstreetmap.org/copyright">© OpenStreetMap</a> | <a href="https://github.com/OpenSID/OpenSID">OpenSID</a>';
        var lapisanOsm = L.tileLayer.provider('OpenStreetMap.Mapnik', { attribution: atribusiOsm });
        var lapisanHot = L.tileLayer.provider('OpenStreetMap.HOT', { attribution: atribusiOsm });
        lapisanOsm.addTo(lokasi_kantor);
        var baseLayers = {
            'OpenStreetMap': lapisanOsm,
            'OpenStreetMap H.O.T.': lapisanHot
        };
        // Bila tile terhalang jaringan/pemblokir, jangan biarkan kotak abu-abu
        // kosong tanpa penjelasan; tombol Penunjuk Arah tetap jalan.
        var tileGagal = 0;
        lapisanOsm.on('tileerror', function() {
            tileGagal++;
            if (tileGagal >= 4 && !document.getElementById('peta-cadangan')) {
                var catatan = document.createElement('div');
                catatan.id = 'peta-cadangan';
                catatan.setAttribute('role', 'status');
                catatan.style.cssText = 'position:absolute;inset:auto 12px 12px 12px;z-index:1000;background:rgba(255,255,255,.94);color:#243b32;border-radius:10px;padding:10px 12px;font-size:13px;line-height:1.5;box-shadow:0 4px 18px rgba(0,0,0,.18)';
                catatan.innerHTML = 'Peta belum dapat dimuat dari jaringan Anda. Gunakan tombol <strong>Penunjuk Arah</strong> untuk membuka lokasi kantor desa.';
                document.getElementById('map_canvas').appendChild(catatan);
            }
        });
        lapisanOsm.on('tileload', function() {
            var catatan = document.getElementById('peta-cadangan');
            if (catatan) catatan.remove();
        });
    @endif

    L.control.layers(baseLayers, null, {
        position: 'topright',
        collapsed: true
    }).addTo(lokasi_kantor);

    //Jika posisi kantor desa belum ada, maka posisi peta akan menampilkan seluruh Indonesia
    @if (!empty($desa['lat']) && !empty($desa['lng']))
        var kantor_desa = L.marker(posisi).addTo(lokasi_kantor);
    @endif

    // Peta di sidebar lengket bisa terinisialisasi sebelum ukurannya final,
    // membuat pin terpotong di tepi; hitung ulang setelah halaman tampil.
    setTimeout(function() {
        lokasi_kantor.invalidateSize();
        lokasi_kantor.setView(posisi, zoom);
    }, 300);

    // Peta berada jauh di bawah beranda; saat pertama terlihat dan saat
    // jendela diubah ukurannya, hitung ulang agar tile mengisi kotak penuh.
    if ('IntersectionObserver' in window) {
        var pengamatPeta = new IntersectionObserver(function(entri) {
            if (entri[0].isIntersecting) {
                lokasi_kantor.invalidateSize();
                pengamatPeta.disconnect();
            }
        }, { rootMargin: '200px' });
        pengamatPeta.observe(document.getElementById('map_canvas'));
    }
    window.addEventListener('resize', function() {
        lokasi_kantor.invalidateSize();
    });
</script>
