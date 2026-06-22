@props(['title' => null])

<x-layouts.store :title="$title">
    {{ $slot }}
</x-layouts.store>
