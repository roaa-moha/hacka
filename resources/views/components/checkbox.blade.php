@props([
    'name' => null, 'id' => null, 'label' => null, 'description' => null,
    'value' => '1', 'checked' => false, 'error' => null,
])
@php
    $fieldId = $id ?? $name ?? uniqid('checkbox-');
    $isChecked = $name ? old($name, $checked ? $value : null) == $value : $checked;
    $errorMessage = $error ?: (($name && isset($errors)) ? $errors->first($name) : null);
@endphp
<div>
    <div class="flex items-start gap-2.5">
        <input id="{{ $fieldId }}" @if($name) name="{{ $name }}" @endif type="checkbox" value="{{ $value }}"
            @checked($isChecked) @if($errorMessage) aria-invalid="true" aria-describedby="{{ $fieldId }}-error" @endif
            {{ $attributes->class(['mt-0.5 h-4 w-4 shrink-0 cursor-pointer rounded border-border text-primary accent-primary focus:ring-2 focus:ring-primary/20 disabled:cursor-not-allowed disabled:opacity-50']) }}>
        @if($label || $description)
            <div><label for="{{ $fieldId }}" class="cursor-pointer text-sm font-medium text-text-primary">{{ $label ?? $slot }}</label>
            @if($description)<p class="mt-0.5 text-xs text-text-secondary">{{ $description }}</p>@endif</div>
        @else
            <label for="{{ $fieldId }}" class="cursor-pointer text-sm text-text-primary">{{ $slot }}</label>
        @endif
    </div>
    @if($errorMessage)<p id="{{ $fieldId }}-error" class="mt-1 text-xs text-error">{{ $errorMessage }}</p>@endif
</div>
