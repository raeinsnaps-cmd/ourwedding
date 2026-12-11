@php
    extract(\App\Support\WeddingHelper::prepareTemplateVars(get_defined_vars()));
@endphp

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $coupleTitle }} — Undangan Pernikahan Digital</title>
<meta name="description" content="{{ $ogDesc }}">
<meta property="og:type" content="website">
<meta property="og:title" content="Undangan Pernikahan {{ $coupleTitle }}">
<meta property="og:description" content="{{ $ogDesc }}">
<meta property="og:image" content="{{ $coverImgUrl }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta name="twitter:card" content="summary_large_image">

{{-- Google Fonts: Editorial Serif, Modern Serif, Sans & Aksara Jawa --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,500;0,6..96,700;1,6..96,500&family=Cinzel:wght@500;600;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Noto+Sans+Javanese:wght@400;600&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

{{-- Tailwind CSS, AOS (Animate On Scroll), GSAP & SweetAlert2 --}}
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    @keyframes pageFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    :root {
        --tpl-primary: {{ $primaryColor }};
        --tpl-secondary: {{ $secondaryColor }};
        --tpl-accent: {{ $accentColor }};
        --tpl-bg: {{ $bgColor }};
        --tpl-text: {{ $textColor }};
        --tpl-heading-font: '{{ $headingFont }}', 'Playfair Display', Georgia, serif;
        --tpl-body-font: '{{ $bodyFont }}', 'Plus Jakarta Sans', system-ui, sans-serif;
    }
    html { scroll-behavior: smooth; }
    body.tpl-body {
        animation: pageFadeIn 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        background-color: var(--tpl-bg);
        color: var(--tpl-text);
        font-family: var(--tpl-body-font);
        overflow-x: hidden;
    }
    .tpl-heading { font-family: var(--tpl-heading-font); }
    .tpl-primary-bg { background-color: var(--tpl-primary); }
    .tpl-primary-text { color: var(--tpl-primary); }
    .tpl-secondary-text { color: var(--tpl-secondary); }
    .tpl-secondary-border { border-color: var(--tpl-secondary); }
    .tpl-btn-primary {
        background-color: var(--tpl-primary);
        color: #FAF7F2;
        transition: all .28s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .tpl-btn-primary:hover {
        filter: brightness(0.92);
        transform: translateY(-2px);
    }
    .cover-lock { overflow: hidden; height: 100vh; }

    /* Luxury Floating & Shimmer Micro-Interactions */
    @keyframes floatSlow {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-8px); }
    }
    .animate-float-slow { animation: floatSlow 4.2s ease-in-out infinite; }

    @keyframes vinylSpin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .vinyl-spinning { animation: vinylSpin 5s linear infinite; }
    .vinyl-paused { animation: vinylSpin 5s linear infinite; animation-play-state: paused; }

    .btn-shimmer {
        position: relative;
        overflow: hidden;
    }
    .btn-shimmer::after {
        content: "";
        position: absolute;
        top: -50%;
        left: -120%;
        width: 75%;
        height: 200%;
        background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.45), transparent);
        transform: skewX(-22deg);
        animation: shimmerSweep 3.4s ease-in-out infinite;
        pointer-events: none;
    }
    @keyframes shimmerSweep {
        0% { left: -120%; }
        45%, 100% { left: 160%; }
    }

    /* Falling Petals / Gold Particles Layer */
    #luxury-particles-layer {
        position: fixed;
        inset: 0;
        pointer-events: none;
        z-index: 45;
        overflow: hidden;
    }
    .luxury-particle {
        position: absolute;
        top: -24px;
        opacity: 0;
        will-change: transform, opacity;
        animation: particleFall linear forwards;
    }
    @keyframes particleFall {
        0% {
            transform: translate3d(0, -10px, 0) rotate(0deg);
            opacity: 0;
        }
        12% { opacity: 0.85; }
        88% { opacity: 0.7; }
        100% {
            transform: translate3d(var(--drift, 40px), 108vh, 0) rotate(var(--spin, 320deg));
            opacity: 0;
        }
    }

    /* Equalizer Bars */
    @keyframes eqBounce {
        0%, 100% { transform: scaleY(0.35); }
        50% { transform: scaleY(1); }
    }
    .eq-bar { transform-origin: bottom; animation: eqBounce 0.75s ease-in-out infinite; }
    .eq-bar:nth-child(2) { animation-delay: 0.18s; }
    .eq-bar:nth-child(3) { animation-delay: 0.36s; }
</style>
