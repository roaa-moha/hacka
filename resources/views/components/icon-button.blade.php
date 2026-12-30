@props([
    'icon',
    'label',
    'variant' => 'ghost',
    'size' => 'md',
    'type' => 'button',
    'href' => null,
])

@php
    $base = 'inline-flex shrink-0 items-center justify-center rounded-lg transition focus:outline-none focus:ring-2 focus:ring-primary/20 disabled:cursor-not-allowed disabled:opacity-50';

    $variants = [
        'ghost' => 'text-text-secondary hover:bg-background',
        'primary' => 'bg-primary text-white hover:bg-primary-hover',
        'secondary' => 'bg-secondary/10 text-secondary hover:bg-secondary/20',
        'success' => 'bg-success/10 text-success hover:bg-success/20',
        'warning' => 'bg-warning/10 text-warning hover:bg-warning/20',
        'danger' => 'bg-error/10 text-error hover:bg-error/20',
        'info' => 'bg-info/10 text-info hover:bg-info/20',
        'outline' => 'border border-border text-text-primary hover:bg-background',
    ];

    $sizes = [
        'sm' => 'size-8',
        'md' => 'size-10',
        'lg' => 'size-12',
    ];

    $classes = implode(' ', [
        $base,
        $variants[$variant] ?? $variants['ghost'],
        $sizes[$size] ?? $sizes['md'],
    ]);
@endphp

@if ($href)
    <a href="{{ $href }}"
        aria-label="{{ $label }}"
        title="{{ $label }}"
        {{ $attributes->merge(['class' => $classes]) }}>
@else
    <button type="{{ $type }}"
        aria-label="{{ $label }}"
        title="{{ $label }}"
        {{ $attributes->merge(['class' => $classes]) }}>
@endif

    <i data-lucide="{{ $icon }}" class="size-5" aria-hidden="true"></i>

@if ($href)
    </a>
@else
    </button>
@endif