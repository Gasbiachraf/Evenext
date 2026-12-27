<x-auth-card :title="__('Confirmer le mot de passe')">
    <form method="post" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf
        <x-field name="password" type="password" :label="__('Mot de passe')" autocomplete="current-password" required />
        <button class="btn w-full">{{ __('Confirmer') }}</button>
    </form>
</x-auth-card>
