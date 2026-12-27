<x-auth-card :title="__('Nouveau mot de passe')">
    <form method="post" action="{{ route('password.store') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <x-field name="email" type="email" :label="__('E-mail')" :value="$request->email" autocomplete="username" required />
        <x-field name="password" type="password" :label="__('Mot de passe')" :hint="__('8 caractères minimum')" autocomplete="new-password" required />
        <x-field name="password_confirmation" type="password" :label="__('Confirmer le mot de passe')" autocomplete="new-password" required />
        <button class="btn w-full">{{ __('Enregistrer') }}</button>
    </form>
</x-auth-card>
