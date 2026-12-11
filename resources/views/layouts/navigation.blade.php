
<nav class="main-nav">
    <a href="/">Home</a>

    <div class="nav-dropdown">
        <button type="button" class="nav-dropbtn">
            Wedstrijden <span>▾</span>
        </button>

        <div class="dropdown-content">
            <a href="{{ route('schema') }}">Schema</a>
            <a href="{{ route('uitslagen') }}">Uitslagen</a>
        </div>
    </div>

    <a href="{{ route('media') }}">Media</a>

    <div class="nav-dropdown">
        <button type="button" class="nav-dropbtn">
            Informatie <span>▾</span>
        </button>

        <div class="dropdown-content">
            <a href="{{ route('informatie.regels') }}">Regels</a>
            <a href="{{ route('informatie.contact') }}">Contact</a>
            <a href="{{ route('informatie.inschrijven') }}">Inschrijven</a>
        </div>
    </div>

    <div class="nav-login">
        @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>
        @else
            <a href="{{ route('login') }}">Inloggen</a>
        @endauth
    </div>
</nav>


