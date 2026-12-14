<div class="slick_slider sukasetia-slider">
    @foreach ($slider_gambar['gambar'] as $gambar)
        @php $file_gambar = $slider_gambar['lokasi'] . 'sedang_' . $gambar['gambar']; @endphp
        @if (is_file($file_gambar))
            <div class="single_iteam" @if ($slider_gambar['sumber'] != 3) onclick="location.href='{{ ci_route('artikel.' . buat_slug($gambar)) }}'" @endif>
                <img src="{{ base_url($file_gambar) }}" alt="{{ $gambar['judul'] ?? 'Sorotan Sukasetia' }}">
                @if (!empty($gambar['judul']))<div class="textgambar">{{ $gambar['judul'] }}</div>@endif
            </div>
        @endif
    @endforeach
</div>
