<nav class="navbar sukasetia-nav" role="navigation" aria-label="Navigasi utama">
    <div class="navbar-header">
        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar" aria-label="Buka menu">
            <span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span>
        </button>
    </div>
    <div id="navbar" class="navbar-collapse collapse">
        <ul class="nav navbar-nav custom_nav">
            <li class="dropdown"><a href="{{ site_url() }}">Beranda</a></li>
            {!! createDropdownMenu(menu_tema()) !!}
        </ul>
    </div>
</nav>
