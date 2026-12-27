<x-layout :title="__('Organiser')">
    <div class="wrap pt-10">
        <div class="flex flex-wrap items-center gap-4">
            <h1 class="me-auto text-3xl sm:text-4xl">{{ auth()->user()->hasRole('admin') ? __('Tous les événements') : __('Mes événements') }}</h1>
            <a href="{{ route('organizer.events.create') }}" class="btn">{{ __('Nouvel événement') }}</a>
        </div>
        @if ($events->isEmpty())
            <div class="panel mt-7 py-14 text-center"><p class="text-lg">{{ __('Vous n’avez pas encore d’événement.') }}</p></div>
        @else
            <ul class="mt-7 space-y-3">
                @foreach ($events as $event)
                    @php($sold = (int) $event->sold)
                    <li class="num grid items-center gap-x-6 gap-y-3 rounded-xl bg-white p-5 lg:grid-cols-[1.5fr_1fr_110px_auto]">
                        <div class="border-l-6 pl-4" style="border-color: {{ $event->category->color() }}">
                            <h2 class="font-sans text-lg leading-snug tracking-normal"><a href="{{ route('events.show', $event) }}" class="hover:underline">{{ $event->title }}</a></h2>
                            <p class="text-mute">{{ $event->date_start->isoFormat('lll') }}@if (auth()->user()->hasRole('admin')), {{ $event->user->name }}@endif @if ($event->isPast()) ({{ __('passé') }})@endif</p>
                        </div>
                        <div>
                            <p><strong>{{ $sold }}</strong> / {{ $event->capacity }} {{ __('places vendues') }}</p>
                            <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-hall" aria-hidden="true"><div class="h-full rounded-full bg-night" style="width: {{ min(100, $sold / $event->capacity * 100) }}%"></div></div>
                        </div>
                        <p class="text-lg font-bold lg:text-end">{{ number_format((int) $event->revenue, 0, ',', "\u{00a0}") }}&nbsp;DH</p>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('organizer.guests', $event) }}" class="btn-line">{{ __('Entrées') }}<span class="sr-only"> {{ $event->title }}</span></a>
                            <a href="{{ route('organizer.events.edit', $event) }}" class="btn-line">{{ __('Modifier') }}<span class="sr-only"> {{ $event->title }}</span></a>
                            @unless ($sold)
                                <form method="post" action="{{ route('organizer.events.destroy', $event) }}" x-data @submit="confirm(@js(__('Supprimer cet événement ?'))) || $event.preventDefault()">
                                    @csrf @method('delete')
                                    <button class="min-h-11 px-3 font-semibold text-alert hover:underline">{{ __('Supprimer') }}<span class="sr-only"> {{ $event->title }}</span></button>
                                </form>
                            @endunless
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</x-layout>
