
<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactberichten</title>
</head>

<body>

    <h1>Contactberichten</h1>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <a href="{{ route('dashboard') }}">Terug naar dashboard</a>

    @forelse ($contacts as $contact)

        <hr>

        <h2>{{ $contact->name }}</h2>

        <p><strong>E-mailadres:</strong> {{ $contact->email }}</p>

        <p><strong>Telefoonnummer:</strong> {{ $contact->phone }}</p>

        <p><strong>Vraag:</strong> {{ $contact->question }}</p>

        <p><strong>Verstuurd op:</strong> {{ $contact->created_at->format('d-m-Y H:i') }}</p>

        <form method="POST" action="{{ route('contact.destroy', $contact->id) }}">
            @csrf
            @method('DELETE')

            <button type="submit"
                onclick="return confirm('Weet je zeker dat je dit bericht wilt verwijderen?')">
                Verwijderen
            </button>
        </form>

    @empty

        <p>Er zijn nog geen contactberichten.</p>

    @endforelse

</body>
</html>
