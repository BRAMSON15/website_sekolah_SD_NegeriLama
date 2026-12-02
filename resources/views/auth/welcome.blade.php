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
      height: min(100vh, 56.264vw);
      max-width: 100vw;
      position: relative;
      width: min(100vw, 177.734vh);
    }

    .welcome-art {
      display: block;
      height: 100%;
      object-fit: contain;
      width: 100%;
    }

    .welcome-continue {
      border-radius: 999px;
      height: 12%;
      left: 50%;
      position: absolute;
      top: 82.5%;
      transform: translateX(-50%);
      width: 32%;
    }

    .welcome-start {
      background: transparent;
      border: 0;
      border-radius: inherit;
      cursor: pointer;
      height: 100%;
      opacity: 0;
      padding: 0;
      transform: translateY(10px);
      transition: opacity 350ms ease, transform 350ms ease;
      visibility: hidden;
      width: 100%;
    }

    .welcome-start > [aria-hidden="true"] {
      display: none;
    }

    .welcome-mobile-copy {
      display: none;
    }

    .welcome-screen.is-ready .welcome-start {
      opacity: 1;
      transform: translateY(0);
      visibility: visible;
    }

    .welcome-start:focus-visible {
      outline: 4px solid #0f172a;
      outline-offset: 4px;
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

    @media (prefers-reduced-motion: reduce) {
      .welcome-start {
        transition: none;
      }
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

      .welcome-continue {
        height: 58px;
        left: auto;
        position: relative;
        top: auto;
        transform: none;
        width: 100%;
      }

      .welcome-start {
        background: #0878f9;
        color: #fff;
        font-size: 1rem;
        font-weight: 700;
      }

      .welcome-start > [aria-hidden="true"] {
        display: inline;
      }
    }
  </style>
</head>
<body>
  <main class="welcome-screen" id="welcome-screen">
    <img
      class="welcome-art"
      id="welcome-art"
      src="{{ asset('mentahan2/img/welcome-loading.png') }}"
      data-ready-image="{{ asset('mentahan2/img/welcome-ready.png') }}"
      alt="Ilustrasi proses memuat aplikasi sekolah"
    >
    <div class="welcome-mobile-copy" aria-live="polite">
      <p>Portal {{ $roleLabel }}</p>
      <h1 id="welcome-mobile-title">Memuat aplikasi...</h1>
      <p id="welcome-mobile-description">Mohon tunggu, aplikasi sedang dimuat.</p>
    </div>
    <form class="welcome-continue" action="{{ route('welcome.continue') }}" method="POST">
      @csrf
      <button class="welcome-start" id="welcome-start" type="submit" aria-label="Mulai sekarang, masuk ke beranda {{ $roleLabel }}" aria-hidden="true" disabled>
        <span class="screen-reader-only">Mulai sekarang</span>
        <span aria-hidden="true">Mulai Sekarang &rarr;</span>
      </button>
    </form>
    <p class="screen-reader-only" id="welcome-status" role="status" aria-live="polite">
      Memuat beranda {{ $roleLabel }} untuk {{ $user->name }}.
    </p>
  </main>

  <script>
    (function () {
      var screen = document.getElementById('welcome-screen');
      var art = document.getElementById('welcome-art');
      var start = document.getElementById('welcome-start');
      var status = document.getElementById('welcome-status');
      var mobileTitle = document.getElementById('welcome-mobile-title');
      var mobileDescription = document.getElementById('welcome-mobile-description');
      var delay = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 1600;

      window.setTimeout(function () {
        art.src = art.dataset.readyImage;
        art.alt = 'Ilustrasi proses memuat selesai, selamat datang di aplikasi sekolah';
        screen.classList.add('is-ready');
        start.setAttribute('aria-hidden', 'false');
        start.disabled = false;
        mobileTitle.textContent = 'Loading Selesai!';
        mobileDescription.textContent = 'Selamat datang, ' + @json($user->name) + '. Beranda ' + @json($roleLabel) + ' siap digunakan.';
        status.textContent = 'Beranda ' + @json($roleLabel) + ' siap. Pilih Mulai sekarang untuk melanjutkan.';
      }, delay);
    })();
  </script>
</body>
</html>
