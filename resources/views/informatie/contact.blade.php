<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact gegevens</title>
    
</head>


<header class="header">
    <nav class="navbar">

        <a href="{{ url('/') }}">Home</a>

        

        <a href="{{ route('media') }}">Media</a>

        <div class="dropdown">
            <button type="button" class="dropbtn"
                aria-expanded="true">
                Informatie ▾
            </button>

            <div class="dropdown-content">
                <a href="{{ route('informatie.regels') }}">Regels</a>
                <a href="{{ route('informatie.contact') }}">Contact</a>
            </div>
        </div>

        <a class="login" href="{{ route('login') }}">Login</a>

    </nav>
</header>


<body>

    <h1>Contact</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <a href="{{ route('informatie.inschrijven') }}">
        Inschrijven</a>

        <h2>Contact gegevens</h2>

        <h3>Email: k.schuit@curio.nl</h3>
        <h3>Telefoon: 0612345678</h3>
        <h3>Locatie: Hierzo, 0000AA</h3>
    </a>
</body>