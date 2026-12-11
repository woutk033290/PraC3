<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inschrijven school</title>
</head>

<body>
    @include('components.header')
    <h1>School inschrijven</h1>

    @if (session('success'))
    <p style="color: green;">
        {{ session('success') }}
    </p>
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

    @if ($toernooien->isEmpty())

    <h2 style="color: red;">
        Er zijn momenteel geen toernooien waarvoor je kunt inschrijven.
    </h2>

    @else

    <h2>Toernooi kiezen</h2>

    <form action="{{ route('informatie.inschrijven') }}" method="GET">

        <label for="tournament_id">Kies een toernooi</label><br>

        <select name="tournament_id" id="tournament_id" required>
            <option value="">Selecteer een toernooi</option>

            @foreach ($toernooien as $toernooi)
            <option
                value="{{ $toernooi->id }}"
                {{ $selectedToernooi?->id == $toernooi->id ? 'selected' : '' }}>
                {{ $toernooi->name }}
            </option>
            @endforeach

        </select>

        <button type="submit">
            Toernooi kiezen
        </button>

    </form>

    @if ($selectedToernooi)

    <hr>

    <h2>Inschrijven voor: {{ $selectedToernooi->name }}</h2>

    @if ($selectedToernooi->groups->isEmpty())

    <p style="color: red;">
        Voor dit toernooi zijn nog geen groepen ingesteld.
    </p>

    @else

    <form action="{{ route('informatie.inschrijven.opslaan') }}" method="POST">

        @csrf

        <input
            type="hidden"
            name="tournament_id"
            value="{{ $selectedToernooi->id }}">

        <h2>Schoolgegevens</h2>

        <label>Naam school</label><br>
        <input type="text" name="name" value="{{ old('name') }}" required>
        <br><br>

        <label>E-mailadres</label><br>
        <input type="email" name="email" value="{{ old('email') }}" required>
        <br><br>

        <label>Telefoonnummer</label><br>
        <input type="text" name="phone" value="{{ old('phone') }}">
        <br><br>

        <hr>

        <h2>Teamgegevens</h2>

        <label>Naam team</label><br>
        <input type="text" name="teams[0][name]" required>
        <br><br>

        <label>Aantal spelers (8 t/m 12)</label><br>
        <input
            type="number"
            name="teams[0][players_count]"
            min="8"
            max="12"
            required>
        <br><br>

        <label>Leeftijdscategorie / groep</label><br>

        <select name="teams[0][age_category]" required>
            <option value="">Kies een groep</option>

            @foreach ($selectedToernooi->groups as $group)
            <option value="{{ $group->group_name }}">
                {{ $group->group_name }}
            </option>
            @endforeach

        </select>

        <br><br>

        <label>Naam scheidsrechter</label><br>
        <input
            type="text"
            name="teams[0][referee_name]"
            required>

        <br><br>

        <button type="submit">
            Inschrijving versturen
        </button>

    </form>

    @endif

    @else

    <p>
        Kies hierboven eerst een toernooi om de beschikbare groepen te bekijken.
    </p>

    @endif

    @endif

</body>

</html>