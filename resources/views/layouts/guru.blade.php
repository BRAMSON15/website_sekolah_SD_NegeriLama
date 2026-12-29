<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Guru - ' . ($settings['school_name'] ?? 'SD Negeri Negeri Lama'))</title>

    <!-- Anti-Flicker Preload Script for Sidebar -->
    <script>
        (function () {
            try {
                var closed = localStorage.getItem('sd_guru_sidebar_closed');
                if (closed === 'true' && window.innerWidth >= 993) {
                    document.documentElement.classList.add('sidebar-closed');
                    if (document.body) {
                        document.body.classList.add('sidebar-closed');
                    }
                }
            } catch (e) {}
        })();
    </script>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('mentahan2/img/Logo1.svg') }}">
    <link rel="alternate icon" type="image/png" href="{{ asset('mentahan2/img/Logo1.png') }}">
    <link rel="shortcut icon" href="{{ asset('mentahan2/img/Logo1.png') }}">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome & Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Tailwind CSS (Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @yield('styles')
</head>

<body>

<div class="dashboard">

    <!-- ================= SIDEBAR ================= -->
    <aside class="sidebar" id="guruSidebar">

        <div class="school-logo">
            <div class="logo-icon">
                <img src="{{ asset('mentahan2/img/Logo1.svg') }}?v={{ @filemtime(public_path('mentahan2/img/Logo1.svg')) ?: time() }}" alt="Logo {{ $settings['school_name'] ?? 'SD Negeri Negeri Lama' }}" onerror="this.onerror=null; this.src='{{ asset('mentahan2/img/Logo1.png') }}';">
            </div>

            <div style="flex: 1; min-width: 0;">
                <h2>{{ $settings['school_name'] ?? 'SD Negeri Negeri Lama' }}</h2>
                <span style="display: block;">Bermutu • Berkarakter • Berprestasi</span>
            </div>

            <button type="button" class="sidebar-close-btn" id="sidebarCloseBtn" aria-label="Tutup Sidebar" title="Tutup Sidebar">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
        </div>

        <nav class="menu">

            <a href="{{ route('guru.dashboard') }}" class="menu-item {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('guru.kelas.index') }}" class="menu-item {{ request()->routeIs('guru.kelas.*') ? 'active' : '' }}">
                <i class="fa-solid fa-users-rectangle"></i>
                <span>Kelas Saya</span>
            </a>

            <a href="{{ route('guru.materi') }}" class="menu-item {{ request()->routeIs('guru.materi*') ? 'active' : '' }}">
                <i class="fa-solid fa-book"></i>
                <span>Materi Pembelajaran</span>
            </a>

            <a href="{{ route('guru.video') }}" class="menu-item {{ request()->routeIs('guru.video*') ? 'active' : '' }}">
                <i class="fa-solid fa-circle-play"></i>
                <span>Video Edukasi</span>
            </a>

            <a href="{{ route('guru.pengumuman') }}" class="menu-item {{ request()->routeIs('guru.pengumuman*') ? 'active' : '' }}">
                <i class="fa-solid fa-bullhorn"></i>
                <span>Pengumuman Sekolah</span>
            </a>

            <a href="{{ route('guru.profile') }}" class="menu-item {{ request()->routeIs('guru.profile') ? 'active' : '' }}">
                <i class="fa-solid fa-user-gear"></i>
                <span>Profil Akun</span>
            </a>

            <!-- <div style="font-size: 10px; font-weight: 700; letter-spacing: 0.8px; color: #8ba9d3; margin: 18px 16px 6px; text-transform: uppercase;">
                WEBSITE SEKOLAH
            </div> -->

            <!-- <a href="{{ route('home') }}" class="menu-item" target="_blank">
                <i class="fa-solid fa-globe"></i>
                <span>Beranda Utama</span>
                <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 11px; margin-left: auto; opacity: 0.7;"></i>
            </a> -->

        </nav>

        <div class="sidebar-quote">
            <p>
                "Mendidik hari ini,<br>
                untuk masa depan<br>
                yang lebih baik."
            </p>

            <div class="books">
                <div></div>
                <div></div>
                <div></div>
            </div>
        </div>

    </aside>

    <!-- Mobile Sidebar Backdrop -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>


    <!-- ================= MAIN ================= -->
    <main class="main">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="topbar-left-wrap">
                <button type="button" class="menu-toggle-btn" id="sidebarToggleBtn" aria-label="Buka/Tutup Sidebar" title="Buka/Tutup Sidebar">
                    <i class="fa-solid fa-bars"></i>
                </button>

                @php
                    $topbarSearchAction = request()->routeIs('guru.kelas.*')
                        ? route('guru.kelas.index')
                        : (request()->routeIs('guru.materi*')
                            ? route('guru.materi')
                            : (request()->routeIs('guru.video*')
                                ? route('guru.video')
                                : route('guru.materi')));
                @endphp
                <form class="search" action="{{ $topbarSearchAction }}" method="GET" role="search">
                    <button type="submit" aria-label="Cari" title="Cari">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari kelas, materi, atau video..." autocomplete="off">
                </form>
            </div>

            <div class="top-right">
                <div class="notification" id="teacherNotification">
                    <button type="button" class="notification-button" id="notificationButton" aria-label="Buka notifikasi" aria-expanded="false" aria-controls="notificationDropdown">
                        <i class="fa-regular fa-bell"></i>
                        @if($teacherNotificationCount > 0)
                            <span id="notificationBadge">{{ $teacherNotificationCount }}</span>
                        @else
                            <span id="notificationBadge" hidden>0</span>
                        @endif
                    </button>

                    <div class="notification-dropdown" id="notificationDropdown" role="dialog" aria-label="Notifikasi">
                        <div class="notification-header">
                            <strong>Notifikasi</strong>
                            @if($teacherNotificationCount > 0)
                                <button type="button" id="markNotificationsRead">Tandai dibaca</button>
                            @endif
                        </div>

                        <div class="notification-list">
                            @forelse($teacherNotifications as $announcement)
                                <a href="{{ route('pengumuman.show', $announcement->slug) }}" class="notification-item" data-notification-id="{{ $announcement->id }}" target="_blank">
                                    <span class="notification-icon">
                                        <i class="fa-solid fa-bullhorn"></i>
                                    </span>
                                    <span class="notification-copy">
                                        <strong>{{ $announcement->title }}</strong>
                                        <small>
                                            {{ $announcement->published_at ? $announcement->published_at->locale('id')->translatedFormat('d M Y') : 'Pengumuman baru' }}
                                        </small>
                                    </span>
                                </a>
                            @empty
                                <div class="notification-empty">
                                    <i class="fa-regular fa-bell-slash"></i>
                                    <span>Belum ada notifikasi</span>
                                </div>
                            @endforelse
                        </div>

                        <a href="{{ route('guru.pengumuman') }}" class="notification-footer">
                            Lihat semua pengumuman
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <a href="{{ route('guru.profile') }}" class="guru-profile" title="Kelola profil akun">
                    <div class="profile-photo">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>

                    <div class="profile-info">
                        <strong>{{ Auth::user()->name }}</strong>
                        <small>{{ Auth::user()->subject ?: 'Guru Pengajar' }}</small>
                    </div>

                    <i class="fa-solid fa-chevron-down"></i>
                </a>

                <a href="#" class="logout-link-btn" onclick="event.preventDefault(); document.getElementById('logout-form-guru').submit();">
                    <i class="fa-solid fa-right-from-bracket"></i> Keluar
                </a>
                <form id="logout-form-guru" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>

            </div>

        </header>


        <!-- CONTENT -->
        <section class="content">
            @yield('content')
        </section>

    </main>

</div>

<!-- Sidebar Toggle Controller Script -->
  <script src="{{ asset('mentahan2/js/sidebar-guru.js') }}?v={{ filemtime(public_path('mentahan2/js/sidebar-guru.js')) ?: time() }}"></script>

<script>
  // Notifikasi pengumuman guru
  (function () {
    var notification = document.getElementById('teacherNotification');
    var button = document.getElementById('notificationButton');
    var dropdown = document.getElementById('notificationDropdown');
    var badge = document.getElementById('notificationBadge');
    var markReadButton = document.getElementById('markNotificationsRead');
    var items = Array.prototype.slice.call(document.querySelectorAll('.notification-item'));
    var storageKey = 'sd_guru_read_notifications';

    function getReadIds() {
      try {
        return JSON.parse(localStorage.getItem(storageKey) || '[]');
      } catch (e) {
        return [];
      }
    }

    function saveReadIds(ids) {
      try {
        localStorage.setItem(storageKey, JSON.stringify(ids));
      } catch (e) {}
    }

    function updateBadge() {
      var readIds = getReadIds();
      var unreadCount = items.filter(function (item) {
        var id = String(item.dataset.notificationId);
        return readIds.indexOf(id) === -1;
      }).length;

      badge.textContent = unreadCount;
      badge.hidden = unreadCount === 0;
    }

    function setOpen(open) {
      notification.classList.toggle('open', open);
      button.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    items.forEach(function (item) {
      var id = String(item.dataset.notificationId);
      if (getReadIds().indexOf(id) !== -1) {
        item.classList.add('read');
      }

      item.addEventListener('click', function () {
        var readIds = getReadIds();
        if (readIds.indexOf(id) === -1) {
          readIds.push(id);
          saveReadIds(readIds);
        }
        item.classList.add('read');
        updateBadge();
      });
    });

    if (markReadButton) {
      markReadButton.addEventListener('click', function () {
        var readIds = items.map(function (item) {
          return String(item.dataset.notificationId);
        });
        saveReadIds(readIds);
        items.forEach(function (item) {
          item.classList.add('read');
        });
        updateBadge();
      });
    }

    button.addEventListener('click', function (event) {
      event.stopPropagation();
      setOpen(!notification.classList.contains('open'));
    });

    dropdown.addEventListener('click', function (event) {
      event.stopPropagation();
    });

    document.addEventListener('click', function () {
      setOpen(false);
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        setOpen(false);
        button.focus();
      }
    });

    updateBadge();
  })();

  // Sembunyikan card download jika dibuka via Electron/desktop app
  (function () {
    var isElectron = (typeof window !== 'undefined' && window.process && window.process.type === 'renderer') ||
                     (navigator.userAgent.indexOf('Electron') !== -1) ||
                     (typeof window !== 'undefined' && window.__NATIVEFIER__);
    if (isElectron) {
      document.querySelectorAll('.gd-desktop-download').forEach(function(el) {
        el.style.display = 'none';
      });
    }
  })();
</script>

@yield('scripts')
</body>
</html>
