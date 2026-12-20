@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp

<script defer src="{{ theme_asset('js/wow.min.js') }}"></script>
<script defer src="{{ theme_asset('js/slick.min.js') }}"></script>
<script defer src="{{ theme_asset('js/custom.js') }}&amp;r=20261221a"></script>
<script>
    if (window.jQuery && $.fn.dataTable) {
        $.extend($.fn.dataTable.defaults, {
            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "Semua"]
            ],
            pageLength: 10,
            language: {
                url: "{{ asset('bootstrap/js/dataTables.indonesian.lang') }}",
            }
        });
    }
</script>
@if (!setting('inspect_element'))
    <script src="{{ asset('js/disabled.min.js') }}"></script>
@endif
