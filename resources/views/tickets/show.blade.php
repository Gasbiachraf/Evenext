<x-layout :title="__('Billet')">
    <div class="wrap max-w-3xl pt-10">
        <article class="overflow-hidden rounded-2xl bg-white" style="--c: {{ $ticket->event->category->color() }}">
            <div class="bg-(--c) px-6 py-7 sm:px-9">
                <p class="font-semibold">{{ $ticket->event->category->label() }}</p>
                <h1 class="mt-1 text-2xl leading-tight sm:text-4xl">{{ $ticket->event->title }}</h1>
            </div>
            <div class="num grid gap-8 px-6 py-7 sm:grid-cols-[1fr_auto] sm:px-9">
                <dl class="space-y-4">
                    <div><dt class="text-mute">{{ __('Quand') }}</dt><dd class="text-lg font-semibold first-letter:uppercase">{{ $ticket->event->date_start->isoFormat('dddd LL') }}, {{ $ticket->event->date_start->isoFormat('LT') }}</dd></div>
                    <div><dt class="text-mute">{{ __('Où') }}</dt><dd class="text-lg font-semibold">{{ $ticket->event->location }}</dd></div>
                    <div><dt class="text-mute">{{ __('Au nom de') }}</dt><dd class="text-lg font-semibold">{{ $ticket->user->name }}, {{ trans_choice('{1} 1 place|[2,*] :count places', $ticket->quantity) }}</dd></div>
                    <div><dt class="text-mute">{{ __('Total') }}</dt><dd class="text-lg font-semibold"><x-price :amount="$ticket->total()" /></dd></div>
                </dl>
                <div class="border-t-2 border-dashed border-line pt-6 text-center sm:border-t-0 sm:border-l-2 sm:pt-0 sm:pl-9">
                    <div role="img" aria-label="{{ __('Code QR du billet') }}" class="mx-auto w-44 [&>svg]:h-auto [&>svg]:w-full">{!! $qr !!}</div>
                    <p class="mt-3 text-sm text-mute">{{ __('Code du billet') }}</p>
                    <p class="font-round text-xl font-bold tracking-wider">{{ $ticket->prettyCode() }}</p>
                </div>
            </div>
        </article>
        <p class="mt-5">{{ $ticket->checked_in_at ? __('Ce billet a été utilisé le :date.', ['date' => $ticket->checked_in_at->isoFormat('LLL')]) : __('Présentez ce code à l’entrée, sur votre téléphone ou imprimé.') }}</p>
        <div class="no-print mt-5 flex flex-wrap gap-3">
            <button type="button" onclick="window.print()" class="btn">{{ __('Imprimer') }}</button>
            <a href="{{ route('tickets.index') }}" class="btn-line min-h-12">{{ __('Mes billets') }}</a>
        </div>
    </div>
</x-layout>
