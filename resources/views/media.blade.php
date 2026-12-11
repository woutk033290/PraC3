
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Media | PraC3</title>

    
</head>

<body>
 @include('components.header')
    

    <main>

        <h1>Media</h1>

        <section class="slideshow" aria-label="Fotoslideshow">

            <div class="slide-frame" aria-live="polite">

                @if ($photos->isNotEmpty())

                    @foreach ($photos as $index => $photo)

                        <img
                            class="slide-image"
                            src="{{ $photo }}"
                            alt="Foto {{ $index + 1 }}"
                            @if ($index > 0) hidden @endif
                        >

                    @endforeach

                @else

                    <div class="empty-slide" role="img" aria-label="Nog geen foto's">

                        <svg viewBox="0 0 64 52" fill="none" aria-hidden="true">
                            <rect x="3" y="3" width="58" height="46" rx="2" fill="#f1f1f1" />
                            <circle cx="44" cy="16" r="5" fill="#888" />
                            <path d="M8 42 23 25l9 10 7-8 17 15H8Z" fill="#777" />
                        </svg>

                        <p>Nog geen foto's</p>

                    </div>

                @endif

            </div>

            <button
                class="slide-button slide-previous"
                id="previousPhoto"
                type="button"
                aria-label="Vorige foto"
                @disabled($photos->count() < 2)
            >
                ‹
            </button>

            <button
                class="slide-button slide-next"
                id="nextPhoto"
                type="button"
                aria-label="Volgende foto"
                @disabled($photos->count() < 2)
            >
                ›
            </button>

        </section>

    </main>

    <script>
        const slides = [...document.querySelectorAll('.slide-image')];

        let activeSlide = 0;

        function showSlide(index) {

            if (slides.length < 2) {
                return;
            }

            activeSlide = (index + slides.length) % slides.length;

            slides.forEach((slide, slideIndex) => {
                slide.hidden = slideIndex !== activeSlide;
            });
        }

        document.getElementById('previousPhoto').addEventListener('click', () => {
            showSlide(activeSlide - 1);
        });

        document.getElementById('nextPhoto').addEventListener('click', () => {
            showSlide(activeSlide + 1);
        });

        document.addEventListener('keydown', (event) => {

            if (event.key === 'ArrowLeft') {
                showSlide(activeSlide - 1);
            }

            if (event.key === 'ArrowRight') {
                showSlide(activeSlide + 1);
            }

        });
    </script>

</body>
</html>
