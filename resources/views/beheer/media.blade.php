
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Media beheren</title>

   
</head>

<body>

    

    <main class="media-container">

        <h1 class="media-title">Media toevoegen</h1>

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="error-message">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Foto's uploaden --}}
        <section class="upload-box">

            <h2 class="text-xl font-bold">
                Nieuwe foto's uploaden
            </h2>

            <p class="text-gray-600 mt-2">
                Selecteer één of meerdere afbeeldingen.
            </p>

            <form
                action="{{ route('beheer.media.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <input
                    type="file"
                    name="images[]"
                    accept="image/jpeg,image/png,image/gif,image/webp"
                    multiple
                    required
                    class="upload-input"
                >

                <button type="submit" class="red-button">
                    Toevoegen
                </button>
            </form>

            <p class="text-sm text-gray-500 mt-3">
                JPG, JPEG, PNG, GIF en WEBP. Maximaal 5 MB per foto.
            </p>

        </section>

        {{-- Bestaande foto's --}}
        <section>

            <div class="flex justify-between items-center mb-5">
                <h2 class="text-xl font-bold">
                    Bestaande foto's
                </h2>

                <span class="text-gray-600">
                    {{ $photos->count() }} foto's
                </span>
            </div>

            @if ($photos->isEmpty())

                <p class="text-gray-500 text-center py-10">
                    Er zijn nog geen foto's toegevoegd.
                </p>

            @else

                <div class="photo-grid">

                    @foreach ($photos as $photo)

                        <div class="photo-card">

                            <a
                                href="{{ asset('media/' . rawurlencode($photo->getFilename())) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <img
                                    src="{{ asset('media/' . rawurlencode($photo->getFilename())) }}"
                                    alt="Media afbeelding"
                                    loading="lazy"
                                >
                            </a>

                            <div class="photo-name">
                                {{ $photo->getFilename() }}
                            </div>

                            <form
                                action="{{ route('beheer.media.destroy', $photo->getFilename()) }}"
                                method="POST"
                                onsubmit="return confirm('Weet je zeker dat je deze foto wilt verwijderen?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="delete-button"
                                >
                                    Verwijderen
                                </button>
                            </form>

                        </div>

                    @endforeach

                </div>

            @endif

        </section>

    </main>

</body>
</html>
