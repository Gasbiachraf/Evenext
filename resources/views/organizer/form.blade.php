@php($editing = $event->exists)
<x-layout :title="$editing ? __('Modifier l’événement') : __('Nouvel événement')">
    <div class="wrap max-w-3xl pt-10">
        <h1 class="text-3xl sm:text-4xl">{{ $editing ? __('Modifier l’événement') : __('Nouvel événement') }}</h1>
        <form method="post" enctype="multipart/form-data" action="{{ $editing ? route('organizer.events.update', $event) : route('organizer.events.store') }}" class="panel mt-7 grid gap-5 sm:grid-cols-2">
            @csrf
            @if ($editing) @method('put') @endif
            <div class="sm:col-span-2"><x-field name="title" :label="__('Titre')" :value="$event->title ?? ''" maxlength="120" required /></div>
            <x-field name="category" type="select" :label="__('Catégorie')">
                @foreach (App\Enums\Category::cases() as $c)<option value="{{ $c->value }}" @selected(old('category', $event->category->value) === $c->value)>{{ $c->label() }}</option>@endforeach
            </x-field>
            <x-field name="location" :label="__('Lieu et ville')" :value="$event->location ?? ''" maxlength="160" required />
            <x-field name="date_start" type="datetime-local" :label="__('Début')" :value="$editing ? $event->date_start->format('Y-m-d\TH:i') : ''" required />
            <x-field name="date_end" type="datetime-local" :label="__('Fin')" :value="$editing ? $event->date_end->format('Y-m-d\TH:i') : ''" required />
            <x-field name="price" type="number" min="0" max="20000" :label="__('Prix en DH')" :hint="__('0 pour un événement gratuit')" :value="$event->price" required />
            <x-field name="capacity" type="number" min="1" max="50000" :label="__('Nombre de places')" :value="$event->capacity" required />
            <div class="sm:col-span-2"><x-field name="description" type="textarea" :label="__('Description')" :value="$event->description ?? ''" maxlength="2000" /></div>
            <div class="sm:col-span-2"><x-field name="image" type="file" accept="image/jpeg,image/png,image/webp" class="py-2.5" :label="__('Photo (facultatif)')" :hint="__('JPG, PNG ou WebP, 3 Mo maximum')" /></div>
            <div class="flex flex-wrap gap-3 sm:col-span-2">
                <button class="btn">{{ $editing ? __('Enregistrer') : __('Publier') }}</button>
                <a href="{{ route('organizer.events.index') }}" class="btn-line min-h-12">{{ __('Annuler') }}</a>
            </div>
        </form>
    </div>
</x-layout>
