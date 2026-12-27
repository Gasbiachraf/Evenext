<x-layout>
    <section class="overflow-x-clip bg-night text-white">
        <div class="wrap grid items-center gap-10 py-12 lg:grid-cols-[1.15fr_1fr] lg:py-0">
            <div class="lg:py-16">
                <h1 class="text-4xl leading-[1.1] sm:text-5xl">{{ __('Votre prochaine sortie tient sur un billet') }}</h1>
                <p class="mt-5 max-w-md text-lg">{{ __('Concerts, ateliers, conférences : trouvez une sortie et réservez votre billet.') }}</p>
                <form action="{{ route('home') }}#events" class="mt-7 flex max-w-lg gap-2">
                    <label for="q" class="sr-only">{{ __('Titre ou ville') }}</label>
                    <input id="q" name="q" type="search" value="{{ $search }}" placeholder="{{ __('Titre ou ville') }}" class="field flex-1 border-white text-night">
                    @if ($category)<input type="hidden" name="category" value="{{ $category->value }}">@endif
                    <button class="btn-spot">{{ __('Chercher') }}</button>
                </form>
            </div>
            @if ($next)
                <div class="relative self-stretch bg-cover bg-center px-5 py-10 sm:px-10 lg:-me-6 lg:grid lg:min-h-[460px] lg:content-end xl:-me-24" style="background-image: url('{{ asset('images/stage.webp') }}')">
                    <p class="mb-3 font-semibold text-white [text-shadow:0_1px_6px_#000]">{{ __('À l’affiche') }}</p>
                    <x-ticket :event="$next" level="h2" class="h-auto -rotate-2 text-night [&_h2]:font-sans" />
                </div>
            @endif
        </div>
    </section>

    <section id="events" class="wrap scroll-mt-4 pt-12" aria-labelledby="events-title">
        <h2 id="events-title" class="text-3xl">{{ $search !== '' ? __('Résultats pour « :search »', ['search' => $search]) : __('À venir') }}</h2>
        <nav aria-label="{{ __('Filtres') }}" class="mt-5 flex flex-wrap gap-2">
            @php($keep = array_filter(['q' => $search]))
            <a href="{{ route('home', $keep) }}#events" class="pick" @if (! $category && ! $free) aria-current="true" @endif>{{ __('Tout') }}</a>
            @foreach (App\Enums\Category::cases() as $c)
                <a href="{{ route('home', $keep + ['category' => $c->value]) }}#events" class="pick" @if ($category === $c) aria-current="true" @endif>{{ $c->label() }}</a>
            @endforeach
            <a href="{{ route('home', $keep + ['free' => 1]) }}#events" class="pick" @if ($free) aria-current="true" @endif>{{ __('Gratuit') }}</a>
        </nav>
        @if ($events->isEmpty())
            <div class="panel mt-7 py-14 text-center">
                <p class="text-lg">{{ __('Aucun événement ne correspond.') }}</p>
                <a href="{{ route('home') }}#events" class="btn mt-5">{{ __('Tout afficher') }}</a>
            </div>
        @else
            <ul class="mt-7 grid gap-5 md:grid-cols-2">
                @foreach ($events as $event)
                    <li><x-ticket :event="$event" /></li>
                @endforeach
            </ul>
            @if ($events->hasPages())
                <nav aria-label="{{ __('Pages') }}" class="mt-8 flex items-center justify-between">
                    <span>@if ($events->previousPageUrl())<a class="btn-line" href="{{ $events->previousPageUrl() }}#events">{{ __('Précédents') }}</a>@endif</span>
                    <span class="num text-mute">{{ $events->currentPage() }} / {{ $events->lastPage() }}</span>
                    <span>@if ($events->nextPageUrl())<a class="btn-line" href="{{ $events->nextPageUrl() }}#events">{{ __('Suivants') }}</a>@endif</span>
                </nav>
            @endif
        @endif
    </section>
</x-layout>
