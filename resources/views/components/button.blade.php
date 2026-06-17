@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 font-semibold transition focus:outline-none disabled:cursor-not-allowed disabled:opacity-50';

    $sizes = [
        'sm' => 'rounded-lg px-3 py-1.5 text-xs',
        'md' => 'rounded-xl px-6 py-2.5 text-sm',
        'none' => 'text-xs',
    ];

    $variants = [
        'primary' => 'bg-indigo-600 text-white shadow-sm hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-300',
        'secondary' => 'bg-white text-slate-700 shadow-sm ring-1 ring-slate-300 hover:bg-slate-50 focus:ring-2 focus:ring-slate-300',
        'danger' => 'bg-red-600 text-white shadow-sm hover:bg-red-700 focus:ring-2 focus:ring-red-300',
        'link' => 'text-indigo-600 hover:text-indigo-800',
    ];

    $classes = trim($base.' '.($sizes[$size] ?? $sizes['md']).' '.($variants[$variant] ?? $variants['primary']));
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</button>
