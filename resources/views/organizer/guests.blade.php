<x-layout :title="__('Entrées')">
    <div class="wrap max-w-4xl pt-10">
        <p><a href="{{ route('organizer.events.index') }}" class="font-semibold underline">{{ __('Retour aux événements') }}</a></p>
        <h1 class="mt-3 text-2xl sm:text-4xl">{{ $event->title }}</h1>
        <p class="num mt-2 text-lg">{{ __(':inside entrées sur :sold places vendues', ['inside' => $inside, 'sold' => $sold]) }}</p>
        <form method="post" action="{{ route('organizer.check-in', $event) }}" class="panel mt-6 flex flex-wrap items-end gap-3">
            @csrf
            <div class="min-w-56 flex-1"><x-field name="code" :label="__('Code du billet')" value="" autocomplete="off" autocapitalize="characters" spellcheck="false" maxlength="20" autofocus required /></div>
            <button class="btn">{{ __('Valider l’entrée') }}</button>
        </form>
        @if ($tickets->isEmpty())
            <p class="mt-8 text-lg">{{ __('Aucun billet vendu pour l’instant.') }}</p>
        @else
            <div class="mt-6 overflow-x-auto rounded-xl bg-white">
                <table class="num w-full text-start">
                    <thead><tr class="border-b border-line text-start text-sm text-mute"><th class="px-5 py-3 text-start font-medium">{{ __('Nom') }}</th><th class="px-3 text-start font-medium">{{ __('Code du billet') }}</th><th class="px-3 text-end font-medium">{{ __('Places') }}</th><th class="px-5 text-start font-medium">{{ __('Entrée') }}</th></tr></thead>
                    <tbody>
                        @foreach ($tickets as $ticket)
                            <tr class="border-b border-line last:border-0"><td class="px-5 py-3 font-semibold">{{ $ticket->user->name }}</td><td class="px-3 whitespace-nowrap">{{ $ticket->prettyCode() }}</td><td class="px-3 text-end">{{ $ticket->quantity }}</td><td class="px-5 whitespace-nowrap">{{ $ticket->checked_in_at?->isoFormat('LT') ?? __('En attente') }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-layout>
