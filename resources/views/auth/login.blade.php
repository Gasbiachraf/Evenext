<x-auth-card :title="__('Connexion')">
    <form method="post" action="{{ route('login') }}" class="space-y-5">
        @csrf
        <x-field name="email" type="email" :label="__('E-mail')" autocomplete="username" required autofocus />
        <x-field name="password" type="password" :label="__('Mot de passe')" autocomplete="current-password" required />
        <label class="flex min-h-11 items-center gap-3"><input type="checkbox" name="remember" class="size-5 accent-night">{{ __('Rester connecté') }}</label>
        <button class="btn w-full">{{ __('Se connecter') }}</button>
    </form>
    <p class="mt-5 flex flex-wrap justify-between gap-3 font-medium"><a class="underline" href="{{ route('register') }}">{{ __('Créer un compte') }}</a><a class="underline" href="{{ route('password.request') }}">{{ __('Mot de passe oublié ?') }}</a></p>
</x-auth-card>
