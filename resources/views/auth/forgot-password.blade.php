<x-auth-card :title="__('Mot de passe oublié')">
    <p class="mb-5">{{ __('Indiquez votre e-mail : vous recevrez un lien pour en choisir un nouveau.') }}</p>
    <form method="post" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <x-field name="email" type="email" :label="__('E-mail')" autocomplete="username" required autofocus />
        <button class="btn w-full">{{ __('Recevoir le lien') }}</button>
    </form>
</x-auth-card>
