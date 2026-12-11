
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toernooi configuratie</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

<div class="max-w-6xl mx-auto px-6 py-10">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            Toernooi configuratie
        </h1>
        <p class="text-gray-500 mt-2">
            Beheer hier alle toernooien, groepen en speeldagen.
        </p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6">
            <ul class="list-disc ml-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- NIEUW TOERNOOI -->
    <div class="bg-white rounded-xl shadow p-6 mb-10">

        <h2 class="text-xl font-bold mb-6">
            Nieuw toernooi aanmaken
        </h2>

        <form action="{{ route('beheer.toernooi-config.store') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="block font-medium mb-2">
                    Naam toernooi
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Bijvoorbeeld Schoolvoetbal 2027"
                    class="w-full border rounded-lg p-3"
                    required
                >
            </div>

            <div class="mb-6">
                <label class="block font-medium mb-2">
                    Welke groepen doen mee?
                </label>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                    @foreach([
                        'Gr 3-4' => '6, 7 en 8 jaar',
                        'Gr 6' => '8, 9 en 10 jaar',
                        'Gr 7-8' => '10, 11 en 12 jaar',
                        '1e middelbaar' => '12 en 13 jaar',
                    ] as $group => $age)

                        <label class="border rounded-lg p-4 flex items-center gap-3 cursor-pointer hover:bg-gray-50">
                            <input
                                type="checkbox"
                                name="groups[]"
                                value="{{ $group }}"
                                class="w-5 h-5"
                                {{ in_array($group, old('groups', [])) ? 'checked' : '' }}
                            >

                            <span>
                                <span class="font-semibold block">{{ $group }}</span>
                                <span class="text-sm text-gray-500">{{ $age }}</span>
                            </span>
                        </label>

                    @endforeach

                </div>
            </div>

            <div class="mb-6">
                <label class="block font-medium mb-2">
                    Toernooidagen
                </label>

                <div id="dates-container" class="space-y-3">
                    <div class="flex gap-2">
                        <input
                            type="date"
                            name="dates[]"
                            class="border rounded-lg p-3 flex-1"
                            required
                        >
                    </div>
                </div>

                <button
                    type="button"
                    onclick="addDate()"
                    class="mt-3 text-blue-600 hover:text-blue-800 font-medium"
                >
                    + Extra toernooidag toevoegen
                </button>
            </div>

            <div class="mb-6">
                <label class="block font-medium mb-2">
                    Inschrijven mogelijk tot
                </label>

                <input
                    type="date"
                    name="registration_deadline"
                    value="{{ old('registration_deadline') }}"
                    class="border rounded-lg p-3 w-full"
                    required
                >
            </div>

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold"
            >
                Toernooi aanmaken
            </button>

        </form>
    </div>


    <!-- BESTAANDE TOERNOOIEN -->
    <div class="bg-white rounded-xl shadow p-6">

        <h2 class="text-xl font-bold mb-6">
            Bestaande toernooien
        </h2>

        @forelse($tournaments as $tournament)

            @php
                $registrationOpen = $tournament->registration_deadline
                    && now()->startOfDay()->lte($tournament->registration_deadline);
            @endphp

            <div class="border rounded-xl p-5 mb-4">

                <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">

                    <div class="flex-1">
                        <h3 class="text-lg font-bold">
                            {{ $tournament->name }}
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Inschrijven tot:
                            {{ $tournament->registration_deadline?->format('d-m-Y') ?? 'Niet ingesteld' }}
                        </p>

                        <div class="mt-2">
                            @if($registrationOpen)
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-lg text-sm font-semibold">
                                    Inschrijvingen geopend
                                </span>
                            @else
                                <span class="bg-red-100 text-red-800 px-3 py-1 rounded-lg text-sm font-semibold">
                                    Inschrijvingen gesloten
                                </span>
                            @endif
                        </div>

                        <div class="flex flex-wrap gap-2 mt-3">
                            @foreach($tournament->groups as $group)
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">
                                    {{ $group->group_name }}
                                </span>
                            @endforeach
                        </div>

                        <div class="text-sm text-gray-500 mt-3">
                            Toernooidagen:

                            @foreach($tournament->dates as $date)
                                {{ $date->date->format('d-m-Y') }}{{ !$loop->last ? ', ' : '' }}
                            @endforeach
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 md:w-64">

                        <!-- DEADLINE AANPASSEN -->
                        <form
                            action="{{ route('beheer.toernooi-config.deadline', $tournament) }}"
                            method="POST"
                            class="border rounded-lg p-3"
                        >
                            @csrf
                            @method('PATCH')

                            <label class="block font-medium text-sm mb-2">
                                Inschrijfdeadline aanpassen
                            </label>

                            <input
                                type="date"
                                name="registration_deadline"
                                value="{{ $tournament->registration_deadline?->format('Y-m-d') }}"
                                class="border rounded-lg p-2 w-full mb-3"
                                required
                            >

                            <button
                                type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg w-full"
                            >
                                Deadline opslaan
                            </button>
                        </form>

                        <!-- VERWIJDEREN -->
                        <form
                            action="{{ route('beheer.toernooi-config.destroy', $tournament) }}"
                            method="POST"
                            onsubmit="return confirm('Weet je zeker dat je dit toernooi wilt verwijderen?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg w-full"
                            >
                                Verwijderen
                            </button>
                        </form>

                    </div>
                </div>
            </div>

        @empty

            <p class="text-gray-500">
                Er zijn nog geen toernooien aangemaakt.
            </p>

        @endforelse

    </div>

</div>

<script>
    function addDate() {
        const container = document.getElementById('dates-container');

        const wrapper = document.createElement('div');
        wrapper.className = 'flex gap-2';

        const input = document.createElement('input');
        input.type = 'date';
        input.name = 'dates[]';
        input.required = true;
        input.className = 'border rounded-lg p-3 flex-1';

        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = 'Verwijderen';
        button.className = 'bg-red-100 text-red-700 px-3 rounded-lg';
        button.onclick = function () {
            wrapper.remove();
        };

        wrapper.appendChild(input);
        wrapper.appendChild(button);

        container.appendChild(wrapper);
    }
</script>

</body>
</html>
