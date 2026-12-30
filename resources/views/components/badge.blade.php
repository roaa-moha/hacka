@props(['variant' => 'primary', 'size' => 'md', 'dot' => false])
@php
    $variants = [
        'primary' => 'bg-primary/10 text-primary-hover',
        'secondary' => 'bg-secondary/10 text-secondary',
        'success' => 'bg-success/10 text-dark',
        'warning' => 'bg-warning/10 text-dark',
        'danger' => 'bg-error/10 text-error',
        'info' => 'bg-info/10 text-info',
    ];
    $dotColors = ['primary'=>'bg-primary','secondary'=>'bg-secondary','success'=>'bg-success','warning'=>'bg-warning','danger'=>'bg-error','info'=>'bg-info'];
    $sizes = ['sm' => 'px-2 py-0.5 text-xs', 'md' => 'px-2.5 py-1 text-xs', 'lg' => 'px-3 py-1.5 text-sm'];
@endphp
<span {{ $attributes->class(['inline-flex items-center gap-1.5 rounded-full font-medium '.($variants[$variant] ?? $variants['primary']).' '.($sizes[$size] ?? $sizes['md'])]) }}>
    @if($dot)<span aria-hidden="true" class="h-1.5 w-1.5 rounded-full {{ $dotColors[$variant] ?? $dotColors['primary'] }}"></span>@endif
    {{ $slot }}
</span>
