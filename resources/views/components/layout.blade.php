@props(['title' => null])
<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#171b34">
    <meta name="description" content="{{ __('Concerts, ateliers, conférences : trouvez une sortie et réservez votre billet.') }}">
    <title>{{ $title ? "$title · EvenXt" : 'EvenXt' }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@400..700&family=Unbounded:wght@600..800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-dvh flex-col">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:z-20 focus:bg-white focus:p-3">{{ __('Aller au contenu') }}</a>
    <header class="bg-white">
        <div class="wrap flex flex-wrap items-center gap-x-7 py-2">
            <a href="{{ route('home') }}" class="flex min-h-12 items-center"><img src="{{ asset('images/logo.webp') }}" alt="EvenXt" width="98" height="40"></a>
            <nav aria-label="{{ __('Navigation principale') }}" class="order-last flex w-full gap-6 overflow-x-auto font-medium whitespace-nowrap lg:order-none lg:w-auto">
                @php
                    $links = [['home', __('Événements')], ['events.calendar', __('Calendrier')]];
                    if (auth()->check()) $links[] = ['tickets.index', __('Mes billets')];
                    if (auth()->user()?->hasAnyRole(['organizer', 'admin'])) $links[] = ['organizer.events.index', __('Organiser')];
                    if (auth()->user()?->hasRole('admin')) $links[] = ['admin.users.index', __('Comptes')];
                @endphp
                @foreach ($links as [$route, $label])
                    <a href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif class="flex min-h-11 items-center border-b-3 border-transparent hover:border-spot aria-[current]:border-spot">{{ $label }}</a>
                @endforeach
            </nav>
            <div class="ms-auto flex items-center gap-1 sm:gap-2">
                @foreach (['fr', 'en'] as $locale)
                    <form method="post" action="{{ route('locale', $locale) }}">@csrf<button lang="{{ $locale }}" aria-pressed="{{ app()->isLocale($locale) ? 'true' : 'false' }}" class="min-h-11 rounded-md px-2 text-sm font-semibold text-mute aria-pressed:text-night aria-pressed:underline aria-pressed:underline-offset-4">{{ strtoupper($locale) }}</button></form>
                @endforeach
                @auth
                    <a href="{{ route('profile.edit') }}" class="ms-2 flex min-h-11 items-center font-semibold hover:underline">{{ Str::before(auth()->user()->name, ' ') }}</a>
                    <form method="post" action="{{ route('logout') }}">@csrf<button class="min-h-11 px-2 text-mute hover:underline">{{ __('Quitter') }}</button></form>
                @else
                    <a href="{{ route('login') }}" class="btn-line ms-2">{{ __('Connexion') }}</a>
                @endauth
            </div>
        </div>
    </header>
    @if (session('status') || session('error'))
        <div class="wrap mt-5"><p role="{{ session('error') ? 'alert' : 'status' }}" class="rounded-lg px-4 py-3 font-medium {{ session('error') ? 'bg-[#fde8e4] text-alert' : 'bg-[#d6f3e0]' }}">{{ session('error') ?? session('status') }}</p></div>
    @endif
    <main id="main" class="flex-1">{{ $slot }}</main>
    <footer class="mt-20 bg-night text-sm text-[#c5cbe3]">
        <div class="wrap flex flex-wrap justify-between gap-x-10 gap-y-3 py-9">
            <p class="max-w-md">{{ __('Projet de démonstration : les événements et les ventes sont fictifs.') }}</p>
            <p><a href="{{ route('contact') }}" class="me-5 font-semibold text-white underline">{{ __('Contact') }}</a>{{ __('Réalisé par') }} <a href="https://github.com/Gasbiachraf" class="font-semibold text-white underline" rel="noopener">Achraf Gasbi</a></p>
        </div>
    </footer>
</body>
</html>
