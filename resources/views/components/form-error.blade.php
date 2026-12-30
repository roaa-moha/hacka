@props(['name' => null, 'message' => null])
@php $errorMessage = $message ?: (($name && isset($errors)) ? $errors->first($name) : null); @endphp
@if($errorMessage)
    <p role="alert" {{ $attributes->class(['mt-1 text-xs text-error']) }}>{{ $errorMessage }}</p>
@endif
