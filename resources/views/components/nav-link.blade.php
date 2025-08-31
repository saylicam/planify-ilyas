{{-- resources/views/components/nav-link.blade.php --}}
@props(['active' => false])

@php
$classes = $active
    ? 'flex items-center px-4 py-2 rounded-lg bg-emerald-50 text-emerald-700 font-medium border border-emerald-100'
    : 'flex items-center px-4 py-2 rounded-lg text-gray-700 hover:bg-gray-100';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
