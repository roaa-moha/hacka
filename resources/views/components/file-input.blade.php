@props(['name' => null, 'id' => null, 'label' => null, 'accept' => null, 'hint' => null, 'error' => null, 'required' => false])
@php
    $fieldId = $id ?? $name ?? uniqid('file-');
    $errorMessage = $error ?: (($name && isset($errors)) ? $errors->first($name) : null);
@endphp
<div class="w-full">
    @if($label)<label for="{{ $fieldId }}" class="mb-1.5 block text-sm font-medium text-text-primary">{{ $label }}</label>@endif
    <input id="{{ $fieldId }}" @if($name) name="{{ $name }}" @endif type="file"
        @if($accept) accept="{{ $accept }}" @endif @if($required) required @endif
        @if($errorMessage) aria-invalid="true" aria-describedby="{{ $fieldId }}-error" @elseif($hint) aria-describedby="{{ $fieldId }}-hint" @endif
        {{ $attributes->class(['block w-full cursor-pointer rounded-lg border border-border bg-surface text-sm text-text-secondary file:me-4 file:cursor-pointer file:border-0 file:bg-primary/10 file:px-4 file:py-3 file:font-medium file:text-primary-hover hover:file:bg-primary/20 focus:outline-none focus:ring-2 focus:ring-primary/20 disabled:opacity-50']) }}>
    @if($errorMessage)<p id="{{ $fieldId }}-error" class="mt-1 text-xs text-error">{{ $errorMessage }}</p>
    @elseif($hint)<p id="{{ $fieldId }}-hint" class="mt-1 text-xs text-text-secondary">{{ $hint }}</p>@endif
</div>
