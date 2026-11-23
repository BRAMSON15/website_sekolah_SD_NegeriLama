@extends('layouts.app')

@section('title', 'Ruang Belajar Siswa - ' . ($settings['school_name'] ?? 'SD Negeri Lama'))

@section('styles')
<style>
  /* ============================================================== */
  /* RUANG BELAJAR SISWA - RESPONSIVE STYLESHEET                    */
  /* Adaptasi khusus Desktop, Tablet, & Mobile Device Simulator     */
  /* ============================================================== */

  .student-hero {
    position: relative;
    padding: 85px 6% 115px;
    background-image: url('{{ asset('mentahan2/img/image1.png') }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    display: flex;
    flex-direction: column;
    justify-content: center;
    overflow: hidden;
  }

  .student-hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(105deg, rgba(11, 23, 44, 0.82) 0%, rgba(16, 37, 74, 0.72) 55%, rgba(11, 23, 44, 0.62) 100%);
    pointer-events: none;
    z-index: 1;
  }

  .student-hero-content {
    position: relative;
    z-index: 2;
    max-width: 860px;
    width: 100%;
  }

  .student-hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.18);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    color: #ffffff;
    padding: 6px 18px;
    border-radius: 30px;
    font-size: 0.85rem;
    font-weight: 700;
    margin-bottom: 18px;
    border: 1px solid rgba(255, 255, 255, 0.28);
  }

  .student-hero-title {
    font-size: clamp(1.8rem, 4.5vw, 2.9rem);
    line-height: 1.25;
    font-weight: 800;
    color: #ffffff;
    margin: 0 0 16px 0;
    letter-spacing: -0.5px;
    text-shadow: 0 2px 8px rgba(15, 23, 42, 0.55);
    word-break: break-word;
  }

  .student-hero-desc {
    font-size: clamp(0.92rem, 1.8vw, 1.05rem);
    color: #f1f5f9;
    margin: 0;
    max-width: 720px;
    text-shadow: 0 2px 6px rgba(15, 23, 42, 0.55);
    line-height: 1.65;
  }

  /* Quick Stats Bar */
  .student-stats-section {
    margin-top: -55px;
    padding: 0 6%;
    position: relative;
    z-index: 10;
  }

  .student-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
  }

  .student-stat-card {
    background: #ffffff;
    padding: 20px 22px;
    border-radius: 16px;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
    border: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 16px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }

  .student-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 22px rgba(15, 23, 42, 0.1);
  }

  .student-stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    flex-shrink: 0;
  }

  .student-stat-info h3 {
    font-size: 1.2rem;
    font-weight: 800;
    margin: 0 0 2px 0;
    color: var(--dark);
    line-height: 1.2;
  }

  .student-stat-info p {
    font-size: 0.82rem;
    color: var(--muted);
    margin: 0;
    line-height: 1.3;
  }

  /* Media Section Header & Filters */
  .student-media-section {
    padding: 70px 6% 60px;
    background: #ffffff;
    border-top: 1px solid var(--border);
    margin-top: 40px;
  }

  .student-media-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 26px;
    flex-wrap: wrap;
    gap: 20px;
  }

  .student-media-header-left {
    flex: 1;
    min-width: 280px;
  }

  .student-media-eyebrow {
    color: var(--primary);
    font-weight: 700;
    font-size: 0.9rem;
    display: block;
    margin-bottom: 6px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
  }

  .student-media-title {
    font-size: clamp(1.6rem, 3.5vw, 2.2rem);
    font-weight: 800;
    color: var(--dark);
    margin: 0 0 8px 0;
    line-height: 1.25;
  }

  .student-media-subtitle {
    color: var(--muted);
    font-size: 0.95rem;
    margin: 0;
    max-width: 620px;
    line-height: 1.6;
  }

  .student-tab-pills {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
  }

  .student-tab-pill {
    padding: 9px 18px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 0.88rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s ease;
    white-space: nowrap;
  }

  /* Filter / Search Form Bar */
  .student-filter-box {
    background: var(--light-bg);
    padding: 16px 20px;
    border-radius: 14px;
    margin-bottom: 32px;
    border: 1px solid var(--border);
  }

  .student-filter-form {
    display: flex;
    gap: 12px;
    align-items: center;
    flex-wrap: wrap;
  }

  .student-class-badge {
    padding: 10px 16px;
    border: 1px solid var(--border);
    border-radius: 10px;
    background: #ffffff;
    color: var(--dark);
    font-size: 0.88rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
    box-shadow: 0 1px 3px rgba(0,0,0,0.03);
  }

  .student-search-wrap {
    position: relative;
    flex: 1;
    min-width: 220px;
  }

  .student-search-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 0.9rem;
    pointer-events: none;
  }

  .student-search-input {
    width: 100%;
    box-sizing: border-box;
    padding: 11px 14px 11px 38px;
    border: 1px solid var(--border);
    border-radius: 10px;
    font-size: 0.9rem;
    outline: none;
    background: #ffffff;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
  }

  .student-search-input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
  }

  .student-form-actions-row {
    display: inline-flex;
    gap: 8px;
    align-items: center;
  }

  .student-btn-submit {
    background: var(--primary);
    color: #ffffff;
    border: none;
    padding: 11px 22px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 0.9rem;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: background 0.2s ease, transform 0.15s ease;
    white-space: nowrap;
  }

  .student-btn-submit:hover {
    background: #1d4ed8;
    transform: translateY(-1px);
  }

  .student-btn-reset {
    background: #ffffff;
    color: #64748b;
    border: 1px solid var(--border);
    padding: 11px 18px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.88rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    white-space: nowrap;
    transition: all 0.2s ease;
  }

  .student-btn-reset:hover {
    background: #f1f5f9;
    color: #1e293b;
  }

  /* Showcase Cards Grid */
  .student-cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 22px;
  }

  /* ============================================================== */
  /* RESPONSIVE BREAKPOINTS (Mobile Simulator & Smart Devices)      */
  /* ============================================================== */

  @media (max-width: 1024px) {
    .student-stats-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 14px;
    }
  }

  @media (max-width: 768px) {
    /* Hero adaptation: Full width without awkward 2-column wrapping */
    .student-hero {
      padding: 60px 5% 85px;
      text-align: left;
    }
    .student-hero-content {
      max-width: 100%;
    }
    .student-hero-title {
      font-size: 1.85rem;
      line-height: 1.3;
      margin-bottom: 12px;
    }
    .student-hero-desc {
      font-size: 0.92rem;
      line-height: 1.6;
    }
    .student-hero-badge {
      font-size: 0.78rem;
      padding: 5px 14px;
      margin-bottom: 14px;
    }

    /* Stats adaptation */
    .student-stats-section {
      margin-top: -45px;
      padding: 0 5%;
    }
    .student-stats-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 10px;
    }
    .student-stat-card {
      padding: 14px 15px;
      border-radius: 14px;
      gap: 12px;
    }
    .student-stat-icon {
      width: 42px;
      height: 42px;
      font-size: 1.15rem;
      border-radius: 10px;
    }
    .student-stat-info h3 {
      font-size: 1.05rem;
    }
    .student-stat-info p {
      font-size: 0.75rem;
    }

    /* Media section */
    .student-media-section {
      padding: 48px 5% 45px;
      margin-top: 25px;
    }
    .student-media-header {
      margin-bottom: 20px;
      gap: 16px;
    }
    .student-media-title {
      font-size: 1.55rem;
    }
    .student-media-subtitle {
      font-size: 0.88rem;
    }

    /* Tab pills: smooth horizontal touch-scrollable bar */
    .student-tab-pills {
      width: 100%;
      overflow-x: auto;
      flex-wrap: nowrap;
      -webkit-overflow-scrolling: touch;
      padding-bottom: 6px;
      scrollbar-width: none;
    }
    .student-tab-pills::-webkit-scrollbar {
      display: none;
    }
    .student-tab-pill {
      flex-shrink: 0;
      font-size: 0.82rem;
      padding: 8px 14px;
    }

    /* Mobile Filter / Search Form Adaptation */
    .student-filter-box {
      padding: 14px 16px;
      border-radius: 12px;
      margin-bottom: 24px;
    }
    .student-filter-form {
      flex-direction: column;
      align-items: stretch;
      gap: 10px;
    }
    .student-class-badge {
      width: 100%;
      box-sizing: border-box;
      justify-content: center;
      font-size: 0.85rem;
      padding: 9px 12px;
    }
    .student-search-wrap {
      width: 100%;
      min-width: 100%;
    }
    .student-search-input {
      font-size: 0.88rem;
      padding: 10px 14px 10px 36px;
    }
    .student-form-actions-row {
      display: flex;
      gap: 8px;
      width: 100%;
    }
    .student-btn-submit {
      flex: 1;
      padding: 11px 16px;
      font-size: 0.88rem;
    }
    .student-btn-reset {
      flex: 1;
      padding: 11px 16px;
      font-size: 0.85rem;
    }

    /* Showcase grid mobile */
    .student-cards-grid {
      grid-template-columns: 1fr;
      gap: 16px;
    }

    /* Video Modal mobile */
    #modalStudentVideo {
      padding: 12px !important;
    }
  }

  @media (max-width: 480px) {
    .student-stats-grid {
      grid-template-columns: 1fr;
      gap: 10px;
    }
    .student-hero-title {
      font-size: 1.6rem;
    }
    .student-form-actions-row {
      flex-direction: column;
    }
    .student-btn-submit,
    .student-btn-reset {
      width: 100%;
    }
  }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="student-hero">
  <!-- Dark Dimming Overlay -->
  <div class="student-hero-overlay"></div>

  <div class="student-hero-content">
    <div class="student-hero-badge">
      <i class="fa-solid fa-graduation-cap" style="color: #60a5fa;"></i> Portal Pembelajaran Siswa Terdaftar
    </div>

    <h1 class="student-hero-title">
      Ruang Belajar Digital <span style="color: #93c5fd;">{{ $settings['school_name'] ?? 'SD Negeri Lama' }}</span>
    </h1>

    <p class="student-hero-desc">
      Selamat datang, <strong>{{ $user->name }}</strong>{{ $studentProfile ? ' (' . $studentProfile->class_name . ' - NISN: ' . $studentProfile->nisn . ')' : '' }}! Akses seluruh video edukasi interaktif dan modul materi ajar digital persembahan bapak/ibu guru untuk kegiatan belajar mandirimu.
    </p>
  </div>
</section>

<!-- Quick Stats / Learning Features Bar -->
<section class="student-stats-section">
  <div class="student-stats-grid">
    
    <div class="student-stat-card">
      <div class="student-stat-icon" style="background: #fee2e2; color: #dc2626;">
        <i class="fa-brands fa-youtube"></i>
      </div>
      <div class="student-stat-info">
        <h3>{{ $totalVideoCount }} Video</h3>
        <p>Materi video interaktif guru</p>
      </div>
    </div>

    <div class="student-stat-card">
      <div class="student-stat-icon" style="background: #e0f2fe; color: #0284c7;">
        <i class="fa-solid fa-file-lines"></i>
      </div>
      <div class="student-stat-info">
        <h3>{{ $totalMaterialCount }} Modul</h3>
        <p>File bahan ajar & dokumen</p>
      </div>
    </div>

    <div class="student-stat-card">
      <div class="student-stat-icon" style="background: #f3e8ff; color: #9333ea;">
        <i class="fa-solid fa-book-open-reader"></i>
      </div>
      <div class="student-stat-info">
        <h3>{{ count($availableSubjects) ?: 6 }} Mapel</h3>
        <p>Kurikulum & silabus aktif</p>
      </div>
    </div>

    <div class="student-stat-card">
      <div class="student-stat-icon" style="background: #dcfce7; color: #16a34a;">
        <i class="fa-solid fa-circle-check"></i>
      </div>
      <div class="student-stat-info">
        <h3>Siswa Aktif</h3>
        <p>Akses portal terverifikasi</p>
      </div>
    </div>

  </div>
</section>

<!-- ============================================================== -->
<!-- VIDEO PEMBELAJARAN & BAHAN AJAR DIGITAL SHOWCASE               -->
<!-- ============================================================== -->
<section id="media-pembelajaran" class="student-media-section">
  
  <div class="student-media-header">
    <div class="student-media-header-left">
      <span class="student-media-eyebrow">
        <i class="fa-solid fa-graduation-cap"></i> MEDIA PEMBELAJARAN DIGITAL SISWA
      </span>
      <h2 class="student-media-title">
        Video Edukasi & Materi Pelajaran
      </h2>
      <p class="student-media-subtitle">
        Materi dan video ini khusus untuk peserta didik terdaftar. Silakan tonton tayangan interaktif atau unduh materi rangkuman untuk belajar mandiri.
      </p>
    </div>

    <!-- Filter Tab Pills -->
    <div class="student-tab-pills">
      <a href="{{ route('siswa.beranda', array_merge(request()->query(), ['tab' => 'all'])) }}" class="student-tab-pill" style="{{ ($tab === 'all' || !$tab) ? 'background: var(--primary); color: #ffffff; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);' : 'background: var(--light-bg); color: var(--dark); border: 1px solid var(--border);' }}">
        <i class="fa-solid fa-shapes"></i> Semua Media ({{ $totalCombinedCount }})
      </a>
      <a href="{{ route('siswa.beranda', array_merge(request()->query(), ['tab' => 'video'])) }}" class="student-tab-pill" style="{{ $tab === 'video' ? 'background: #dc2626; color: #ffffff; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.25);' : 'background: #fee2e2; color: #dc2626; border: 1px solid #fecaca;' }}">
        <i class="fa-brands fa-youtube"></i> Video Edukasi ({{ $totalVideoCount }})
      </a>
      <a href="{{ route('siswa.beranda', array_merge(request()->query(), ['tab' => 'materi'])) }}" class="student-tab-pill" style="{{ $tab === 'materi' ? 'background: #0284c7; color: #ffffff; box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25);' : 'background: #e0f2fe; color: #0284c7; border: 1px solid #bae6fd;' }}">
        <i class="fa-solid fa-file-arrow-down"></i> File Materi ({{ $totalMaterialCount }})
      </a>
    </div>
  </div>

  <!-- Filter & Search Controls Bar -->
  <div class="student-filter-box">
    <form method="GET" action="{{ route('siswa.beranda') }}" class="student-filter-form">
      <input type="hidden" name="tab" value="{{ $tab }}">

      <!-- Class Filter Badge -->
      <div class="student-class-badge">
        <i class="fa-solid fa-school" style="color: var(--primary);"></i>
        <span>{{ $classLevel ? 'Materi ' . $classLevel : 'Tingkat kelas belum terhubung' }}</span>
      </div>

      <!-- Search Input -->
      <div class="student-search-wrap">
        <i class="fa-solid fa-magnifying-glass student-search-icon"></i>
        <input type="text" name="search" value="{{ $search }}" class="student-search-input" placeholder="Cari topik pembelajaran, judul modul, atau mapel...">
      </div>

      <!-- Action Buttons Row -->
      <div class="student-form-actions-row">
        <button type="submit" class="student-btn-submit">
          <i class="fa-solid fa-filter"></i> Terapkan
        </button>

        @if($search)
        <a href="{{ route('siswa.beranda', ['tab' => $tab]) }}" class="student-btn-reset">
          <i class="fa-solid fa-rotate-left"></i> Reset Filter
        </a>
        @endif
      </div>
    </form>
  </div>

  <!-- Showcase Cards Grid -->
  <div class="student-cards-grid">
    
    <!-- Render Videos -->
    @foreach($videos as $video)
    <div style="background: #ffffff; border: 1px solid var(--border); border-radius: 14px; overflow: hidden; box-shadow: var(--shadow-sm); display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='var(--shadow-md)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-sm)';">
      <div>
        <div style="position: relative; aspect-ratio: 16/9; background: #0f172a; overflow: hidden;">
          @if($video->thumbnail_url)
            <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
            <div style="display: none; width: 100%; height: 100%; background: linear-gradient(135deg, {{ $video->is_drive ? '#0369a1, #0284c7' : '#991b1b, #ef4444' }}); align-items: center; justify-content: center; flex-direction: column; color: white;">
              <i class="{{ $video->source_badge['icon'] }}" style="font-size: 2.5rem; margin-bottom: 6px;"></i>
              <span style="font-size: 0.8rem; font-weight: 700;">{{ $video->source_badge['label'] }}</span>
            </div>
          @else
            <div style="width: 100%; height: 100%; background: linear-gradient(135deg, {{ $video->is_drive ? '#0284c7, #38bdf8' : '#dc2626, #f87171' }}); display: flex; align-items: center; justify-content: center; flex-direction: column; color: white;">
              <i class="{{ $video->source_badge['icon'] }}" style="font-size: 2.5rem; margin-bottom: 6px;"></i>
              <span style="font-size: 0.8rem; font-weight: 700;">{{ $video->source_badge['label'] }}</span>
            </div>
          @endif

          <!-- Play button overlay -->
          <div style="position: absolute; inset: 0; background: rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center;">
            <button type="button" onclick="playStudentVideo('{{ addslashes($video->title) }}', '{{ $video->embed_url }}', '{{ $video->subject }}', '{{ $video->class_level }}', '{{ $video->source_badge['label'] }}')" style="width: 48px; height: 48px; border-radius: 50%; background: rgba(255,255,255,0.95); border: none; color: {{ $video->is_drive ? '#0284c7' : '#dc2626' }}; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; cursor: pointer; box-shadow: 0 4px 14px rgba(0,0,0,0.35); transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'" title="Putar Video">
              <i class="fa-solid fa-play" style="margin-left: 2px;"></i>
            </button>
          </div>

          <!-- Platform Badge -->
          <span style="position: absolute; top: 8px; right: 8px; background: {{ $video->is_drive ? 'rgba(2, 132, 199, 0.92)' : 'rgba(220, 38, 38, 0.92)' }}; color: #ffffff; padding: 2px 7px; border-radius: 5px; font-size: 0.7rem; font-weight: 700;">
            <i class="{{ $video->source_badge['icon'] }}"></i> {{ $video->source_badge['label'] }}
          </span>

          <!-- Duration Badge -->
          <span style="position: absolute; bottom: 8px; right: 8px; background: rgba(15, 23, 42, 0.85); color: #ffffff; padding: 2px 6px; border-radius: 4px; font-size: 0.7rem; font-weight: 700;">
            <i class="fa-regular fa-clock" style="font-size: 0.65rem;"></i> {{ $video->duration }}
          </span>
        </div>

        <div style="padding: 16px;">
          <div style="display: flex; gap: 6px; margin-bottom: 6px; flex-wrap: wrap;">
            <span style="background: #e0f2fe; color: #0369a1; padding: 2px 8px; border-radius: 10px; font-size: 0.72rem; font-weight: 700;">
              {{ $video->class_level }}
            </span>
            <span style="background: #f1f5f9; color: #475569; padding: 2px 8px; border-radius: 10px; font-size: 0.72rem; font-weight: 700;">
              {{ $video->subject }}
            </span>
          </div>
          <h4 style="font-size: 0.98rem; font-weight: 700; color: var(--dark); margin: 0 0 6px 0; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.8em;">
            {{ $video->title }}
          </h4>
          <p style="font-size: 0.82rem; color: var(--muted); margin: 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
            {{ $video->description ?: 'Video materi pembelajaran interaktif persembahan bapak/ibu guru.' }}
          </p>
        </div>
      </div>

      <div style="padding: 12px 16px; background: var(--light-bg); border-top: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
        <span style="font-size: 0.75rem; color: var(--muted);">
          <i class="fa-solid fa-chalkboard-user"></i> {{ $video->user ? $video->user->name : 'Guru SD' }}
        </span>
        <button type="button" onclick="playStudentVideo('{{ addslashes($video->title) }}', '{{ $video->embed_url }}', '{{ $video->subject }}', '{{ $video->class_level }}', '{{ $video->source_badge['label'] }}')" style="background: var(--primary); color: #fff; border: none; padding: 6px 12px; font-size: 0.78rem; font-weight: 700; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">
          <i class="fa-solid fa-play" style="font-size: 0.7rem;"></i> Tonton Sekarang
        </button>
      </div>
    </div>
    @endforeach

    <!-- Render Materials -->
    @foreach($materials as $material)
    <div style="background: #ffffff; border: 1px solid var(--border); border-radius: 14px; padding: 20px; box-shadow: var(--shadow-sm); display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='var(--shadow-md)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-sm)';">
      <div>
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
          <div style="width: 44px; height: 44px; border-radius: 10px; background: {{ $material->icon_color }}15; color: {{ $material->icon_color }}; display: flex; align-items: center; justify-content: center; font-size: 1.35rem;">
            <i class="{{ $material->icon }}"></i>
          </div>
          <span style="background: #f1f5f9; color: #475569; padding: 3px 8px; border-radius: 15px; font-size: 0.72rem; font-weight: 700;">
            {{ $material->file_size ?: 'Dokumen Digital' }}
          </span>
        </div>

        <div style="display: flex; gap: 6px; margin-bottom: 6px; flex-wrap: wrap;">
          <span style="background: #e0f2fe; color: #0369a1; padding: 2px 8px; border-radius: 10px; font-size: 0.72rem; font-weight: 700;">
            {{ $material->class_level }}
          </span>
          <span style="background: #f1f5f9; color: #475569; padding: 2px 8px; border-radius: 10px; font-size: 0.72rem; font-weight: 700;">
            {{ $material->subject }}
          </span>
        </div>

        <h4 style="font-size: 0.98rem; font-weight: 700; color: var(--dark); margin: 0 0 6px 0; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.8em;">
          {{ $material->title }}
        </h4>
        <p style="font-size: 0.82rem; color: var(--muted); margin: 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
          {{ $material->description ?: 'Bahan ajar materi mandiri untuk peserta didik.' }}
        </p>
      </div>

      <div style="border-top: 1px solid var(--border); padding-top: 12px; margin-top: 12px; display: flex; align-items: center; justify-content: space-between;">
        <span style="font-size: 0.75rem; color: var(--muted);">
          <i class="fa-solid fa-download"></i> {{ number_format($material->downloads, 0, ',', '.') }}x diunduh
        </span>
        <a href="{{ route('siswa.materi.download', $material->id) }}" style="padding: 6px 12px; font-size: 0.78rem; background: #0284c7; color: #fff; text-decoration: none; border-radius: 6px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
          <i class="fa-solid fa-cloud-arrow-down"></i> Unduh Modul
        </a>
      </div>
    </div>
    @endforeach

  </div>

  @if($videos->isEmpty() && $materials->isEmpty())
  <div style="text-align: center; padding: 45px 20px; background: var(--light-bg); border-radius: 14px; border: 1px dashed var(--border); margin-top: 20px;">
    <i class="fa-solid fa-folder-open" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 12px;"></i>
    <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--dark); margin-bottom: 6px;">Tidak Ada Media Pembelajaran Ditemukan</h3>
    <p style="color: var(--muted); font-size: 0.9rem; margin: 0 0 16px 0;">Coba ganti filter kelas atau kata kunci pencarian Anda.</p>
    <a href="{{ route('siswa.beranda') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 18px; border-radius: 8px; background: var(--primary); color: #fff; text-decoration: none; font-weight: 700; font-size: 0.85rem;">
      <i class="fa-solid fa-rotate-left"></i> Tampilkan Semua
    </a>
  </div>
  @endif
</section>

<!-- ============================================================== -->
<!-- POPUP MODAL PEMUTAR VIDEO EDUKASI SISWA                        -->
<!-- ============================================================== -->
<div id="modalStudentVideo" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.82); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center; padding: 16px;">
  <div style="background: #ffffff; width: 100%; max-width: 820px; border-radius: 18px; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); display: flex; flex-direction: column;">
    
    <!-- Modal Header -->
    <div style="padding: 14px 18px; background: #ffffff; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
      <h3 id="modalStudentVideoTitle" style="font-size: 1rem; font-weight: 800; color: var(--dark); margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 85%;">
        Judul Video Pembelajaran
      </h3>
      <button type="button" onclick="closeStudentVideo()" style="background: transparent; border: none; font-size: 1.25rem; color: #64748b; cursor: pointer; padding: 4px;" title="Tutup">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <!-- Modal Video Player Container (16:9 Aspect Ratio) -->
    <div style="position: relative; width: 100%; aspect-ratio: 16/9; background: #000000;">
      <iframe id="modalStudentVideoIframe" src="" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
    </div>

    <!-- Modal Footer with Meta info -->
    <div style="padding: 12px 18px; background: #f8fafc; border-top: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
      <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
        <span id="modalStudentVideoSubject" style="background: #e0f2fe; color: #0369a1; padding: 3px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 700;">
          Mapel
        </span>
        <span id="modalStudentVideoClass" style="background: #f1f5f9; color: #475569; padding: 3px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 700;">
          Kelas
        </span>
        <span id="modalStudentVideoPlatform" style="font-size: 0.75rem; color: #94a3b8; font-weight: 600;">
          Platform
        </span>
      </div>

      <button type="button" onclick="closeStudentVideo()" style="background: #e2e8f0; color: #334155; border: none; padding: 6px 14px; border-radius: 8px; font-weight: 700; font-size: 0.82rem; cursor: pointer;">
        Tutup Pemutar
      </button>
    </div>
  </div>
</div>

@section('scripts')
  <script src="{{ asset('mentahan2/js/siswa-video.js') }}?v={{ filemtime(public_path('mentahan2/js/siswa-video.js')) ?: time() }}"></script>
@endsection
@endsection
