<x-layout :title="__('Paiement')">
    <div class="wrap max-w-xl pt-10">
        <div class="panel">
            <h1 class="text-2xl sm:text-3xl">{{ __('Paiement de démonstration') }}</h1>
            <p class="mt-3">{{ __('Aucune clé Stripe n’est configurée. En conditions réelles, vous seriez sur la page de paiement sécurisée de Stripe. Ne saisissez aucune carte ici.') }}</p>
            <dl class="num mt-6 space-y-2 border-y border-line py-4">
                <div class="flex justify-between gap-4"><dt>{{ $ticket->event->title }}</dt><dd class="whitespace-nowrap">{{ $ticket->quantity }} × <x-price :amount="$ticket->price" /></dd></div>
                <div class="flex justify-between text-xl font-bold"><dt>{{ __('Total') }}</dt><dd><x-price :amount="$ticket->total()" /></dd></div>
            </dl>
            <form method="post" action="{{ route('tickets.demo.pay', $ticket) }}" class="mt-6 flex flex-wrap gap-3">
                @csrf
                <button class="btn">{{ __('Simuler le paiement') }}</button>
                <a href="{{ route('events.show', $ticket->event) }}" class="btn-line min-h-12">{{ __('Annuler') }}</a>
            </form>
        </div>
    </div>
</x-layout>
