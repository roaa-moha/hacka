@props(['variant' => 'info', 'title' => null, 'icon' => null])
@php
    $styles = ['success'=>'border-success/20 bg-success/10 text-dark','warning'=>'border-warning/20 bg-warning/10 text-dark','danger'=>'border-error/20 bg-error/10 text-error','info'=>'border-info/20 bg-info/10 text-info'];
    $icons = ['success'=>'check-circle','warning'=>'alert-triangle','danger'=>'circle-alert','info'=>'info'];
@endphp
<div role="{{ $variant === 'danger' ? 'alert' : 'status' }}" {{ $attributes->class(['flex items-start gap-3 rounded-lg border p-4 '.($styles[$variant] ?? $styles['info'])]) }}>
    <i data-lucide="{{ $icon ?? ($icons[$variant] ?? 'info') }}" class="mt-0.5 h-5 w-5 shrink-0" aria-hidden="true"></i>
    <div class="min-w-0 text-sm leading-6">
        @if($title)<p class="mb-1 font-semibold">{{ $title }}</p>@endif
        <div>{{ $slot }}</div>
    </div>
</div>
