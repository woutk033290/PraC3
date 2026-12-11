<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toernooi inschrijvingen</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-7xl mx-auto px-6 py-8">

        <div class="bg-red-700 text-white px-5 py-3 rounded-t-lg">
            <a href="{{ url('/') }}">Home</a>
        </div>

        <div class="bg-white p-6 rounded-b-lg shadow">

            <h1 class="text-2xl font-bold text-center text-red-700 mb-6">
                Inschrijvingen
            </h1>

            @if(session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-4">
                {{ session('success') }}
            </div>
            @endif

            @if($errors->any())
            <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-4">
                @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
                @endforeach
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">

                <!-- LINKERKANT: TOERNOOIEN EN GROEPEN -->
                <div class="md:col-span-3">

                    <h2 class="font-bold mb-3">Toernooien</h2>

                    <div class="space-y-2">

                        @forelse($tournaments as $tournament)

                        <div class="border rounded-lg overflow-hidden">

                            <a
                                href="{{ route('beheer.inschrijvingen', ['tournament' => $tournament->id]) }}"
                                class="block p-3 font-semibold
                                {{ $selectedTournament?->id === $tournament->id
                                    ? 'bg-red-100 text-red-700'
                                    : 'bg-gray-100 hover:bg-gray-200' }}">
                                {{ $tournament->name }}
                            </a>

                            @if($selectedTournament?->id === $tournament->id)

                            <div class="p-2 space-y-1">

                                @foreach($tournament->groups as $group)

                                <a
                                    href="{{ route('beheer.inschrijvingen', [
                                                'tournament' => $tournament->id,
                                                'group' => $group->group_name
                                            ]) }}"
                                    class="block p-2 rounded text-sm
                                            {{ $selectedGroup?->id === $group->id
                                                ? 'bg-red-700 text-white'
                                                : 'hover:bg-gray-100' }}">
                                    {{ $group->group_name }}
                                    <span class="text-xs">
                                        →
                                    </span>
                                </a>

                                @endforeach

                            </div>

                            @endif

                        </div>

                        @empty

                        <p class="text-gray-500 text-sm">
                            Er zijn nog geen toernooien.
                        </p>

                        @endforelse

                    </div>
                </div>


                <!-- MIDDEN: INGESTUURDE TEAMS -->
                <div class="md:col-span-3">

                    <h2 class="font-bold mb-3">
                        Inschrijvingen
                    </h2>

                    @if($selectedGroup)

                    <p class="text-sm text-gray-500 mb-3">
                        {{ $selectedGroup->group_name }}
                    </p>

                    <div class="space-y-2">

                        @forelse($teams as $team)

                        <a
                            href="{{ route('beheer.inschrijvingen', [
                                    'tournament' => $selectedTournament->id,
                                    'group' => $selectedGroup->group_name,
                                    'team' => $team->id
                                ]) }}"
                            class="block border rounded-lg p-3
                                {{ $selectedTeam?->id === $team->id
                                    ? 'bg-red-100 border-red-500'
                                    : 'hover:bg-gray-100' }}">
                            <span class="font-semibold block">
                                {{ $team->school?->name ?? 'Onbekende school' }}
                            </span>

                            <span class="text-sm text-gray-500">
                                {{ $team->name }}
                            </span>
                        </a>

                        @empty

                        <p class="text-gray-500 text-sm">
                            Er zijn nog geen openstaande inschrijvingen voor deze groep.
                        </p>

                        @endforelse

                    </div>

                    @else

                    <p class="text-gray-500 text-sm">
                        Selecteer eerst een toernooi en groep.
                    </p>

                    @endif

                </div>


                <!-- RECHTERKANT: GEGEVENS EN ACTIES -->
                <div class="md:col-span-6">

                    <h2 class="font-bold mb-3">
                        Inschrijving bekijken
                    </h2>

                    @if($selectedTeam)

                    <div class="border rounded-xl p-5">

                        <h3 class="text-xl font-bold text-red-700 mb-5">
                            {{ $selectedTeam->school?->name ?? 'Onbekende school' }}
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6">

                            <div>
                                <p class="text-sm text-gray-500">Naam school</p>
                                <p class="font-semibold">
                                    {{ $selectedTeam->school?->name ?? '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">E-mailadres</p>
                                <p class="font-semibold">
                                    {{ $selectedTeam->school?->email ?? '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Telefoonnummer</p>
                                <p class="font-semibold">
                                    {{ $selectedTeam->school?->phone ?? '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Naam team</p>
                                <p class="font-semibold">
                                    {{ $selectedTeam->name }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Aantal spelers</p>
                                <p class="font-semibold">
                                    {{ $selectedTeam->players_count }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Leeftijdsgroep</p>
                                <p class="font-semibold">
                                    {{ $selectedTeam->age_category }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Scheidsrechter</p>
                                <p class="font-semibold">
                                    {{ $selectedTeam->referee_name }}
                                </p>
                            </div>

                        </div>

                        <div class="flex flex-wrap gap-3">

                            <!-- VERWIJDEREN -->
                            <form
                                action="{{ route('beheer.inschrijvingen.verwijderen', $selectedTeam) }}"
                                method="POST"
                                onsubmit="return confirm('Weet je zeker dat je deze inschrijving wilt verwijderen?')">
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    style="background-color: #15803d; color: white; padding: 10px 24px; border-radius: 8px; font-weight: bold;">
                                    Verwijderen
                                </button>
                            </form>

                            <!-- ACCEPTEREN -->
                            <form
                                action="{{ route('beheer.inschrijvingen.accepteren', $selectedTeam) }}"
                                method="POST">
                                @csrf

                                <input
                                    type="hidden"
                                    name="tournament_id"
                                    value="{{ $selectedTournament->id }}">

                                <button
                                    type="submit"
                                    style="background-color: #15803d; color: white; padding: 10px 24px; border-radius: 8px; font-weight: bold;">
                                    Accepteren
                                </button>
                            </form>

                        </div>

                    </div>

                    @else

                    <div class="border rounded-xl p-8 text-center text-gray-500">
                        Selecteer links een inschrijving om de gegevens te bekijken.
                    </div>

                    @endif

                </div>

            </div>

        </div>
    </div>

</body>

</html>