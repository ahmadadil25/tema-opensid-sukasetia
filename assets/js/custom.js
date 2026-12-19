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

// Koreksi posisi anchor (menu Statistik -> beranda#statistik-desa).
// Lompatan fragment bawaan browser terjadi saat elemen sasaran baru
// ter-parse, padahal konten di atasnya (gambar, slider, peta, header HP
// yang menyusut) masih termuat dan mendorong sasaran turun sesudahnya:
// terukur 19 Des mendarat 1.122px di atas bagian statistik di HP dan
// 98px di desktop bila diklik dari halaman lain. Di beranda sendiri,
// header HP yang menyusut 48px saat scroll membuat judul tertutup
// header. Jadi posisi akhir diperiksa dan diluruskan ke
// scroll-margin-top elemen sasaran; batal begitu pengguna scroll
// manual (wheel/sentuh/tombol), dan klik menu Statistik berikutnya
// mengaktifkan lagi. Sesudah mendarat, anchor dibersihkan dari alamat
// (replaceState, tanpa entri riwayat baru) supaya refresh berikutnya
// membuka beranda dari atas, bukan melompat lagi ke statistik
// (laporan Ahmad 19 Des); tombol kembali tetap ke halaman asal.
(function () {
  var batal = false;
  var timerKlik = null;
  var KUNCI_REFRESH = "sukasetia-anchor-statistik";
  function bersihkanAnchor() {
    if (!window.location.hash) {
      return;
    }
    try {
      window.sessionStorage.setItem(KUNCI_REFRESH, String(Date.now()));
    } catch (e) {}
    window.history.replaceState(
      null,
      "",
      window.location.pathname + window.location.search
    );
  }
  // Refresh sesudah tiba lewat anchor statistik: buka dari atas.
  // Hanya untuk reload itu sendiri dan hanya bila kedatangan terakhir
  // memang lewat anchor; refresh beranda biasa tidak diubah.
  try {
    var nav =
      window.performance &&
      window.performance.getEntriesByType &&
      window.performance.getEntriesByType("navigation")[0];
    var tanda = window.sessionStorage.getItem(KUNCI_REFRESH);
    if (
      nav &&
      nav.type === "reload" &&
      tanda &&
      Date.now() - Number(tanda) < 30 * 60 * 1000 &&
      !window.location.hash
    ) {
      window.sessionStorage.removeItem(KUNCI_REFRESH);
      // Restorasi scroll bawaan browser diterapkan bertahap selagi
      // halaman termuat dan menimpa scrollTo sekali jalan, jadi
      // matikan restorasi untuk reload ini dan tahan di atas sampai
      // muat selesai; scroll manual pengguna membatalkannya.
      try {
        window.history.scrollRestoration = "manual";
      } catch (err) {}
      batal = false;
      var mulaiAtas = Date.now();
      var tahanAtas = window.setInterval(function () {
        if (batal || Date.now() - mulaiAtas > 4000) {
          window.clearInterval(tahanAtas);
          try {
            window.history.scrollRestoration = "auto";
          } catch (err) {}
          return;
        }
        if (window.scrollY > 1) {
          window.scrollTo({ top: 0, behavior: "instant" });
        }
      }, 300);
      window.scrollTo({ top: 0, behavior: "instant" });
    }
  } catch (e) {}
  ["wheel", "touchmove", "keydown"].forEach(function (ev) {
    window.addEventListener(
      ev,
      function () {
        batal = true;
      },
      { passive: true }
    );
  });
  function elemenHash() {
    if (!window.location.hash || window.location.hash.length < 2) {
      return null;
    }
    try {
      return document.getElementById(
        decodeURIComponent(window.location.hash.slice(1))
      );
    } catch (e) {
      return null;
    }
  }
  function posisiTepat(el) {
    var target = parseFloat(window.getComputedStyle(el).scrollMarginTop) || 0;
    return Math.abs(el.getBoundingClientRect().top - target) <= 4;
  }
  function koreksi(el, halus) {
    if (batal || !el || posisiTepat(el)) {
      return;
    }
    el.scrollIntoView({ behavior: halus ? "smooth" : "instant", block: "start" });
  }
  // Muat awal dengan hash: dari halaman lain atau tautan langsung.
  // Periksa berkala sampai posisi tepat dan stabil, karena pergeseran
  // layout bisa datang beberapa detik sesudah elemen muncul.
  var elAwal = elemenHash();
  if (elAwal) {
    var mulai = Date.now();
    var stabil = 0;
    var scrollTerakhir = -1;
    var pemeriksa = window.setInterval(function () {
      if (batal || Date.now() - mulai > 10000) {
        window.clearInterval(pemeriksa);
        bersihkanAnchor();
        return;
      }
      if (posisiTepat(elAwal)) {
        if (++stabil >= 3) {
          window.clearInterval(pemeriksa);
          bersihkanAnchor();
        }
        return;
      }
      koreksi(elAwal, false);
      // Sasaran tidak terjangkau persis (mis. dekat dasar halaman):
      // berhenti bila koreksi tidak lagi menggerakkan scroll.
      if (Math.abs(window.scrollY - scrollTerakhir) <= 1) {
        if (++stabil >= 3) {
          window.clearInterval(pemeriksa);
          bersihkanAnchor();
        }
      } else {
        stabil = 0;
      }
      scrollTerakhir = window.scrollY;
    }, 400);
    window.addEventListener("load", function () {
      window.setTimeout(function () {
        if (!batal) {
          koreksi(elAwal, false);
          bersihkanAnchor();
        }
      }, 600);
    });
  }
  // Klik menu Statistik / tautan Pendaftaran Layanan Mandiri saat
  // sudah di beranda: lompatan halus bawaan dibiarkan jalan, lalu
  // sisa melesetnya diluruskan dengan halus.
  document.addEventListener("click", function (e) {
    var a =
      e.target && e.target.closest
        ? e.target.closest(
            'a[href$="#statistik-desa"], a[href$="#pendaftaran-layanan-mandiri"]'
          )
        : null;
    if (!a) {
      // Navigasi lain membatalkan tanda refresh-dari-atas.
      var lain =
        e.target && e.target.closest ? e.target.closest("a[href]") : null;
      if (lain && lain.getAttribute("href") !== "#") {
        try {
          window.sessionStorage.removeItem(KUNCI_REFRESH);
        } catch (err) {}
      }
      return;
    }
    var el = document.getElementById(a.hash.slice(1));
    if (!el) {
      return; // halaman lain: navigasi biasa, koreksi di beranda tujuan
    }
    batal = false;
    window.clearTimeout(timerKlik);
    // Bersihkan anchor sesudah aksi bawaan klik memasangnya, supaya
    // refresh kapan pun sesudah ini membuka beranda dari atas.
    window.setTimeout(bersihkanAnchor, 0);
    timerKlik = window.setTimeout(function () {
      koreksi(el, true);
    }, 1100);
  });
})();
