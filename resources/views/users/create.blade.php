
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nieuwe gebruiker toevoegen
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form method="POST" action="{{ route('users.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="name">Naam</label>
                        <input type="text" name="name" id="name"
                               class="border rounded w-full p-2" required>
                    </div>

                    <div class="mb-4">
                        <label for="email">E-mailadres</label>
                        <input type="email" name="email" id="email"
                               class="border rounded w-full p-2" required>
                    </div>

                    <div class="mb-4">
                        <label for="password">Wachtwoord</label>
                        <input type="password" name="password" id="password"
                               class="border rounded w-full p-2" required>
                    </div>

                    <div class="mb-6">
                        <label for="role">Rol</label>
                        <select name="role" id="role"
                                class="border rounded w-full p-2" required>
                            <option value="">Kies een rol</option>
                            <option value="medewerker">Medewerker</option>
                            <option value="scheidsrechter">Scheidsrechter</option>
                        </select>
                    </div>

                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Gebruiker opslaan
                    </button>

                    <a href="{{ route('users.index') }}"
                       class="ml-3 text-gray-600">
                        Terug
                    </a>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
