@props([
    'name' => null,
    'id' => null,
    'label' => null,
    'type' => 'text',
    'placeholder' => null,
    'value' => '',
    'hint' => null,
    'error' => null,
    'iconStart' => null,
    'iconEnd' => null,
    'size' => 'md',
    'required' => false,
    'fullWidth' => true,
])
@php
    $fieldId = $id ?? $name ?? uniqid('input-');
    $errorMessage = $error ?: (($name && isset($errors)) ? $errors->first($name) : null);
    $currentValue = $name ? old($name, $value) : $value;
    $sizes = ['sm' => 'min-h-9 px-3 text-sm', 'md' => 'min-h-11 px-3.5 text-sm', 'lg' => 'min-h-12 px-4 text-base'];
    $inputClass = 'block min-w-0 flex-1 bg-transparent text-text-primary placeholder:text-text-secondary outline-none disabled:cursor-not-allowed disabled:text-text-secondary '.($sizes[$size] ?? $sizes['md']);
    $wrapperClass = 'flex items-center rounded-lg border bg-surface transition-colors focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/10 disabled:opacity-50 '.($errorMessage ? 'border-error focus-within:border-error focus-within:ring-error/20' : 'border-border');
@endphp
<div class="{{ $fullWidth ? 'w-full' : 'inline-block' }}">
    @if($label)
        <label for="{{ $fieldId }}" class="mb-1.5 block text-sm font-medium text-text-primary">{{ $label }} @if($required)<span class="text-error" aria-hidden="true">*</span>@endif</label>
    @endif
    <div class="{{ $wrapperClass }}">
        @if($iconStart)<i data-lucide="{{ $iconStart }}" class="ms-3 h-4 w-4 shrink-0 text-text-secondary" aria-hidden="true"></i>@endif
        <input
            id="{{ $fieldId }}"
            @if($name) name="{{ $name }}" @endif
            type="{{ $type }}"
            value="{{ $type === 'password' || $type === 'file' ? '' : $currentValue }}"
            @if($placeholder !== null) placeholder="{{ $placeholder }}" @endif
            @if($required) required @endif
            @if($errorMessage) aria-invalid="true" aria-describedby="{{ $fieldId }}-error" @elseif($hint) aria-describedby="{{ $fieldId }}-hint" @endif
            {{ $attributes->class([$inputClass]) }}
        >
        @if($iconEnd)<i data-lucide="{{ $iconEnd }}" class="me-3 h-4 w-4 shrink-0 text-text-secondary" aria-hidden="true"></i>@endif
    </div>
    @if($errorMessage)<p id="{{ $fieldId }}-error" class="mt-1 text-xs text-error">{{ $errorMessage }}</p>
    @elseif($hint)<p id="{{ $fieldId }}-hint" class="mt-1 text-xs text-text-secondary">{{ $hint }}</p>@endif
</div>
