
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Media | PraC3</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            color: #222;
            background: #fff;
            font: 14px Arial, sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .site-header {
            min-height: 34px;
            background: #b5121b;
        }

        .site-nav {
            width: min(1120px, 100%);
            min-height: 34px;
            display: flex;
            align-items: center;
            gap: 20px;
            margin: 0 auto;
            padding: 0 16px;
        }

        .site-nav a {
            color: #fff;
            font-size: 11px;
        }

        .site-nav a:hover,
        .site-nav a[aria-current="page"] {
            text-decoration: underline;
            text-underline-offset: 4px;
        }

        main {
            padding: 0 16px 40px;
        }

        h1 {
            margin: 18px 0 14px;
            color: #b5121b;
            text-align: center;
            font-size: 22px;
            font-weight: 600;
        }

        .slideshow {
            position: relative;
            width: min(760px, calc(100% - 72px));
            margin: 0 auto;
        }

        /* Foto-container */
        .slide-frame {
            display: flex;
            min-height: 220px;
            max-height: 65vh;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            background: #fff;
        }

        /* Foto's */
        .slide-image {
            display: block;
            max-width: 100%;
            max-height: 65vh;
            width: auto;
            height: auto;
            object-fit: contain;
        }

        .slide-image[hidden] {
            display: none;
        }

        .empty-slide {
            display: grid;
            width: 100%;
            height: 100%;
            min-height: 220px;
            place-content: center;
            justify-items: center;
            gap: 8px;
            color: #777;
        }

        .empty-slide svg {
            width: 58px;
            height: 48px;
        }

        .empty-slide p {
            margin: 0;
            font-size: 12px;
        }

        /* Navigatieknoppen */
        .slide-button {
            position: absolute;
            top: 50%;
            width: 32px;
            height: 40px;
            padding: 0;
            transform: translateY(-50%);
            border: 0;
            color: #b5121b;
            background: transparent;
            font-size: 30px;
            line-height: 1;
            cursor: pointer;
        }

        .slide-button:hover:not(:disabled) {
            color: #7e0b12;
        }

        .slide-button:disabled {
            opacity: .35;
            cursor: default;
        }

        .slide-button:focus-visible {
            outline: 2px solid #b5121b;
            outline-offset: 2px;
        }

        .slide-previous {
            left: -38px;
        }

        .slide-next {
            right: -38px;
        }

        /* Mobiele weergave */
        @media (max-width: 520px) {
            .site-nav {
                gap: 16px;
            }

            .slideshow {
                width: calc(100% - 48px);
            }

            .slide-frame {
                min-height: 180px;
            }

            .slide-previous {
                left: -26px;
            }

            .slide-next {
                right: -26px;
            }
        }
    </style>
</head>

<body>

    <header class="site-header">
        <nav class="site-nav" aria-label="Hoofdnavigatie">
            <a href="{{ url('/') }}">Home</a>

            <a href="{{ route('informatie.regels') }}">
                Regels
            </a>

            <a href="{{ route('media') }}" aria-current="page">
                Media
            </a>
        </nav>
    </header>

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
