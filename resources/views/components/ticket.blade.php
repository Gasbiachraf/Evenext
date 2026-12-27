@props(['event', 'level' => 'h3'])
@php($left = $event->remaining())
<article style="--c: {{ $event->category->color() }}" {{ $attributes->class('ticket group relative h-full transition hover:-translate-y-0.5') }}>
    <div class="num grid content-center py-5 text-center">
        <span class="text-sm font-semibold">{{ $event->date_start->isoFormat('dddd') }}</span>
        <span class="font-round text-4xl leading-tight font-bold">{{ $event->date_start->isoFormat('D') }}</span>
        <span class="text-sm font-semibold">{{ $event->date_start->isoFormat('MMM') }}</span>
    </div>
    <div class="flex min-w-0 flex-col px-5 py-4">
        <p class="text-sm text-mute">{{ $event->category->label() }}</p>
        <{{ $level }} class="text-xl leading-snug font-bold text-balance"><a href="{{ route('events.show', $event) }}" class="after:absolute after:inset-0 group-hover:underline">{{ $event->title }}</a></{{ $level }}>
        <p class="num mt-1 mb-4 text-mute">{{ $event->date_start->isoFormat('LT') }}, {{ $event->location }}</p>
        <p class="mt-auto flex flex-wrap items-baseline justify-between gap-x-4">
            <x-price :amount="$event->price" class="text-lg font-bold" />
            <span class="num text-sm {{ $left && $left <= 10 ? 'font-semibold text-alert' : 'text-mute' }}">{{ $left ? trans_choice('{1} 1 place restante|[2,*] :count places restantes', $left) : __('Complet') }}</span>
        </p>
    </div>
</article>
