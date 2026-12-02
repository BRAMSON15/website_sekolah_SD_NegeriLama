<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#eff6ff">
  <title>Selamat datang - {{ $settings['school_name'] ?? 'SD Negeri Lama' }}</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('mentahan2/img/Logo1.svg') }}">
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      align-items: center;
      background: #eff6ff;
      display: flex;
      height: 100vh;
      justify-content: center;
      margin: 0;
      overflow: hidden;
      width: 100vw;
    }

    .welcome-screen {
      aspect-ratio: 1365 / 768;
      height: min(30vh, 16.879vw);
      max-width: 100vw;
      position: relative;
      width: min(30vw, 53.32vh);
    }

    .welcome-art {
      display: block;
      height: 100%;
      object-fit: contain;
      width: 100%;
    }

    .welcome-mobile-copy {
      display: none;
    }

    .screen-reader-only {
      clip: rect(0, 0, 0, 0);
      clip-path: inset(50%);
      height: 1px;
      overflow: hidden;
      position: absolute;
      white-space: nowrap;
      width: 1px;
    }

    @media (max-aspect-ratio: 4 / 5) {
      body {
        height: 100dvh;
        min-height: 480px;
        overflow-y: auto;
      }

      .welcome-screen {
        aspect-ratio: auto;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
        height: auto;
        justify-content: center;
        min-height: 100dvh;
        padding: 1.25rem;
        width: 100%;
      }

      .welcome-art {
        height: auto;
        max-height: 36vh;
        object-fit: contain;
      }

      .welcome-mobile-copy {
        color: #17356f;
        display: block;
        margin: 0;
        text-align: center;
      }

      .welcome-mobile-copy h1 {
        font-size: clamp(1.5rem, 7vw, 2rem);
        margin: 0.35rem 0;
      }

      .welcome-mobile-copy p {
        margin: 0;
      }
    }
  </style>
</head>
<body>
  <main class="welcome-screen" id="welcome-screen">
    <img
      class="welcome-art"
      id="welcome-art"
      src="{{ asset('mentahan2/img/welcome-loading.png') }}?v={{ @filemtime(public_path('mentahan2/img/welcome-loading.png')) ?: time() }}"
      data-ready-image="{{ asset('mentahan2/img/welcome-ready.png') }}?v={{ @filemtime(public_path('mentahan2/img/welcome-ready.png')) ?: time() }}"
      alt="Ilustrasi proses memuat aplikasi sekolah"
    >
    <div class="welcome-mobile-copy" aria-live="polite">
      <p>Portal {{ $roleLabel }}</p>
      <h1 id="welcome-mobile-title">Memuat aplikasi...</h1>
      <p id="welcome-mobile-description">Mohon tunggu, aplikasi sedang dimuat.</p>
    </div>
    <form id="welcome-continue" action="{{ route('welcome.continue') }}" method="POST" hidden>
      @csrf
    </form>
    <p class="screen-reader-only" id="welcome-status" role="status" aria-live="polite">
      Memuat beranda {{ $roleLabel }} untuk {{ $user->name }}.
    </p>
  </main>

  <script>
    (function () {
      var art = document.getElementById('welcome-art');
      var continueForm = document.getElementById('welcome-continue');
      var status = document.getElementById('welcome-status');
      var mobileTitle = document.getElementById('welcome-mobile-title');
      var mobileDescription = document.getElementById('welcome-mobile-description');
      var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      var delay = reducedMotion ? 0 : 1600;
      var celebrationDelay = reducedMotion ? 0 : 1200;

      window.setTimeout(function () {
        var readyArt = new Image();

        readyArt.onload = function () {
          art.src = readyArt.src;
          art.alt = 'Ilustrasi proses memuat selesai, selamat datang di aplikasi sekolah';
          mobileTitle.textContent = 'Loading Selesai!';
          mobileDescription.textContent = 'Selamat datang, ' + @json($user->name) + '. Beranda ' + @json($roleLabel) + ' siap digunakan.';
          status.textContent = 'Beranda ' + @json($roleLabel) + ' siap. Anda akan dialihkan secara otomatis.';

          window.setTimeout(function () {
            continueForm.submit();
          }, celebrationDelay);
        };
        readyArt.onerror = function () {
          continueForm.submit();
        };
        readyArt.src = art.dataset.readyImage;
      }, delay);
    })();
  </script>
</body>
</html>
