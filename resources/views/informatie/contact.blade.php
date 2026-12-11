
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
        Inschrijven
    </a>

    <h2>Contact gegevens</h2>

    <h3>Email: k.schuit@curio.nl</h3>
    <h3>Telefoon: 0612345678</h3>
    <h3>Locatie: Hierzo, 0000AA</h3>

    <h2>Stel je vraag</h2>

    <form method="POST" action="{{ route('contact.store') }}">
        @csrf

        <label for="name">Naam:</label>
        <input type="text" name="name" id="name" required>

        <br><br>

        <label for="email">E-mailadres:</label>
        <input type="email" name="email" id="email" required>

        <br><br>

        <label for="phone">Telefoonnummer:</label>
        <input type="text" name="phone" id="phone" required>

        <br><br>

        <label for="question">Vraag:</label>
        <textarea name="question" id="question" required></textarea>

        <br><br>

        <button type="submit">Verstuur vraag</button>
    </form>

</body>
</html>
