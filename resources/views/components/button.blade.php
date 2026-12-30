@props([
    'variant' => 'primary',
    'size' => 'md',
    'iconStart' => null,
    'iconEnd' => null,
    'fullWidth' => false,
    'type' => 'button',
    'href' => null,
])

@php
    $base =
        'inline-flex items-center justify-center gap-2 font-medium rounded-lg transition-all duration-200 focus:outline-none focus:ring-4 disabled:opacity-50 disabled:cursor-not-allowed';

    $variants = [
        'primary' => 'bg-primary text-white hover:bg-primary-hover focus:ring-primary/20',
        'secondary' => 'bg-secondary text-white hover:bg-secondary/90 focus:ring-secondary/20',
        'success' => 'bg-success text-white hover:bg-success/90 focus:ring-success/20',
        'warning' => 'bg-warning text-dark hover:bg-warning/90 focus:ring-warning/20',
        'danger' => 'bg-error text-white hover:bg-error/90 focus:ring-error/20',
        'info' => 'bg-info text-white hover:bg-info/90 focus:ring-info/20',
        'outline' => 'border border-primary text-primary hover:bg-primary/10',
        'ghost' => 'text-text-secondary hover:bg-background',
    ];

    $sizes = [
        'sm' => 'px-3 py-1.5 text-sm',
        'md' => 'px-4 py-2 text-sm',
        'lg' => 'px-6 py-3 text-base',
    ];

    $classes = implode(' ', [
        $base,
        $variants[$variant] ?? $variants['primary'],
        $sizes[$size] ?? $sizes['md'],
        $fullWidth ? 'w-full' : '',
    ]);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    @else
        <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
@endif

@if ($iconStart)
    <i data-lucide="{{ $iconStart }}" class="size-5"></i>
@endif

{{ $slot }}

@if ($iconEnd)
    <i data-lucide="{{ $iconEnd }}" class="size-5"></i>
@endif

@if ($href)
    </a>
@else
    </button>
@endif
