<x-layout :title="__('Accès refusé')">
    <div class="wrap py-24 text-center">
        <h1 class="text-4xl">{{ __('Accès refusé') }}</h1>
        <p class="mt-4 text-lg">{{ __('Vous n’avez pas accès à cette page.') }}</p>
        <a href="{{ route('home') }}" class="btn mt-7">{{ __('Voir les événements') }}</a>
    </div>
</x-layout>
