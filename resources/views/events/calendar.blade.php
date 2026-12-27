<x-layout :title="__('Calendrier')">
    <div class="wrap pt-10">
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="me-auto text-3xl first-letter:uppercase sm:text-4xl">{{ $first->isoFormat('MMMM YYYY') }}</h1>
            <a class="btn-line" href="{{ route('events.calendar', ['month' => $first->copy()->subMonth()->format('Y-m')]) }}">{{ __('Mois précédent') }}</a>
            <a class="btn-line" href="{{ route('events.calendar', ['month' => $first->copy()->addMonth()->format('Y-m')]) }}">{{ __('Mois suivant') }}</a>
        </div>
        @if ($events->isEmpty())<p class="mt-6 text-lg">{{ __('Aucun événement ce mois-ci.') }}</p>@endif
        <ol class="mt-7 grid gap-1.5 sm:grid-cols-7">
            @foreach ($days as $i => $day)
                @php($list = $events->get($day->toDateString(), collect()))
                <li class="num min-h-28 rounded-lg p-2 {{ $day->month === $first->month ? 'bg-white' : 'bg-white/40 text-mute' }} {{ $list->isEmpty() ? 'hidden sm:block' : '' }}">
                    <span class="flex items-baseline justify-between text-sm"><span class="{{ $day->isToday() ? 'rounded bg-night px-1.5 font-bold text-white' : 'font-semibold' }}">{{ $day->day }}</span><span class="text-mute {{ $i > 6 ? 'sm:hidden' : '' }}">{{ $day->isoFormat('ddd') }}</span></span>
                    @foreach ($list as $event)
                        <a href="{{ route('events.show', $event) }}" class="mt-1.5 block rounded px-2 py-1.5 text-sm leading-snug font-semibold hover:underline" style="background: {{ $event->category->color() }}">{{ $event->date_start->isoFormat('LT') }} {{ $event->title }}</a>
                    @endforeach
                </li>
            @endforeach
        </ol>
    </div>
</x-layout>
