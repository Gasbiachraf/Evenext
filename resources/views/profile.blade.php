<x-layout :title="__('Mon compte')">
    <div class="wrap max-w-2xl space-y-6 pt-10">
        <h1 class="text-3xl sm:text-4xl">{{ __('Mon compte') }}</h1>
        <form method="post" action="{{ route('profile.update') }}" class="panel space-y-5">
            @csrf @method('patch')
            <x-field name="name" :label="__('Nom')" :value="$user->name" autocomplete="name" required />
            <x-field name="email" type="email" :label="__('E-mail')" :value="$user->email" autocomplete="username" required />
            <x-field name="phone" type="tel" :label="__('Téléphone (facultatif)')" :value="$user->phone" autocomplete="tel" />
            <button class="btn">{{ __('Enregistrer') }}</button>
        </form>
        <form method="post" action="{{ route('password.update') }}" class="panel space-y-5">
            @csrf @method('put')
            <h2 class="text-xl">{{ __('Changer de mot de passe') }}</h2>
            <x-field name="current_password" type="password" bag="updatePassword" :label="__('Mot de passe actuel')" autocomplete="current-password" required />
            <x-field name="password" type="password" bag="updatePassword" :label="__('Nouveau mot de passe')" :hint="__('8 caractères minimum')" autocomplete="new-password" required />
            <x-field name="password_confirmation" type="password" bag="updatePassword" :label="__('Confirmer le mot de passe')" autocomplete="new-password" required />
            <button class="btn">{{ __('Changer') }}</button>
        </form>
        <details class="panel" @if ($errors->userDeletion->isNotEmpty()) open @endif>
            <summary class="cursor-pointer font-semibold text-alert">{{ __('Supprimer mon compte') }}</summary>
            <form method="post" action="{{ route('profile.destroy') }}" class="mt-5 space-y-5">
                @csrf @method('delete')
                <p>{{ __('Vos billets et vos événements seront effacés. Cette action est définitive.') }}</p>
                <div>
                    <label for="delete-password" class="mb-1.5 block font-semibold">{{ __('Mot de passe') }}</label>
                    <input id="delete-password" name="password" type="password" autocomplete="current-password" required class="field">
                    @if ($errors->userDeletion->has('password'))<p class="mt-1.5 font-medium text-alert">{{ $errors->userDeletion->first('password') }}</p>@endif
                </div>
                <button class="btn bg-alert hover:bg-[#8f1b12]">{{ __('Supprimer définitivement') }}</button>
            </form>
        </details>
    </div>
</x-layout>
