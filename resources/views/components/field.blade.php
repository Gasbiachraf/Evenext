@props(['name', 'label', 'type' => 'text', 'value' => null, 'bag' => 'default', 'hint' => null])
@php($bad = $errors->getBag($bag)->first($name))
<div>
    <label for="{{ $name }}" class="mb-1.5 block font-semibold">{{ $label }}</label>
    @php($shared = $attributes->merge(['id' => $name, 'name' => $name, 'class' => 'field', 'aria-invalid' => $bad ? 'true' : 'false'] + ($bad ? ['aria-describedby' => "$name-error"] : [])))
    @if ($type === 'textarea')
        <textarea {{ $shared->merge(['rows' => 4])->class('py-2.5') }}>{{ old($name, $value) }}</textarea>
    @elseif ($type === 'select')
        <select {{ $shared }}>{{ $slot }}</select>
    @else
        <input type="{{ $type }}" {{ $shared }} @unless (in_array($type, ['password', 'file'])) value="{{ old($name, $value) }}" @endunless>
    @endif
    @if ($hint)<p class="mt-1.5 text-sm text-mute">{{ $hint }}</p>@endif
    @if ($bad)<p id="{{ $name }}-error" class="mt-1.5 font-medium text-alert">{{ $bad }}</p>@endif
</div>
