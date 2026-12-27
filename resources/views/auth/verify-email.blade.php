<x-auth-card :title="__('Vérifiez votre e-mail')">
    <p class="mb-5">{{ __('Un lien de vérification vous a été envoyé.') }}</p>
    <form method="post" action="{{ route('verification.send') }}">@csrf<button class="btn">{{ __('Renvoyer le lien') }}</button></form>
</x-auth-card>
