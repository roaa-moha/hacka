@props(['name' => null, 'id' => null, 'label' => null, 'value' => '1', 'checked' => false, 'description' => null])
@php
    $fieldId = $id ?? $name ?? uniqid('toggle-');
    $isChecked = $name ? old($name, $checked ? $value : null) == $value : $checked;
@endphp
<label for="{{ $fieldId }}" class="inline-flex cursor-pointer items-center gap-3">
    <span class="relative inline-flex shrink-0" dir="ltr">
        <input id="{{ $fieldId }}" @if($name) name="{{ $name }}" @endif type="checkbox" role="switch" value="{{ $value }}" @checked($isChecked)
            {{ $attributes->class(['peer sr-only']) }}>
        <span class="h-6 w-11 rounded-full bg-border transition-colors peer-checked:bg-primary peer-focus-visible:ring-4 peer-focus-visible:ring-primary/20 peer-disabled:opacity-50"></span>
        <span class="pointer-events-none absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-surface shadow-sm transition-transform peer-checked:translate-x-5"></span>
    </span>
    <span><span class="block text-sm font-medium text-text-primary">{{ $label ?? $slot }}</span>
    @if($description)<span class="block text-xs text-text-secondary">{{ $description }}</span>@endif</span>
</label>
