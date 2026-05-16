@extends('layouts.app')

@section('title', 'OTP Verification - M.I.A Hub')

@section('content')
<div class="center-screen">
  <div class="card">

    <div class="page-intro-logo" style="margin: 0 auto 20px;">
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

    <div class="brand">OTP Verification</div>
    <p class="muted">We've sent a code. Enter it below to verify your identity.</p>
    <p class="muted">Code sent to: <strong>{{ session('otp_target') }}</strong></p>

    @if (session('otp_error'))
      <div class="error">{{ session('otp_error') }}</div>
    @endif

    <form method="POST" action="{{ route('otp.validate.submit') }}" onsubmit="combineOtp(event)">
      @csrf
      <input type="hidden" id="otp_code" name="otp_code" value="">

      <div class="otp-box">
        <input maxlength="1" class="otp" id="otp1" inputmode="numeric">
        <input maxlength="1" class="otp" id="otp2" inputmode="numeric">
        <input maxlength="1" class="otp" id="otp3" inputmode="numeric">
        <input maxlength="1" class="otp" id="otp4" inputmode="numeric">
        <input maxlength="1" class="otp" id="otp5" inputmode="numeric">
        <input maxlength="1" class="otp" id="otp6" inputmode="numeric">
      </div>

      @error('otp_code')
        <p class="field-error">{{ $message }}</p>
      @enderror

      <button class="btn primary" type="submit">Verify OTP</button>
    </form>

    <a class="link" href="{{ route('index') }}">Back</a>
    <p id="message" class="muted center"></p>
  </div>
</div>
@endsection

@push('scripts')
<script>
function combineOtp(e) {
  const inputs = document.querySelectorAll('.otp');
  let code = '';
  inputs.forEach(i => code += i.value);
  document.getElementById('otp_code').value = code;
}

document.querySelectorAll('.otp').forEach((input, index) => {
  input.addEventListener('input', function () {
    if (this.value.length === 1) {
      this.style.borderColor = '#22c55e';
      this.style.boxShadow = '0 0 0 3px rgba(34,197,94,0.2)';
      if (index < 5) document.getElementById('otp' + (index + 2)).focus();
    } else {
      this.style.borderColor = '';
      this.style.boxShadow = '';
    }
  });

  input.addEventListener('keydown', function (e) {
    if (e.key === 'Backspace' && this.value === '' && index > 0) {
      document.getElementById('otp' + index).focus();
    }
  });

  input.addEventListener('paste', function (e) {
    e.preventDefault();
    const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
    const inputs = document.querySelectorAll('.otp');
    pasted.split('').forEach((char, i) => {
      if (inputs[i]) {
        inputs[i].value = char;
        inputs[i].style.borderColor = '#22c55e';
        inputs[i].style.boxShadow = '0 0 0 3px rgba(34,197,94,0.2)';
      }
    });
    const next = inputs[Math.min(pasted.length, 5)];
    if (next) next.focus();
  });
});
</script>
@endpush
