@extends($layout)

@section('title', 'Profil Akun ' . $roleLabel . ' - ' . ($settings['school_name'] ?? 'SD Negeri Negeri Lama'))

@section('content')
<section class="exec-hero">
  <div class="exec-hero-glow exec-hero-glow--gold" aria-hidden="true"></div>
  <div class="exec-hero-glow exec-hero-glow--blue" aria-hidden="true"></div>

  <div class="exec-hero-main">
    <span class="exec-hero-chip">
      <i class="fa-solid fa-user-gear"></i> Pengaturan Akun
    </span>
    <h1>Profil <span>{{ $roleLabel }}</span></h1>
    <p>Kelola identitas akun dan kata sandi untuk menjaga keamanan akses portal.</p>
  </div>
</section>

@if(session('success'))
  <div class="profile-account-alert profile-account-alert--success">
    <i class="fa-solid fa-circle-check"></i>
    <div><strong>{{ session('success') }}</strong></div>
  </div>
@endif

<div class="profile-account-grid">
  <aside class="box-card profile-account-summary">
    <div class="profile-account-avatar">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
    <h2>{{ $user->name }}</h2>
    <p><i class="fa-solid fa-user-shield"></i> {{ $roleLabel }}</p>
    <div class="profile-account-details">
      <span><i class="fa-solid fa-id-card"></i> {{ $user->nip ?: 'NIP belum diisi' }}</span>
      <span><i class="fa-solid fa-envelope"></i> {{ $user->email }}</span>
    </div>
  </aside>

  <div class="box-card profile-account-form">
    <div class="box-card-header">
      <div class="box-card-title">
        <span class="title-icon title-icon--blue"><i class="fa-solid fa-id-card-clip"></i></span>
        Informasi Akun
      </div>
    </div>

    <form action="{{ route($updateRoute) }}" method="POST">
      @csrf
      @method('PUT')

      @if($errors->any())
        <div class="profile-account-alert profile-account-alert--error">
          <i class="fa-solid fa-circle-exclamation"></i>
          <div>
            <strong>Perubahan belum disimpan.</strong>
            <ul>
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      @endif

      <div class="profile-account-fields">
        <div class="profile-account-field">
          <label for="name">Nama Lengkap <span>*</span></label>
          <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="255" autocomplete="name">
        </div>

        <div class="profile-account-field">
          <label for="nip">NIP</label>
          <input id="nip" name="nip" type="text" value="{{ old('nip', $user->nip) }}" maxlength="50" autocomplete="off">
          <small>Gunakan NIP yang terdaftar pada akun Anda.</small>
        </div>

        <div class="profile-account-field profile-account-field--full">
          <label for="email">Alamat Email <span>*</span></label>
          <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="255" autocomplete="email">
        </div>
      </div>

      <div class="profile-account-divider">
        <span>Ubah Kata Sandi</span>
        <small>Kosongkan jika tidak ingin mengganti kata sandi.</small>
      </div>

      <div class="profile-account-fields">
        <div class="profile-account-field profile-account-field--full">
          <label for="current_password">Kata Sandi Saat Ini</label>
          <input id="current_password" name="current_password" type="password" autocomplete="current-password">
        </div>

        <div class="profile-account-field">
          <label for="password">Kata Sandi Baru</label>
          <input id="password" name="password" type="password" autocomplete="new-password">
          <small>Minimal 8 karakter dan gunakan kombinasi yang kuat.</small>
        </div>

        <div class="profile-account-field">
          <label for="password_confirmation">Konfirmasi Kata Sandi Baru</label>
          <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
        </div>
      </div>

      <div class="profile-account-actions">
        <a href="{{ route($dashboardRoute) }}" class="profile-account-button profile-account-button--secondary">
          Batal
        </a>
        <button type="submit" class="profile-account-button profile-account-button--primary">
          <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
