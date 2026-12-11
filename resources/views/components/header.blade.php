<header class="site-header">
    <nav class="site-nav">

        <div class="nav-left">

            <a href="{{ url('/') }}">Home</a>

            <!-- Wedstrijden dropdown -->
            <div class="dropdown">
                <a href="#" class="dropdown-button">
                    Wedstrijden
                    <span>▼</span>
                </a>

                <div class="dropdown-content">
                    <a href="{{ route('schema') }}">Schema</a>
                    <a href="{{ route('uitslagen') }}">Uitslagen</a>
                </div>
            </div>

            <a href="{{ route('media') }}">Media</a>

            <!-- Informatie dropdown -->
            <div class="dropdown">
                <a href="#" class="dropdown-button">
                    Informatie
                    <span>▼</span>
                </a>

                <div class="dropdown-content">
                    <a href="{{ route('informatie.regels') }}">Regels</a>
                    <a href="{{ route('informatie.contact') }}">Contact</a>
                </div>
            </div>

        </div>

        <div class="nav-right">
            <a href="{{ route('login') }}">Login</a>
        </div>

    </nav>
</header>

<style>
    /* Witte ruimte rondom verwijderen */
    html,
    body {
        margin: 0;
        padding: 0;
    }

    /* Header */
    .site-header {
        width: 100%;
        margin: 0;
        padding: 0;
        background-color: #b5121b;
        font-family: Arial;
        box-sizing: border-box;
    }

    /* Navigatiebalk */
    .site-nav {
        width: 100%;
        max-width: none;
        min-height: 60px;
        margin: 0;
        padding: 0 25px;
        box-sizing: border-box;

        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* Linkerkant */
    .nav-left {
        display: flex;
        align-items: center;
        gap: 30px;
    }

    /* Rechterkant */
    .nav-right {
        margin-left: auto;
    }

    /* Alle navigatielinks */
    .site-nav a {
        display: block;
        color: white;
        text-decoration: none;
        font-family: inherit;
        font-size: 14px;
        padding: 20px 0;
    }

    .site-nav a:hover {
        text-decoration: underline;
    }

    /* Dropdown */
    .dropdown {
        position: relative;
    }

    .dropdown-button span {
        font-size: 10px;
        margin-left: 4px;
    }

    /* Dropdown menu */
    .dropdown-content {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        min-width: 170px;
        background-color: #b5121b;
        z-index: 1000;
    }

    /* Dropdown links */
    .dropdown-content a {
        padding: 12px 16px;
        white-space: nowrap;
    }

    .dropdown-content a:hover {
        background-color: #750a11;
        text-decoration: none;
    }

    /* Dropdown tonen bij hover */
    .dropdown:hover .dropdown-content,
    .dropdown:focus-within .dropdown-content {
        display: block;
    }

    /* Mobiele weergave */
    @media (max-width: 600px) {
        .site-nav {
            flex-wrap: wrap;
            padding: 10px 15px;
            gap: 10px;
        }

        .nav-left {
            flex-wrap: wrap;
            gap: 15px;
        }
    }
</style>