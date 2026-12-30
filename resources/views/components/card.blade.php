@props(['padding' => 'md', 'hover' => false])
@php
    $paddingClasses = ['none'=>'p-0','sm'=>'p-4','md'=>'p-6','lg'=>'p-8'];
    $classes = 'rounded-xl border border-border bg-surface shadow-sm '.($paddingClasses[$padding] ?? $paddingClasses['md']).($hover ? ' transition-shadow hover:shadow-md' : '');
@endphp
<div {{ $attributes->class([$classes]) }}>{{ $slot }}</div>
