<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Primary Meta Tags -->
    <meta name="title" content="{{ config('app.name', 'OneCBC') }}">
    <meta name="description"
        content="The centralized digital workplace for PhilRice CBC. Access apps, tools, and resources in one unified platform.">
    <meta name="theme-color" content="#4f46e5">
    <meta name="author" content="PhilRice CBC">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:title" content="{{ config('app.name', 'OneCBC') }}">
    <meta property="og:description"
        content="The centralized digital workplace for DA-Crop Biotecnology Center. Access apps, tools, and resources in one unified platform.">
    <meta property="og:image" content="{{ asset('imgs/philrice-cbc-compound.jpg') }}">
    <meta property="og:image:secure_url" content="{{ secure_asset('imgs/philrice-cbc-compound.jpg') }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:alt" content="PhilRice CBC compound aerial view">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ request()->url() }}">
    <meta name="twitter:title" content="{{ config('app.name', 'OneCBC') }}">
    <meta name="twitter:description"
        content="The centralized digital workplace for PhilRice CBC. Access apps, tools, and resources in one unified platform.">
    <meta name="twitter:image" content="{{ asset('imgs/landing-page.png') }}">

    <title inertia>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script>
        window.__CBC_REALTIME__ = @json(config('realtime'));
    </script>
    <script src="{{ config('services.sproutai.host') }}/embed.js?v=3" data-site-id="onecbc"
        data-token="{{ config('services.sproutai.llm_api_key') }}" data-position="bottom-right" defer></script>
    @routes
    @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
    @inertiaHead
</head>

<body class="font-sans antialiased">
    @inertia

</body>

</html>

<style>
    @keyframes fall {
        to {
            transform: translateY(100vh);
            /* Move to bottom */
            opacity: 0;
        }
    }

    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    @keyframes rotateGradient {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    :root {
        --gradient-start: #42C2FF;
        --gradient-end: #EC8305;
    }

    .dark {
        --gradient-start: #0F172A;
        --gradient-end: #334155;
    }

    .bg-gradient-radial {
        background: radial-gradient(circle, var(--gradient-start), var(--gradient-end));
        background-size: 200% 200%;
        position: absolute;
        width: 300%;
        height: 300%;
        min-width: 3000px;
        top: -90%;
        left: -100%;
        animation: rotateGradient 10s linear infinite;
    }

    /* Fix for chatbot overlapping modals */
    iframe[src*="sproutai"], 
    iframe[id*="sprout"],
    div[id*="sprout"] {
        z-index: 40 !important;
    }
</style>


<style>
    #falling-logos {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
        pointer-events: none;
        /* Prevent interaction */
    }

    .falling-logo {
        position: absolute;
        top: -50px;
        /* Start slightly above viewport */
        animation: fall linear infinite;
    }
</style>
