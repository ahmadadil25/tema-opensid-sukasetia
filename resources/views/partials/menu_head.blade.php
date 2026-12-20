<style>
    /* Submenu bertingkat: tampil saat hover (warna diatur di assets/css/modern.css) */
    .dropdown-menu {
        visibility: hidden;
        opacity: 0;
        transition: visibility 0s linear 0.2s, opacity 0.2s ease-in-out;
    }

    .dropdown:hover>.dropdown-menu,
    .dropdown-menu .dropdown:hover>.dropdown-menu {
        display: block;
        visibility: visible;
        opacity: 1;
        transition-delay: 0s;
    }

    .dropdown>.dropdown-menu>.dropdown>.dropdown-menu {
        position: absolute;
        left: 100%;
        top: 0;
        display: none;
    }

    @media (max-width: 767px) {
        .dropdown-menu {
            visibility: visible;
            opacity: 1;
        }
    }
</style>

<nav class="navbar navbar-default" role="navigation">
    <div class="container-fluid">
        <div class="navbar-header">
            <div class="row visible-xs">
                <div class="col-xs-6 visible-xs">
                    <img src="{{ gambar_desa($desa['logo']) }}" class="cardz hidden-lg hidden-md" width="30" style="margin-top: 11px;" alt="{{ $desa['nama_desa'] }}" />
                </div>
                <div class="col-xs-6 visible-xs">
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                </div>
            </div>
        </div>
        <div id="navbar" class="navbar-collapse collapse">
            <ul class="nav navbar-nav custom_nav">
                <li class="dropdown"><a href="{{ site_url() }}">Beranda</a></li>
                {!! createDropdownMenu(menu_tema()) !!}
                <li class="menu-statistik"><a href="{{ site_url() }}#statistik-desa">Statistik</a></li>
            </ul>
        </div>
    </div>
</nav>

<script>
(function(){var li=document.querySelector('#navbar > li');var ul=document.querySelector('#navbar .navbar-nav');if(li&&ul)ul.appendChild(li);})();
</script>
