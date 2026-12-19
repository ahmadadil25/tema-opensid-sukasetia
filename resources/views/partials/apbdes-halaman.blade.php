@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp

{{-- APBDes & Transparansi Anggaran di beranda, di dalam bagian
     Statistik & Transparansi Desa (keputusan Ahmad 19 Des 2026:
     dikembalikan ke beranda, tidak jadi halaman artikel statis supaya
     tidak ada artikel database yang harus dibuat ulang saat promosi
     tema/hosting). Semua angka dinamis dari tabel keuangan OpenSID;
     isi anggaran/realisasi lewat menu keuangan di panel admin, blok
     ini terisi sendiri. Bila data keuangan kosong tampil keterangan
     belum tersedia, tanpa angka karangan. Nama berkas dipertahankan
     dari PR #64 agar tidak ada berkas yatim di repo. --}}
@php
    $apbTahun = null;
    $apbKelompok = [];
    try {
        $apbTahun = \App\Models\Keuangan::where(static function ($q) {
                $q->where('anggaran', '>', 0)->orWhere('realisasi', '>', 0);
            })->max('tahun');
        if ($apbTahun) {
            $namaTemplate = \App\Models\KeuanganTemplate::pluck('uraian', 'uuid')->all();
            $definisi = [
                'Pelaksanaan' => ['4' => 'Pendapatan', '5' => 'Belanja', '6' => 'Pembiayaan'],
                'Pendapatan' => ['4.1' => 'Pendapatan Asli Desa', '4.2' => 'Pendapatan Transfer', '4.3' => 'Pendapatan Lain-lain'],
                'Pembelanjaan' => [
                    '5.1' => 'Bidang Penyelenggaraan Pemerintahan Desa',
                    '5.2' => 'Bidang Pelaksanaan Pembangunan Desa',
                    '5.3' => 'Bidang Pembinaan Kemasyarakatan Desa',
                    '5.4' => 'Bidang Pemberdayaan Masyarakat Desa',
                    '5.5' => 'Bidang Penanggulangan Bencana, Darurat dan Mendesak Desa',
                ],
            ];
            $baris = \App\Models\Keuangan::where('tahun', $apbTahun)
                ->whereRaw('LENGTH(template_uuid) >= 8')->get();
            foreach ($definisi as $judulKelompok => $prefixes) {
                $items = [];
                foreach ($prefixes as $prefix => $nama) {
                    $anggaran = 0;
                    $realisasi = 0;
                    foreach ($baris as $b) {
                        $uuid = (string) $b->template_uuid;
                        if (str_starts_with($uuid, $prefix . '.') || $uuid === $prefix) {
                            // Pembiayaan dihitung neto: penerimaan dikurangi pengeluaran.
                            $tanda = ((string) $prefix === '6' && str_starts_with($uuid, '6.2.')) ? -1 : 1;
                            $anggaran += $tanda * (float) $b->anggaran;
                            $realisasi += $tanda * (float) $b->realisasi;
                        }
                    }
                    if ($anggaran > 0 || $realisasi > 0) {
                        $items[] = [
                            'nama' => $namaTemplate[$prefix] ?? $nama,
                            'anggaran' => $anggaran,
                            'realisasi' => $realisasi,
                            'persen' => $anggaran > 0 ? round($realisasi / $anggaran * 100, 2) : 0,
                        ];
                    }
                }
                if ($items) {
                    $apbKelompok[$judulKelompok] = $items;
                }
            }
        }
    } catch (\Throwable $e) {
        $apbTahun = null;
        $apbKelompok = [];
    }
    $fmtRupiah = static fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
@endphp

<div class="apbdes-beranda{{ $apbTahun && $apbKelompok ? ' kartu-sudah-tersedia' : ' kartu-belum-tersedia' }}" id="apbdes-desa">
    <h3><i class="fa fa-money" aria-hidden="true"></i> APBDes &amp; Transparansi Anggaran{{ $apbTahun && $apbKelompok ? ' ' . $apbTahun : '' }}</h3>
    @if ($apbTahun && $apbKelompok)
        <p class="apbdes-sub teks-berjalan" tabindex="0"><span class="teks-berjalan-rel"><span class="teks-berjalan-isi">Anggaran dan realisasi APBDes tahun {{ $apbTahun }} <strong>sudah tersedia</strong> berdasarkan data keuangan yang masuk ke sistem Pemerintah Desa.</span><span class="teks-berjalan-isi" aria-hidden="true">Anggaran dan realisasi APBDes tahun {{ $apbTahun }} <strong>sudah tersedia</strong> berdasarkan data keuangan yang masuk ke sistem Pemerintah Desa.</span></span></p>
        <div class="grid-apbdes-kelompok">
        @foreach ($apbKelompok as $judulKelompok => $items)
            <section class="apbdes-kelompok">
                <h4>{{ $judulKelompok }}</h4>
                <p class="apbdes-realisasi-anggaran">Realisasi | Anggaran</p>
                @foreach ($items as $item)
                    <div class="progress-group">
                        <span class="apbdes-nama">{{ $item['nama'] }}</span><br>
                        <b>{{ $fmtRupiah($item['realisasi']) }} | {{ $fmtRupiah($item['anggaran']) }}</b>
                        <div class="progress" role="progressbar" aria-valuenow="{{ min($item['persen'], 100) }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ $item['nama'] }} {{ $item['persen'] }} persen">
                            <div class="progress-bar" style="width: {{ min($item['persen'], 100) }}%"><span>{{ rtrim(rtrim(number_format($item['persen'], 2, ',', '.'), '0'), ',') }}%</span></div>
                        </div>
                    </div>
                @endforeach
            </section>
        @endforeach
        </div>
        <p class="apbdes-catatan teks-berjalan" tabindex="0"><span class="teks-berjalan-rel"><span class="teks-berjalan-isi">Persentase adalah realisasi dibandingkan anggaran. Rincian per kegiatan dapat ditanyakan ke Pemerintah Desa.</span><span class="teks-berjalan-isi" aria-hidden="true">Persentase adalah realisasi dibandingkan anggaran. Rincian per kegiatan dapat ditanyakan ke Pemerintah Desa.</span></span></p>
    @else
        <div class="apbdes-kosong">
            <p class="teks-berjalan" tabindex="0"><span class="teks-berjalan-rel"><span class="teks-berjalan-isi">Anggaran dan realisasi APBDes <strong>belum tersedia</strong> di website ini. Dokumen anggarannya belum dimasukkan, jadi belum ada angka yang bisa ditampilkan. Bagian ini akan terisi sendiri begitu Pemerintah Desa memasukkan data keuangan ke sistem.</span><span class="teks-berjalan-isi" aria-hidden="true">Anggaran dan realisasi APBDes <strong>belum tersedia</strong> di website ini. Dokumen anggarannya belum dimasukkan, jadi belum ada angka yang bisa ditampilkan. Bagian ini akan terisi sendiri begitu Pemerintah Desa memasukkan data keuangan ke sistem.</span></span></p>
        </div>
    @endif
</div>
