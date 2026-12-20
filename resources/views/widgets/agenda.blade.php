@push('styles')
    <style type="text/css">
        #agenda .tab-content {
            margin-top: 0px;
        }
    </style>
@endpush

@php
    $bulan_singkat = ['JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGU', 'SEP', 'OKT', 'NOV', 'DES'];
    $kelompok_agenda = [
        'hari-ini' => ['label' => 'Hari ini', 'daftar' => $hari_ini ?? []],
        'yad' => ['label' => 'Mendatang', 'daftar' => $yad ?? []],
        'lama' => ['label' => 'Lama', 'daftar' => $lama ?? []],
    ];
    // Hanya kelompok yang berisi yang tampil; yang pertama berisi jadi tab aktif.
    $kelompok_agenda = array_filter($kelompok_agenda, fn ($k) => count($k['daftar']) > 0);
    $tab_aktif = array_key_first($kelompok_agenda);
@endphp

<div class="single_bottom_rightbar">
    <h2><i class="fa fa-calendar"></i>&ensp;{{ $judul_widget }}</h2>
    <p class="subjudul-bagian">Jadwal kegiatan pemerintahan desa dan kolaborasi KKN Kelompok 46 Unsil.</p>
    <div id="agenda" class="box-body">
        @if (count($kelompok_agenda) > 0)
            <ul class="nav nav-tabs" role="tablist">
                @foreach ($kelompok_agenda as $id => $kelompok)
                    <li class="{{ $id === $tab_aktif ? 'active' : '' }}" role="presentation">
                        <a data-toggle="tab" href="#{{ $id }}" role="tab">{{ $kelompok['label'] }}</a>
                    </li>
                @endforeach
            </ul>
            <div class="tab-content">
                @foreach ($kelompok_agenda as $id => $kelompok)
                    <div id="{{ $id }}" class="tab-pane fade {{ $id === $tab_aktif ? 'in active' : '' }}" role="tabpanel">
                        <div class="agenda-list">
                            @foreach ($kelompok['daftar'] as $agenda)
                                @php $tgl = strtotime($agenda['tgl_agenda']); @endphp
                                <article class="agenda-card">
                                    <time class="date-badge" datetime="{{ date('Y-m-d', $tgl) }}">
                                        <span class="month">{{ $bulan_singkat[date('n', $tgl) - 1] }}</span>
                                        <span class="day">{{ date('j', $tgl) }}</span>
                                        <span class="year">{{ date('Y', $tgl) }}</span>
                                    </time>
                                    <div class="agenda-body">
                                        <h4><a href="{{ site_url('artikel/' . buat_slug($agenda)) }}">{{ $agenda['judul'] }}</a></h4>
                                        <div class="agenda-meta-row">
                                            @if (!empty($agenda['lokasi_kegiatan']))
                                                <span class="agenda-meta-item"><i class="fa fa-map-marker" aria-hidden="true"></i> {{ $agenda['lokasi_kegiatan'] }}</span>
                                            @endif
                                            @if (!empty($agenda['koordinator_kegiatan']))
                                                <span class="agenda-meta-item"><i class="fa fa-users" aria-hidden="true"></i> {{ $agenda['koordinator_kegiatan'] }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="agenda-kosong">Belum ada agenda. Kegiatan desa yang dijadwalkan akan muncul di sini.</p>
        @endif
    </div>
</div>
