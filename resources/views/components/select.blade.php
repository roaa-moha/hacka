@props([
    'name' => null, 'id' => null, 'label' => null, 'options' => [],
    'value' => null, 'placeholder' => 'اختر...',
    'hint' => null, 'error' => null, 'required' => false,
])
@php
    $fieldId = $id ?? $name ?? uniqid('select-');
    $selectedValue = $name ? old($name, $value) : $value;
    $errorMessage = $error ?: (($name && isset($errors)) ? $errors->first($name) : null);
    $classes = 'block min-h-11 w-full rounded-lg border bg-surface px-3.5 py-2 text-sm text-text-primary outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10 disabled:cursor-not-allowed disabled:bg-background '.($errorMessage ? 'border-error' : 'border-border');
@endphp
<div class="w-full">
    @if($label)<label for="{{ $fieldId }}" class="mb-1.5 block text-sm font-medium text-text-primary">{{ $label }} @if($required)<span class="text-error">*</span>@endif</label>@endif
    <select id="{{ $fieldId }}" @if($name) name="{{ $name }}" @endif @if($required) required @endif
        @if($errorMessage) aria-invalid="true" aria-describedby="{{ $fieldId }}-error" @elseif($hint) aria-describedby="{{ $fieldId }}-hint" @endif
        {{ $attributes->class([$classes]) }}>
        @if($placeholder !== null)<option value="" @selected($selectedValue === null || (string)$selectedValue === '') @if($required) disabled @endif>{{ $placeholder }}</option>@endif
        @foreach($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string)$selectedValue === (string)$optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @if($errorMessage)<p id="{{ $fieldId }}-error" class="mt-1 text-xs text-error">{{ $errorMessage }}</p>
    @elseif($hint)<p id="{{ $fieldId }}-hint" class="mt-1 text-xs text-text-secondary">{{ $hint }}</p>@endif
</div>
