@extends('layouts.app')

@section('title', 'Sign in with Google - M.I.A Hub')

@section('content')
<div class="center-screen">
  <div class="card" style="max-width: 420px;">

    <div style="text-align: center; margin-bottom: 24px;">
      <img src="{{ asset('assets/Google_Favicon_2025.svg.webp') }}" alt="Google" height="40" style="display: block; margin: 0 auto 16px;">
      <h1 style="font-size: 22px; margin-bottom: 6px;">Sign in</h1>
      <p class="muted" style="margin: 0;">Use your Google Account</p>
    </div>

    @if (session('google_error'))
      <div class="error">{{ session('google_error') }}</div>
    @endif

    <form method="GET" action="{{ route('google.redirect') }}" id="google-form">
      <input type="hidden" name="hint" id="hint-input" value="">

      <label for="google-email">Email or phone</label>
      <input
        id="google-email"
        type="email"
        placeholder="Enter your Gmail address"
        autocomplete="email"
        required
        style="margin-bottom: 6px;">
      <p class="muted" style="font-size: 12px; margin-bottom: 20px;">
        Not your computer? Use a private window to sign in.
      </p>

      <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 8px;">
        <a href="{{ route('otp.otp-email') }}" class="link" style="margin: 0;">Back</a>
        <button type="submit" class="btn primary" style="width: auto; padding: 10px 28px;" onclick="passHint()">Next</button>
      </div>
    </form>

  </div>
</div>
@endsection

@push('scripts')
<script>
function passHint() {
  document.getElementById('hint-input').value = document.getElementById('google-email').value;
}
</script>
@endpush
