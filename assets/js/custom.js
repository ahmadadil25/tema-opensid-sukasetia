jQuery(document).ready(function ($) {
  // Menu desktop: submenu tampil saat hover.
  // Menu HP (<=767px): ketuk menu induk membuka/menutup submenu saja
  // (tidak langsung pindah halaman), satu submenu terbuka, submenu
  // mendorong item di bawahnya. Halaman induk tetap terjangkau lewat
  // item submenu pertamanya.
  var $menuInduk = $("ul.nav li.dropdown").filter(function () {
    return $(this).children(".dropdown-menu").length > 0;
  });
  $menuInduk.children("a").each(function () {
    // Lepas toggle Bootstrap: handler di bawah yang mengatur buka/tutup,
    // kalau keduanya jalan submenu tidak bisa ditutup lagi di HP.
    $(this).removeAttr("data-toggle");
    $(this)
      .attr("aria-haspopup", "true")
      .attr("aria-expanded", "false")
      .append('<i class="fa fa-chevron-down caret-submenu" aria-hidden="true"></i>');
  });
  // Desktop: submenu tampil lewat CSS :hover/.open (tanpa fade JS
  // yang memutus hover di celah antara bar dan submenu).
  $menuInduk.children("a").on("click", function (e) {
    // Semua lebar layar: klik/ketuk induk hanya membuka-menutup submenu.
    e.preventDefault();
    e.stopPropagation();
    var $li = $(this).parent("li");
    var akanDibuka = !$li.hasClass("open");
    $menuInduk.removeClass("open").children("a").attr("aria-expanded", "false");
    if (akanDibuka) {
      $li.addClass("open");
      $(this).attr("aria-expanded", "true");
    }
  });
  $(document).on("click", function (e) {
    if (!$(e.target).closest("ul.nav").length) {
      $menuInduk.removeClass("open").children("a").attr("aria-expanded", "false");
    }
  });
  $(document).on("keydown", function (e) {
    if (e.key === "Escape" || e.keyCode === 27) {
      $menuInduk.removeClass("open").children("a").attr("aria-expanded", "false");
    }
  });
  // slick slider call
  $(".slick_slider").slick({
    dots: true,
    infinite: true,
    speed: 500,
    slidesToShow: 1,
    slide: "div",
    autoplay: true,
    autoplaySpeed: 2000,
    cssEase: "linear",
  });
  // slick slider2 call
  $(".slick_slider2").slick({
    dots: true,
    infinite: true,
    speed: 500,
    autoplay: true,
    autoplaySpeed: 2000,
    fade: true,
    slide: "div",
    cssEase: "linear",
  });
  // Tombol kembali ke atas: tampil setelah scroll melewati 320px dan
  // baru sembunyi lagi di bawah 240px. Ambang tampil/sembunyi sengaja
  // berjarak (hysteresis): satu ambang yang sama membuat tombol
  // berkedip-kedip saat scroll pelan melayang di sekitar ambang
  // (laporan Ahmad 19 Des). Keadaan tombol dicatat eksplisit dan fade
  // tidak dilompatkan ke ujung (.stop(true, false)), jadi opacity
  // selalu bergerak satu arah. Begitu ditekan tombol langsung
  // menghilang dan tidak muncul lagi selama halaman bergulir naik;
  // handler scroll ditahan oleh bendera naikKeAtas sampai tiba di
  // atas, atau sampai pengguna menginterupsi dengan scroll turun
  // manual.
  var naikKeAtas = false;
  var tombolTampil = false;
  var posisiTerakhir = $(window).scrollTop();
  function aturTombolAtas(tampil, durasi) {
    if (tombolTampil === tampil) {
      return;
    }
    tombolTampil = tampil;
    var $tombol = $(".scrollToTop").stop(true, false);
    if (tampil) {
      $tombol.fadeIn(durasi);
    } else {
      $tombol.fadeOut(durasi);
    }
  }
  $(window).scroll(function () {
    var posisi = $(this).scrollTop();
    if (naikKeAtas) {
      if (posisi <= 240) {
        naikKeAtas = false;
      } else if (posisi > posisiTerakhir + 2) {
        // Interupsi manual ke bawah: perilaku tombol kembali normal.
        naikKeAtas = false;
        aturTombolAtas(true, 150);
      }
      posisiTerakhir = posisi;
      return;
    }
    posisiTerakhir = posisi;
    if (posisi > 320) {
      aturTombolAtas(true, 200);
    } else if (posisi < 240) {
      aturTombolAtas(false, 200);
    }
  });
  $(".scrollToTop").on("click", function (e) {
    e.preventDefault();
    naikKeAtas = true;
    posisiTerakhir = $(window).scrollTop();
    aturTombolAtas(false, 100);
    // Gulir native: animasi jQuery html,body tidak jalan di sebagian
    // browser HP (laporan Ahmad tombol diketuk tidak kembali ke atas).
    if ("scrollBehavior" in document.documentElement.style) {
      window.scrollTo({ top: 0, behavior: "smooth" });
    } else {
      window.scrollTo(0, 0);
    }
  });
});

wow = new WOW({
  animateClass: "animated",
  offset: 100,
});
wow.init();

jQuery(document).ready(function ($) {
  // makes sure the whole site is loaded
  $("#status").fadeOut(); // will first fade out the loading animation
  $("#preloader").delay(100).fadeOut("slow"); // will fade out the white DIV that covers the website.
  $("body").delay(100).css({
    overflow: "visible",
  });

  if ($("#peserta_program").length) {
    let pesertaDatatable = $("#peserta_program").DataTable({
      processing: true,
      serverSide: true,
      order: [],
      ajax: {
        url: bantuanUrl,
        type: "GET",
        data: function (row) {
          return {
            "page[size]": row.length,
            "page[number]": row.start / row.length + 1,
            "filter[search]": row.search.value,
            sort:
              (row.order[0]?.dir === "asc" ? "" : "-") +
              row.columns[row.order[0]?.column]?.name,
          };
        },
        dataSrc: function (json) {
          json.recordsTotal = json.meta.pagination.total;
          json.recordsFiltered = json.meta.pagination.total;

          return json.data;
        },
      },
      columns: [
        {
          data: null,
          orderable: false,
          searchable: false,
        },
        {
          data: "attributes.nama",
          name: "nama",
        },
        {
          data: "attributes.kartu_nama",
          name: "kartu_nama",
        },
        {
          data: "attributes.kartu_alamat",
          name: "kartu_alamat",
          orderable: false,
          searchable: false,
        },
      ],
      order: [1, "asc"],
      language: {
        url: "".concat(
          BASE_URL,
          "/assets/bootstrap/js/dataTables.indonesian.lang",
        ),
      },
      drawCallback: function drawCallback() {
        $(".dataTables_paginate > .pagination").addClass(
          "pagination-sm no-margin",
        );
      },
    });

    pesertaDatatable.on("draw.dt", function () {
      var PageInfo = $("#peserta_program").DataTable().page.info();
      pesertaDatatable
        .column(0, {
          page: "current",
        })
        .nodes()
        .each(function (cell, i) {
          cell.innerHTML = i + 1 + PageInfo.start;
        });
    });
  }
});
