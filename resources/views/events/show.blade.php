<x-layout :title="$event->title">
    <div style="background: {{ $event->category->color() }}">
        <div class="wrap py-10 sm:py-14">
            <p class="font-semibold">{{ $event->category->label() }}</p>
            <h1 class="mt-2 max-w-4xl text-3xl leading-[1.12] sm:text-5xl">{{ $event->title }}</h1>
        </div>
    </div>
    <div class="wrap mt-8 grid gap-8 lg:grid-cols-[1fr_380px]">
        <div>
            @if ($event->imageUrl())<img src="{{ $event->imageUrl() }}" alt="" class="mb-7 max-h-[420px] w-full rounded-xl object-cover">@endif
            <dl class="num grid gap-x-8 gap-y-5 sm:grid-cols-2">
                <div><dt class="text-mute">{{ __('Quand') }}</dt><dd class="text-lg font-semibold first-letter:uppercase">{{ $event->date_start->isoFormat('dddd LL') }}<br>{{ $event->date_start->isoFormat('LT') }} – {{ $event->date_end->isoFormat($event->date_end->isSameDay($event->date_start) ? 'LT' : 'lll') }}</dd></div>
                <div><dt class="text-mute">{{ __('Où') }}</dt><dd class="text-lg font-semibold">{{ $event->location }}<br><a class="text-base font-medium underline" target="_blank" rel="noopener noreferrer" href="https://www.openstreetmap.org/search?query={{ urlencode($event->location) }}">{{ __('Voir sur la carte') }}</a></dd></div>
                <div><dt class="text-mute">{{ __('Organisé par') }}</dt><dd class="text-lg font-semibold">{{ $event->user->name }}</dd></div>
            </dl>
            @if ($event->description)<p class="mt-7 max-w-[65ch] text-lg whitespace-pre-line">{{ $event->description }}</p>@endif
        </div>
        <div class="panel h-fit">
            <p class="text-3xl font-bold"><x-price :amount="$event->price" /></p>
            <p class="num mt-1 text-mute">{{ $remaining ? trans_choice('{1} 1 place restante|[2,*] :count places restantes', $remaining) : __('Complet') }}</p>
            @if ($event->isPast())
                <p class="mt-5 font-semibold">{{ __('Cet événement a déjà commencé.') }}</p>
            @elseif (! $remaining)
                <p class="mt-5">{{ __('Toutes les places sont prises. Revenez plus tard : une place peut se libérer.') }}</p>
            @elseif (auth()->guest())
                <a href="{{ route('login', ['next' => $event->id]) }}" class="btn mt-5 w-full">{{ __('Se connecter pour réserver') }}</a>
            @else
                <form method="post" action="{{ route('tickets.store', $event) }}" class="mt-5" x-data="{ n: 1, sending: false }" @submit="sending = true">
                    @csrf
                    <label for="quantity" class="mb-1.5 block font-semibold">{{ __('Nombre de places') }}</label>
                    <select id="quantity" name="quantity" x-model.number="n" class="field num" @error('quantity') aria-invalid="true" aria-describedby="quantity-error" @enderror>
                        @for ($i = 1; $i <= $max; $i++)<option value="{{ $i }}">{{ $i }}</option>@endfor
                    </select>
                    @error('quantity')<p id="quantity-error" class="mt-1.5 font-medium text-alert">{{ $message }}</p>@enderror
                    @if ($event->price)
                        <p class="num mt-4 flex justify-between text-lg font-bold" aria-live="polite" x-cloak><span>{{ __('Total') }}</span><span x-text="(n * {{ $event->price }}).toLocaleString('fr-FR') + ' DH'"></span></p>
                    @endif
                    <button class="btn mt-4 w-full" :disabled="sending">{{ $event->price ? __('Payer') : __('Réserver') }}</button>
                    @if ($event->price && $demo)<p class="mt-3 text-sm text-mute">{{ __('Paiement de démonstration : aucune carte n’est demandée.') }}</p>@endif
                </form>
            @endif
        </div>
    </div>
</x-layout>
