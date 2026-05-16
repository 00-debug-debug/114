@extends('layouts.app')

@section('title', 'M.I.A Hub')

@section('content')
<div class="bg-animation">
    <div class="network-lines"></div>
    <div class="hexagons"></div>
    <div class="glow-orb"></div>
    <div class="glow-orb"></div>
    <div class="glow-orb"></div>
    <div class="particles" id="particles"></div>
</div>

<div class="hero">
    <div class="hero-badge">𝗠.𝗜.𝗔 𝗛𝘂𝗯</div>
    <h1 class="hero-title">Welcome to Your Universal Assistant</h1>
    <p class="hero-description">
        M.I.A is your powerful AI companion, unifying your verification, mailbox, and advanced AI tools to redefine your productivity.
    </p>

    <div class="cta-container">
        <a href="{{ route('otp.otp-email') }}" class="btn-primary">
            Get Started with M.I.A
        </a>
    </div>
</div>

<div class="footer">
    <div>© 2026 v1.2.0 — Powered by M.I.A Hub</div>
</div>

@endsection

