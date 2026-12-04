
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inschrijven school</title>
</head>
<body>

    <h1>School inschrijven</h1>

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

    <form action="{{ route('informatie.inschrijven.opslaan') }}" method="POST">
        @csrf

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

        <h2>Teams</h2>

        <div id="teams-container">
            <div class="team">
                <h3>Team 1</h3>

                <label>Naam team</label><br>
                <input type="text" name="teams[0][name]" required>
                <br><br>

                <label>Aantal spelers (8 t/m 12)</label><br>
                <input type="number" name="teams[0][players_count]" min="8" max="12" required>
                <br><br>

                <label>Leeftijdscategorie / groep</label><br>
                <input type="text" name="teams[0][age_category]" required>
                <br><br>

                <label>Naam scheidsrechter</label><br>
                <input type="text" name="teams[0][referee_name]" required>
                <br><br>

                <hr>
            </div>
        </div>

        <button type="button" onclick="voegTeamToe()">
            + Team toevoegen
        </button>

        <br><br>

        <button type="submit">Inschrijving versturen</button>
    </form>

    <script>
        let teamTeller = 1;

        function voegTeamToe() {
            const container = document.getElementById('teams-container');

            const team = document.createElement('div');
            team.classList.add('team');

            team.innerHTML = `
                <h3>Team ${teamTeller + 1}</h3>

                <label>Naam team</label><br>
                <input type="text" name="teams[${teamTeller}][name]" required>
                <br><br>

                <label>Aantal spelers (8 t/m 12)</label><br>
                <input type="number" name="teams[${teamTeller}][players_count]" min="8" max="12" required>
                <br><br>

                <label>Leeftijdscategorie / groep</label><br>
                <input type="text" name="teams[${teamTeller}][age_category]" required>
                <br><br>

                <label>Naam scheidsrechter</label><br>
                <input type="text" name="teams[${teamTeller}][referee_name]" required>
                <br><br>

                <button type="button" onclick="this.parentElement.remove()">
                    Team verwijderen
                </button>

                <hr>
            `;

            container.appendChild(team);
            teamTeller++;
        }
    </script>

</body>
</html>
