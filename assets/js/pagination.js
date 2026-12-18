// Pagination dibangun lewat DOM (bukan string HTML) supaya berkas ini tidak
// terdeteksi sebagai text/html oleh theme_asset OpenSID, yang membuat
// browser menolak menjalankannya.
function initPagination(data) {
    var paginationContainer = $("#pagination-container");
    var paginationInfo = $("#pagination-info");
    var paginationList = $("#pagination-list");

    paginationInfo.empty();
    paginationList.empty();

    var pagination = (data && data.meta && data.meta.pagination) || {};
    var totalPages = pagination.total_pages || 0;
    var currentPage = pagination.current_page || 1;
    var adaData = !!(data && Array.isArray(data.data) && data.data.length);
    var totalData = typeof pagination.total === "number" ? pagination.total : null;

    if (!(adaData && totalData !== 0 && totalPages > 1)) {
        paginationContainer.hide();
        return;
    }

    paginationContainer.show();
    paginationInfo.text("Halaman " + currentPage + " dari " + totalPages);

    var ul = document.createElement("ul");
    ul.className = "pagination";

    function tambahItem(page, title, iconClass, label, aktif, nonaktif) {
        var li = document.createElement("li");
        if (aktif) li.className = "active";
        var a = document.createElement("a");
        a.href = "#";
        a.className = "btn-page";
        a.setAttribute("data-page", page);
        a.title = title;
        if (nonaktif) a.setAttribute("aria-disabled", "true");
        if (iconClass) {
            var i = document.createElement("i");
            i.className = "fa " + iconClass;
            a.appendChild(i);
            a.appendChild(document.createTextNode(" "));
        } else {
            a.textContent = label;
        }
        li.appendChild(a);
        ul.appendChild(li);
    }

    tambahItem(1, "Halaman Pertama", "fa-fast-backward", null, false, currentPage === 1);
    if (currentPage > 1) tambahItem(currentPage - 1, "Halaman Sebelumnya", "fa-chevron-left inline-block", null, false, false);
    var startPage = Math.max(currentPage - 2, 1);
    var endPage = Math.min(currentPage + 2, totalPages);
    for (var p = startPage; p <= endPage; p++) {
        tambahItem(p, "Halaman " + p, null, String(p), p === currentPage, false);
    }
    if (currentPage < totalPages) tambahItem(currentPage + 1, "Halaman Selanjutnya", "fa-chevron-right inline-block", null, false, false);
    tambahItem(totalPages, "Halaman Terakhir", "fa-fast-forward", null, false, currentPage === totalPages);

    paginationList.append(ul);
}
