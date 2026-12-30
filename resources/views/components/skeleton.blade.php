@props(['height' => 'h-4', 'width' => 'w-full', 'rounded' => 'rounded-md'])
<div role="status" aria-label="جار التحميل" {{ $attributes->class(['animate-pulse bg-border '.$height.' '.$width.' '.$rounded]) }}></div>
