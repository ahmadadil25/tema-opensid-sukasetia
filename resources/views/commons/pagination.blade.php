@push('styles')
    <style>
        .pagination {
            margin-top: 10px;
        }
    </style>
@endpush

{{-- Sembunyi sampai initPagination() membuktikan data ada dan >1 halaman --}}
<div class="pagination-container text-center" id="pagination-container" style="display: none;">
    <hr style="margin: 10px -20px">
    <p class="text-xs lg:text-sm py-3" id="pagination-info"></p>
    <ul class="pagination flex justify-center gap-2 flex-wrap" id="pagination-list">
    </ul>
</div>

@push('scripts')
    <script src="{{ theme_asset('js/pagination.js') }}&amp;r=20261216af"></script>
@endpush
