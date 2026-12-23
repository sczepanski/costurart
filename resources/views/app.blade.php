<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" sizes="64x64" href="/favicon.png">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="icon" href="/favicon.ico">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead

    @if(request()->routeIs('home'))
        @php
            $appUrl = rtrim((string) config('app.url'), '/');
            $jsonLd = array_filter([
                '@context' => 'https://schema.org',
                '@type' => 'HomeAndConstructionBusiness',
                'name' => 'Costurart',
                'description' => 'Cortinas, persianas, tecidos e acessórios sob medida.',
                'url' => $appUrl,
                'image' => $appUrl.'/images/hero-banner.webp',
                'telephone' => config('services.contact.phone'),
                'email' => config('services.contact.email'),
                'address' => config('services.contact.address')
                    ? ['@type' => 'PostalAddress', 'streetAddress' => config('services.contact.address')]
                    : null,
            ], fn ($valor) => $valor !== null && $valor !== '');
        @endphp
        <script type="application/ld+json">{!! str_replace('</', '<\/', json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) !!}</script>
    @endif
</head>

<body class="antialiased">
    <div id="loader-inicial" aria-hidden="true">
        <div class="loader-spinner"></div>
        <p class="loader-nome">Costurart</p>
    </div>

    @inertia
</body>

</html>
