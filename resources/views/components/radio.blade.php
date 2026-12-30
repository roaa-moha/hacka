@props(['name' => null, 'id' => null, 'label' => null, 'value' => '1', 'checked' => false])
@php
    $fieldId = $id ?? uniqid('radio-');
    $selectedValue = $name ? old($name) : null;
    $isChecked = $selectedValue !== null ? (string)$selectedValue === (string)$value : $checked;
@endphp
<label for="{{ $fieldId }}" class="inline-flex cursor-pointer items-center gap-2.5 text-sm text-text-primary">
    <input id="{{ $fieldId }}" @if($name) name="{{ $name }}" @endif type="radio" value="{{ $value }}" @checked($isChecked)
        {{ $attributes->class(['h-4 w-4 border-border accent-primary focus:ring-2 focus:ring-primary/20 disabled:cursor-not-allowed disabled:opacity-50']) }}>
    <span>{{ $label ?? $slot }}</span>
</label>
