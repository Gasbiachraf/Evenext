@props(['title'])
<x-layout :title="$title">
    <div class="wrap max-w-lg pt-10">
        <div class="panel">
            <h1 class="text-2xl sm:text-3xl">{{ $title }}</h1>
            <div class="mt-6">{{ $slot }}</div>
        </div>
    </div>
</x-layout>
