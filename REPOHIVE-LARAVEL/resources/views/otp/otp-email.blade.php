@extends('layouts.app')

@section('title', 'Send OTP - M.I.A Hub')

@section('content')
<div class="center-screen">
  <div class="card">

    <div class="page-intro">
      <div class="page-intro-logo">
        <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" width="28" height="28">
          <path d="M5 28V8L12 17L18 8L24 17L31 8V28" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
          <circle cx="5"  cy="8"  r="1.8" fill="white"/>
          <circle cx="18" cy="8"  r="1.8" fill="white"/>
          <circle cx="31" cy="8"  r="1.8" fill="white"/>
          <circle cx="5"  cy="28" r="1.8" fill="white"/>
          <circle cx="31" cy="28" r="1.8" fill="white"/>
          <line x1="5"  y1="8" x2="5"  y2="28" stroke="white" stroke-width="1" opacity="0.4"/>
          <line x1="31" y1="8" x2="31" y2="28" stroke="white" stroke-width="1" opacity="0.4"/>
        </svg>
      </div>
      <h2>Sign in to your account</h2>
      <p>Choose your preferred method below</p>
    </div>

    <div class="tab-switcher">
      <a href="{{ route('otp.otp-email') }}" class="tab-btn active">Email</a>
      <a href="{{ route('otp.otp-phone') }}" class="tab-btn">Phone</a>
    </div>

    <div class="brand">Email Verification</div>
    <p class="muted">Enter your email address to receive a one-time verification code</p>

    @if (session('email_error'))
      <div class="error">{{ session('email_error') }}</div>
    @endif

    <form method="POST" action="{{ route('otp.email.send') }}">
      @csrf

      <label for="email">Email Address</label>
      <input
        id="email"
        type="email"
        name="email"
        placeholder="example@company.com"
        autocomplete="email"
        value="{{ old('email') }}"
        required>

      @error('email')
        <p class="field-error">{{ $message }}</p>
      @enderror

      <div id="error-message" class="feedback-error"></div>
      <div id="success-message" class="feedback-success"></div>

      <button id="email-btn" class="btn primary inactive" type="submit">Send OTP</button>
    </form>

    <div class="divider">or continue with</div>

    <a href="{{ route('google.redirect') }}" class="btn-google">
      <img src="{{ asset('assets/Google_Favicon_2025.svg.webp') }}" alt="Google" width="20" height="20">
      Continue with Google
    </a>

    <a class="link" href="{{ route('index') }}">Back</a>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
  const emailInput = document.getElementById('email');
  const btn = document.getElementById('email-btn');
  if (!emailInput || !btn) return;

  function isValid(v) { return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()); }

  function shake() {
    const card = document.querySelector('.card');
    if (!card) return;
    card.style.animation = 'shake 0.5s ease-in-out';
    card.addEventListener('animationend', function () { card.style.animation = ''; }, { once: true });
  }

  emailInput.addEventListener('input', function () {
    if (isValid(this.value)) {
      btn.classList.remove('inactive');
    } else {
      btn.classList.add('inactive');
    }
  });

  btn.closest('form').addEventListener('submit', function (e) {
    if (btn.classList.contains('inactive')) {
      e.preventDefault();
      shake();
    }
  });
})();
</script>
@endpush
