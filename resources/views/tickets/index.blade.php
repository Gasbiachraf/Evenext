<x-layout :title="__('Mes billets')">
    <div class="wrap max-w-4xl pt-10">
        <h1 class="text-3xl sm:text-4xl">{{ __('Mes billets') }}</h1>
        @if ($upcoming->isEmpty())
            <div class="panel mt-7 py-14 text-center">
                <p class="text-lg">{{ __('Aucun billet à venir.') }}</p>
                <a href="{{ route('home') }}#events" class="btn mt-5">{{ __('Trouver une sortie') }}</a>
            </div>
        @endif
        @foreach ([[null, $upcoming], [__('Passés'), $past]] as [$heading, $list])
            @if ($list->isNotEmpty())
                @if ($heading)<h2 class="mt-12 text-2xl">{{ $heading }}</h2>@endif
                <ul class="mt-6 space-y-4 {{ $heading ? 'opacity-75' : '' }}">
                    @foreach ($list as $ticket)
                        <li class="ticket relative" style="--c: {{ $ticket->event->category->color() }}">
                            <div class="num grid content-center py-4 text-center">
                                <span class="font-round text-3xl leading-tight font-bold">{{ $ticket->event->date_start->isoFormat('D') }}</span>
                                <span class="text-sm font-semibold">{{ $ticket->event->date_start->isoFormat('MMM') }}</span>
                            </div>
                            <div class="num flex flex-wrap items-center justify-between gap-x-6 gap-y-1 px-5 py-4">
                                <div>
                                    <h3 class="text-lg leading-snug font-bold"><a href="{{ route('tickets.show', $ticket) }}" class="after:absolute after:inset-0 hover:underline">{{ $ticket->event->title }}</a></h3>
                                    <p class="text-mute">{{ $ticket->event->date_start->isoFormat('LT') }}, {{ $ticket->event->location }}</p>
                                </div>
                                <p class="font-semibold">{{ trans_choice('{1} 1 place|[2,*] :count places', $ticket->quantity) }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        @endforeach
    </div>
</x-layout>
