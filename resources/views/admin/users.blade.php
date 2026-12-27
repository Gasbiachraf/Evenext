@php($names = ['attendee' => __('Participant'), 'organizer' => __('Organisateur'), 'admin' => __('Administrateur')])
<x-layout :title="__('Comptes')">
    <div class="wrap pt-10">
        <h1 class="text-3xl sm:text-4xl">{{ __('Comptes') }}</h1>
        <ul class="mt-7 space-y-2">
            @foreach ($users as $user)
                <li class="num grid items-center gap-x-6 gap-y-2 rounded-xl bg-white px-5 py-3 md:grid-cols-[1.4fr_1fr_auto]">
                    <div><p class="font-semibold">{{ $user->name }}</p><p class="text-sm break-all text-mute">{{ $user->email }}</p></div>
                    <p class="text-mute">{{ __(':events événements, :tickets billets', ['events' => $user->events_count, 'tickets' => $user->tickets_count]) }}</p>
                    @if ($user->is(auth()->user()))
                        <p class="font-semibold">{{ $names[$user->roleName()] }} ({{ __('vous') }})</p>
                    @else
                        <div class="flex flex-wrap items-center gap-2">
                            <form method="post" action="{{ route('admin.users.update', $user) }}" class="flex gap-2">
                                @csrf @method('put')
                                <select name="role" aria-label="{{ __('Rôle de :name', ['name' => $user->name]) }}" class="field min-h-11 w-auto">@foreach ($names as $value => $label)<option value="{{ $value }}" @selected($user->roleName() === $value)>{{ $label }}</option>@endforeach</select>
                                <button class="btn-line">{{ __('Changer') }}</button>
                            </form>
                            <form method="post" action="{{ route('admin.users.destroy', $user) }}" x-data @submit="confirm(@js(__('Supprimer ce compte ?'))) || $event.preventDefault()">@csrf @method('delete')<button class="min-h-11 px-3 font-semibold text-alert hover:underline">{{ __('Supprimer') }}<span class="sr-only"> {{ $user->name }}</span></button></form>
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>
        @if ($users->hasPages())
            <nav aria-label="{{ __('Pages') }}" class="mt-6 flex justify-between"><span>@if ($users->previousPageUrl())<a class="btn-line" href="{{ $users->previousPageUrl() }}">{{ __('Précédents') }}</a>@endif</span><span>@if ($users->nextPageUrl())<a class="btn-line" href="{{ $users->nextPageUrl() }}">{{ __('Suivants') }}</a>@endif</span></nav>
        @endif
    </div>
</x-layout>
