@props(['type' => 'info'])

@php
    $classes = match($type) {
        'success' => 'bg-green-100 text-green-700 border-green-400',
        'error' => 'bg-red-100 text-red-700 border-red-400',
        'warning' => 'bg-yellow-100 text-yellow-700 border-yellow-400',
        default => 'bg-blue-100 text-blue-700 border-blue-400',
    };
@endphp

<div class="border-l-4 p-4 mb-4 rounded-lg shadow {{ $classes }}">
    {{ $slot }}
</div>