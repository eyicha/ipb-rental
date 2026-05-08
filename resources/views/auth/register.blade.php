@extends('layouts.guest')
@section('title', 'Buat Akun')

@push('styles')
<style>
/* Override guest layout so this page is truly full-screen */
body { background: #F5EFEB !important; }

.reg-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 120px 24px 60px;
}

.reg-box {
  width: 100%;
  max-width: 560px;
}


/* Heading */
.reg-heading {
  font-family: var(--font-display);
  font-size: clamp(40px, 6vw, 60px);
  font-weight: 600;
  color: var(--primary-dark);
  line-height: 1.1;
  letter-spacing: -0.02em;
  margin-bottom: 8px;
}
.reg-sub {
  font-family: var(--font-body);
  font-size: 15px;
  color: var(--azure-accent);
  opacity: 0.8;
  margin-bottom: 44px;
}

/* Field groups */
.reg-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
}
@media (max-width: 540px) { .reg-row { grid-template-columns: 1fr; } }

.reg-field {
  margin-bottom: 20px;
}
.reg-label {
  font-family: var(--font-body);
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  color: var(--azure-accent);
  margin-bottom: 10px;
  display: block;
}
.reg-input {
  width: 100%;
  background: rgba(255,255,255,0.75);
  border: 1px solid rgba(86,124,141,0.15);
  border-radius: 14px;
  padding: 16px 20px;
  font-family: var(--font-body);
  font-size: 15px;
  color: var(--primary-dark);
  outline: none;
  transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
  -webkit-appearance: none;
}
.reg-input::placeholder {
  color: rgba(86,124,141,0.45);
}
.reg-input:focus {
  border-color: rgba(46,65,86,0.4);
  background: #fff;
  box-shadow: 0 0 0 4px rgba(86,124,141,0.08);
}
.reg-input.is-invalid {
  border-color: rgba(220,53,69,0.5);
  background: rgba(255,240,240,0.6);
}
.reg-error {
  font-family: var(--font-body);
  font-size: 12px;
  color: #dc3545;
  margin-top: 6px;
}

/* Password wrapper with toggle */
.reg-pw-wrap {
  position: relative;
}
.reg-pw-toggle {
  position: absolute;
  right: 18px;
  top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  cursor: pointer;
  color: rgba(86,124,141,0.5);
  font-size: 18px;
  padding: 0;
  display: flex;
  transition: color 0.2s;
}
.reg-pw-toggle:hover { color: var(--azure-accent); }

/* Submit */
.reg-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  width: 100%;
  padding: 18px 32px;
  background: var(--primary-dark);
  color: #fff;
  border: none;
  border-radius: 14px;
  font-family: var(--font-body);
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  margin-top: 8px;
  transition: background 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
  letter-spacing: 0.01em;
}
.reg-btn:hover {
  background: #1e2d3d;
  transform: translateY(-1px);
  box-shadow: 0 8px 24px rgba(46,65,86,0.2);
}
.reg-btn:active { transform: translateY(0); }

/* Login link */
.reg-login-link {
  text-align: center;
  margin-top: 28px;
  font-family: var(--font-body);
  font-size: 14px;
  color: var(--azure-accent);
  opacity: 0.8;
}
.reg-login-link a {
  color: var(--primary-dark);
  font-weight: 600;
  text-decoration: none;
  border-bottom: 1px solid rgba(46,65,86,0.2);
  transition: border-color 0.2s;
}
.reg-login-link a:hover { border-color: var(--primary-dark); }

/* Decorative watermark */
.reg-watermark {
  position: fixed;
  bottom: -60px;
  right: -60px;
  font-family: var(--font-display);
  font-size: 260px;
  font-weight: 800;
  color: rgba(46,65,86,0.03);
  pointer-events: none;
  line-height: 1;
  user-select: none;
  z-index: 0;
}
</style>
@endpush

@section('content')
<div class="reg-watermark">R</div>

<div class="reg-page">
  <div class="reg-box">



    {{-- Heading --}}
    <h1 class="reg-heading">Buat Akun.</h1>
    <p class="reg-sub">Daftar sebagai mahasiswa kampus terverifikasi.</p>

    @if($errors->any())
      <div style="background:rgba(220,53,69,0.06); border:1px solid rgba(220,53,69,0.2); border-radius:12px; padding:14px 18px; margin-bottom:24px; font-family:var(--font-body); font-size:14px; color:#c0392b;">
        @foreach($errors->all() as $e) <div>· {{ $e }}</div> @endforeach
      </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
      @csrf

      {{-- Name + NIM --}}
      <div class="reg-row">
        <div class="reg-field">
          <label class="reg-label">Nama Lengkap</label>
          <input type="text" name="name" class="reg-input @error('name') is-invalid @enderror"
            placeholder="Nama sesuai KTM" value="{{ old('name') }}" required autofocus>
          @error('name')<div class="reg-error">{{ $message }}</div>@enderror
        </div>
        <div class="reg-field">
          <label class="reg-label">NIM</label>
          <input type="text" name="nim" class="reg-input @error('nim') is-invalid @enderror"
            placeholder="G1401211001" value="{{ old('nim') }}">
          @error('nim')<div class="reg-error">{{ $message }}</div>@enderror
        </div>
      </div>

      {{-- Email --}}
      <div class="reg-field">
        <label class="reg-label">Email</label>
        <input type="email" name="email" class="reg-input @error('email') is-invalid @enderror"
          placeholder="afiyah@apps.ipb.ac.id" value="{{ old('email') }}" required>
        @error('email')<div class="reg-error">{{ $message }}</div>@enderror
      </div>

      {{-- WhatsApp --}}
      <div class="reg-field">
        <label class="reg-label">WhatsApp</label>
        <input type="text" name="whatsapp" class="reg-input @error('whatsapp') is-invalid @enderror"
          placeholder="08xxxxxxxxxx" value="{{ old('whatsapp') }}">
        @error('whatsapp')<div class="reg-error">{{ $message }}</div>@enderror
      </div>

      {{-- Password + Confirm --}}
      <div class="reg-row">
        <div class="reg-field">
          <label class="reg-label">Password</label>
          <div class="reg-pw-wrap">
            <input type="password" name="password" id="reg_pw"
              class="reg-input @error('password') is-invalid @enderror"
              placeholder="Min. 8 karakter" required style="padding-right:48px;">
            <button type="button" class="reg-pw-toggle" onclick="togglePw('reg_pw',this)" tabindex="-1">
              <i class="mdi mdi-eye-outline" id="reg_pw_icon"></i>
            </button>
          </div>
          @error('password')<div class="reg-error">{{ $message }}</div>@enderror
        </div>
        <div class="reg-field">
          <label class="reg-label">Konfirmasi Password</label>
          <div class="reg-pw-wrap">
            <input type="password" name="password_confirmation" id="reg_pw2"
              class="reg-input"
              placeholder="Ulangi password" required style="padding-right:48px;">
            <button type="button" class="reg-pw-toggle" onclick="togglePw('reg_pw2',this)" tabindex="-1">
              <i class="mdi mdi-eye-outline"></i>
            </button>
          </div>
        </div>
      </div>

      <button type="submit" class="reg-btn">
        Buat Akun <i class="mdi mdi-arrow-right"></i>
      </button>
    </form>

    <div class="reg-login-link">
      Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
    </div>

  </div>
</div>
@endsection

@push('scripts')
<script>
function togglePw(id, btn) {
  const inp = document.getElementById(id);
  const ico = btn.querySelector('i');
  if (inp.type === 'password') {
    inp.type = 'text';
    ico.className = 'mdi mdi-eye-off-outline';
  } else {
    inp.type = 'password';
    ico.className = 'mdi mdi-eye-outline';
  }
}
</script>
@endpush
