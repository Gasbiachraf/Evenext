<x-layout :title="__('Page introuvable')">
    <div class="wrap py-24 text-center">
        <h1 class="text-4xl">{{ __('Page introuvable') }}</h1>
        <p class="mt-4 text-lg">{{ __('Cette page ou ce billet n’existe pas.') }}</p>
        <a href="{{ route('home') }}" class="btn mt-7">{{ __('Voir les événements') }}</a>
    </div>
</x-layout>
