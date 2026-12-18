@push('styles')
    <style type="text/css">
        #agenda .tab-content {
            margin-top: 0px;
        }
    </style>
@endpush

<div class="single_bottom_rightbar">
    <h2><i class="fa fa-calendar"></i>&ensp;{{ $judul_widget }}</h2>
    <p class="subjudul-bagian">Jadwal kegiatan pemerintahan desa dan kolaborasi KKN Kelompok 46 Unsil.</p>
    <div id="agenda" class="box-body">
        <ul class="nav nav-tabs">
            @if (count($hari_ini ?? []) > 0)
                <li class="active"><a data-toggle="tab" href="#hari-ini">Hari ini</a></li>
            @endif
            @if (count($yad ?? []) > 0)
                <li class="@if (count($hari_ini ?? []) == 0) active @endif"><a data-toggle="tab" href="#yad">Mendatang</a></li>
            @endif
            @if (count($lama ?? []) > 0)
                <li class="@if (count(array_merge($hari_ini, $yad) ?? []) == 0) active @endif"><a data-toggle="tab" href="#lama">Lama</a></li>
            @endif
        </ul>
        <div class="tab-content">
            @php $merge = array_merge($hari_ini, $yad, $lama); @endphp
            @if (count($merge ?? []) > 0)
                <div id="hari-ini" class="tab-pane fade in active">
                    <div class="agenda-list">
                        @foreach ($hari_ini as $agenda)
                            @php
                                $tgl = strtotime($agenda['tgl_agenda']);
                                $bulan = ['JAN','FEB','MAR','APR','MEI','JUN','JUL','AGU','SEP','OKT','NOV','DES'][date('n', $tgl) - 1];
                            @endphp
                            <article class="agenda-card">
                                <div class="date-badge">
                                    <div class="month">{{ $bulan }}</div>
                                    <div class="day">{{ date('j', $tgl) }}</div>
                                    <div class="year">{{ date('Y', $tgl) }}</div>
                                </div>
                                <div class="agenda-body">
                                    <h4><a href="{{ site_url('artikel/' . buat_slug($agenda)) }}">{{ $agenda['judul'] }}</a></h4>
                                    <div class="agenda-meta-row">
                                        @if (!empty($agenda['lokasi_kegiatan']))
                                            <span class="agenda-meta-item"><i class="fa fa-map-marker"></i> {{ $agenda['lokasi_kegiatan'] }}</span>
                                        @endif
                                        @if (!empty($agenda['koordinator_kegiatan']))
                                            <span class="agenda-meta-item"><i class="fa fa-users"></i> {{ $agenda['koordinator_kegiatan'] }}</span>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

                <div id="yad" class="tab-pane fade @if (count($hari_ini ?? []) == 0) in active @endif">
                    <div class="agenda-list">
                        @if (count($yad ?? []) > 0)
                            @foreach ($yad as $agenda)
                                @php
                                $tgl = strtotime($agenda['tgl_agenda']);
                                $bulan = ['JAN','FEB','MAR','APR','MEI','JUN','JUL','AGU','SEP','OKT','NOV','DES'][date('n', $tgl) - 1];
                            @endphp
                            <article class="agenda-card">
                                <div class="date-badge">
                                    <div class="month">{{ $bulan }}</div>
                                    <div class="day">{{ date('j', $tgl) }}</div>
                                    <div class="year">{{ date('Y', $tgl) }}</div>
                                </div>
                                <div class="agenda-body">
                                    <h4><a href="{{ site_url('artikel/' . buat_slug($agenda)) }}">{{ $agenda['judul'] }}</a></h4>
                                    <div class="agenda-meta-row">
                                        @if (!empty($agenda['lokasi_kegiatan']))
                                            <span class="agenda-meta-item"><i class="fa fa-map-marker"></i> {{ $agenda['lokasi_kegiatan'] }}</span>
                                        @endif
                                        @if (!empty($agenda['koordinator_kegiatan']))
                                            <span class="agenda-meta-item"><i class="fa fa-users"></i> {{ $agenda['koordinator_kegiatan'] }}</span>
                                        @endif
                                    </div>
                                </div>
                            </article>
                            @endforeach
                        @endif
                    </div>
                </div>

                <div id="lama" class="tab-pane fade @if (count($merge ?? []) == 0) in active @endif">
                    
                        <div class="agenda-list">
                            @foreach ($lama as $agenda)
                                @php
                                $tgl = strtotime($agenda['tgl_agenda']);
                                $bulan = ['JAN','FEB','MAR','APR','MEI','JUN','JUL','AGU','SEP','OKT','NOV','DES'][date('n', $tgl) - 1];
                            @endphp
                            <article class="agenda-card">
                                <div class="date-badge">
                                    <div class="month">{{ $bulan }}</div>
                                    <div class="day">{{ date('j', $tgl) }}</div>
                                    <div class="year">{{ date('Y', $tgl) }}</div>
                                </div>
                                <div class="agenda-body">
                                    <h4><a href="{{ site_url('artikel/' . buat_slug($agenda)) }}">{{ $agenda['judul'] }}</a></h4>
                                    <div class="agenda-meta-row">
                                        @if (!empty($agenda['lokasi_kegiatan']))
                                            <span class="agenda-meta-item"><i class="fa fa-map-marker"></i> {{ $agenda['lokasi_kegiatan'] }}</span>
                                        @endif
                                        @if (!empty($agenda['koordinator_kegiatan']))
                                            <span class="agenda-meta-item"><i class="fa fa-users"></i> {{ $agenda['koordinator_kegiatan'] }}</span>
                                        @endif
                                    </div>
                                </div>
                            </article>
                            @endforeach
                        </ul>
                    
                </div>
            @else
                <p>Belum ada agenda</p>
            @endif
        </div>
    </div>
</div>
