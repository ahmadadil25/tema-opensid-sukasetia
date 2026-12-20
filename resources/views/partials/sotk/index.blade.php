@extends('theme::layouts.full-content')

@section('content')
    <div class="single_page_area sotk-halaman">
        <p class="sotk-eyebrow">Pemerintah {{ ucwords(setting('sebutan_desa')) }} <span>/</span> Bagan Organisasi</p>
        <h2 class="post_titile sotk-judul">Struktur Organisasi Pemerintah {{ ucwords(setting('sebutan_desa')) }}</h2>
        <p class="sotk-subjudul">Pimpinan {{ setting('sebutan_desa') }}, sekretariat, pelaksana teknis, dan kepala wilayah.</p>
        <div id="sotk-bagan" class="sotk-bagan"><p class="text-center">Memuat...</p></div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            function esc(teks) {
                return String(teks == null ? '' : teks)
                    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
            }

            function foto(item, kelas) {
                var f = item.attributes.foto;
                return f
                    ? '<img class="' + kelas + '" src="' + esc(f) + '" alt="Foto ' + esc(item.attributes.nama) + '" loading="lazy">'
                    : '<span class="' + kelas + ' sotk-ikon"><i class="fa fa-user"></i></span>';
            }

            function kartu(item, ekstra) {
                return '<div class="sotk-kartu ' + (ekstra || '') + '">' + foto(item, 'sotk-foto') +
                    '<span class="sotk-teks"><small>' + esc(item.attributes.nama_jabatan) + '</small>' +
                    '<b>' + esc(item.attributes.nama) + '</b></span></div>';
            }

            function bangun(pemerintah) {
                var kades = null;
                var kolom = [
                    { no: '01', judul: 'Sekretariat ' + setting.sebutan_desa.replace(/^./, function(c) { return c.toUpperCase(); }), sub: 'Administrasi, keuangan, dan perencanaan', cocok: /sekretaris|\bkaur\b|staf|staff/i, isi: [] },
                    { no: '02', judul: 'Pelaksana Teknis', sub: 'Pemerintahan, pelayanan, dan kesejahteraan', cocok: /\bkasi\b/i, isi: [] },
                    { no: '03', judul: 'Pelaksana Kewilayahan', sub: 'Kepala wilayah', cocok: /kepala (wilayah|dusun)|kadus/i, isi: [], dua: true },
                    { no: '04', judul: 'Lainnya', sub: '', cocok: /./, isi: [] }
                ];

                pemerintah.forEach(function(item) {
                    var j = item.attributes.nama_jabatan || '';
                    if (!kades && /^kepala (desa|kelurahan)|^kuwu|^lurah/i.test(j)) { kades = item; return; }
                    for (var i = 0; i < kolom.length; i++) {
                        if (kolom[i].cocok.test(j)) { kolom[i].isi.push(item); break; }
                    }
                });

                kolom[2].sub = 'Kepala wilayah di ' + kolom[2].isi.length + ' wilayah';

                var html = '';
                if (kades) {
                    html += '<div class="sotk-puncak"><div class="sotk-kades">' + foto(kades, 'sotk-foto-besar') +
                        '<span class="sotk-label">' + esc(kades.attributes.nama_jabatan) + '</span>' +
                        '<b>' + esc(kades.attributes.nama) + '</b></div></div>';
                }

                html += '<div class="sotk-kolom-grid">';
                kolom.forEach(function(k) {
                    if (!k.isi.length) return;
                    html += '<section class="sotk-kolom' + (k.dua ? ' sotk-kolom-lebar' : '') + '">' +
                        '<header><h3><span class="sotk-no">' + k.no + '</span>' + esc(k.judul) + '</h3>' +
                        (k.sub ? '<p>' + esc(k.sub) + '</p>' : '') + '</header><div class="sotk-isi' + (k.dua ? ' sotk-dua' : '') + '">';

                    // Staf ditaruh menjorok tepat di bawah atasannya.
                    var staf = k.isi.filter(function(x) { return /staf|staff/i.test(x.attributes.nama_jabatan || ''); });
                    var utama = k.isi.filter(function(x) { return staf.indexOf(x) === -1; });
                    var terpakai = [];
                    utama.forEach(function(x, idx) {
                        html += kartu(x, idx === 0 && !k.dua && /sekretaris/i.test(x.attributes.nama_jabatan) ? 'sotk-utama' : '');
                        staf.forEach(function(s) {
                            if (String(s.attributes.atasan) === String(x.id)) {
                                html += kartu(s, 'sotk-anak');
                                terpakai.push(s);
                            }
                        });
                    });
                    staf.forEach(function(s) { if (terpakai.indexOf(s) === -1) html += kartu(s); });

                    html += '</div></section>';
                });
                html += '</div>';
                $('#sotk-bagan').html(html);
            }

            $.get('{{ route('api.pemerintah') }}', function(response) {
                var pemerintah = response.data;
                if (!pemerintah.length) {
                    $('#sotk-bagan').html('<p class="py-2 text-center">Tidak ada SOTK yang tersedia</p>');
                    return;
                }
                bangun(pemerintah);
            });
        });
    </script>
@endpush
