<x-auth-card :title="__('Créer un compte')">
    <form method="post" action="{{ route('register') }}" class="space-y-5">
        @csrf
        <fieldset>
            <legend class="mb-1.5 font-semibold">{{ __('Vous voulez surtout') }}</legend>
            <div class="grid grid-cols-2 gap-2">
                @foreach (['attendee' => __('Réserver'), 'organizer' => __('Organiser')] as $value => $label)
                    <label class="flex min-h-12 items-center gap-2.5 rounded-lg border border-[#8088a3] px-3 font-medium has-checked:border-night has-checked:bg-hall"><input type="radio" name="role" value="{{ $value }}" class="size-4.5 accent-night" @checked(old('role', 'attendee') === $value)>{{ $label }}</label>
                @endforeach
            </div>
            @error('role')<p class="mt-1.5 font-medium text-alert">{{ $message }}</p>@enderror
        </fieldset>
        <x-field name="name" :label="__('Nom')" autocomplete="name" required />
        <x-field name="email" type="email" :label="__('E-mail')" autocomplete="username" required />
        <x-field name="phone" type="tel" :label="__('Téléphone (facultatif)')" autocomplete="tel" />
        <x-field name="password" type="password" :label="__('Mot de passe')" :hint="__('8 caractères minimum')" autocomplete="new-password" required />
        <x-field name="password_confirmation" type="password" :label="__('Confirmer le mot de passe')" autocomplete="new-password" required />
        <button class="btn w-full">{{ __('Créer mon compte') }}</button>
    </form>
    <p class="mt-5 font-medium"><a class="underline" href="{{ route('login') }}">{{ __('J’ai déjà un compte') }}</a></p>
</x-auth-card>
