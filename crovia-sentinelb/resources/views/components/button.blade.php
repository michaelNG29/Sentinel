@props([
    'type' => 'button',
    'variant' => 'primary',
    'size' => 'md',
    'disabled' => false,
])

@php
    $variants = [
        'primary' => 'bg-slate-900 text-white hover:bg-slate-700 focus-visible:ring-slate-900',
        'secondary' => 'bg-white text-slate-900 border border-slate-200 hover:bg-slate-50 focus-visible:ring-slate-300',
        'accent' => 'bg-emerald-600 text-white hover:bg-emerald-500 focus-visible:ring-emerald-600',
        'danger' => 'bg-rose-600 text-white hover:bg-rose-500 focus-visible:ring-rose-600',
    ];

    $sizes = [
        'sm' => 'px-3 py-2 text-sm',
        'md' => 'px-5 py-3 text-sm',
        'lg' => 'px-6 py-3 text-base',
    ];

    $variantClass = $variants[$variant] ?? $variants['primary'];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $disabledClass = $disabled ? 'cursor-not-allowed opacity-70' : '';
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->merge([
        'class' => "inline-flex items-center justify-center rounded-full font-semibold transition duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:opacity-50 disabled:pointer-events-none {$variantClass} {$sizeClass} {$disabledClass}",
    ]) }}
    @if ($disabled) disabled @endif
>
    {{ $slot }}
</button>
