@props(['label' => null])
@if($label)
    <div {{ $attributes->class(['flex items-center gap-3 text-xs text-text-secondary']) }} role="separator">
        <span class="h-px flex-1 bg-border"></span><span>{{ $label }}</span><span class="h-px flex-1 bg-border"></span>
    </div>
@else
    <hr {{ $attributes->class(['border-0 border-t border-border']) }}>
@endif
