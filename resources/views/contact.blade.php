<x-auth-card :title="__('Contact')">
    <form method="post" action="{{ route('contact.store') }}" class="space-y-5">
        @csrf
        <x-field name="name" :label="__('Nom')" autocomplete="name" maxlength="100" required />
        <x-field name="email" type="email" :label="__('E-mail')" autocomplete="email" required />
        <x-field name="subject" :label="__('Sujet')" maxlength="120" required />
        <x-field name="message" type="textarea" :label="__('Message')" maxlength="3000" required />
        <button class="btn w-full">{{ __('Envoyer') }}</button>
    </form>
</x-auth-card>
