<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" sizes="64x64" href="/favicon.png">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="icon" href="/favicon.ico">

    <title>Costurart — Cortinas, persianas e decoração sob medida</title>
    <meta name="description" content="Cortinas, persianas, tecidos e acessórios feitos sob medida para o seu espaço. Solicite seu orçamento pelo WhatsApp.">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Costurart">
    <meta property="og:title" content="Costurart — Cortinas, persianas e decoração sob medida">
    <meta property="og:description" content="Cortinas, persianas, tecidos e acessórios feitos sob medida para o seu espaço. Solicite seu orçamento pelo WhatsApp.">
    <meta property="og:image" content="{{ url('/images/hero-banner.webp') }}">
    <meta name="twitter:card" content="summary_large_image">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>

<body class="antialiased">
    <div id="loader-inicial" aria-hidden="true">
        <div class="loader-spinner"></div>
        <p class="loader-nome">Costurart</p>
    </div>

    @inertia
</body>

</html>
