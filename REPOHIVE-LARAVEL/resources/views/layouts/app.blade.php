<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', '{Rename} Apps')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    @stack('styles')
</head>
<body>

@yield('content')

<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const hasError = document.querySelector('.error, .field-error');
  if (hasError) {
    const card = document.querySelector('.card');
    if (card) {
      card.style.animation = 'shake 0.5s ease-in-out';
      card.addEventListener('animationend', function () {
        card.style.animation = '';
      }, { once: true });
    }
  }
});
</script>

@php
  $jfSecret  = 'MDE5ZTJmMDJlYzY5N2EwNDg3MGEwMWEzZTczMmZmNzBjYzc2';
  $jfUserId  = session('verified_user') ?? '';
  $jfHash    = $jfUserId ? hash_hmac('sha256', $jfUserId, $jfSecret) : '';
  $jfName    = session('user_name') ?? 'Mia';
  $jfEmail   = session('verified_user') ?? '';
@endphp

@if($jfUserId)
<script>
  window._jfAgentIdentifiedUser = {
    metadata: {
      name: @json($jfName),
      email: @json($jfEmail)
    },
    userID: @json($jfUserId),
    userHash: @json($jfHash)
  };
</script>
@endif

<script src='https://cdn.jotfor.ms/agent/embedjs/019e2ef4bedc77d2bbb6217681a9e6d7f416/embed.js?autoOpenChatIn=0'></script>
</body>
</html>
