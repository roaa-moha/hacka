@props(['href' => null, 'danger' => false])
@php $classes = 'flex w-full items-center gap-2 rounded-md px-3 py-2 text-start text-sm transition '.($danger ? 'text-error hover:bg-error/10' : 'text-text-primary hover:bg-background'); @endphp
@if($href)
    <a href="{{ $href }}" {{ $attributes->class([$classes]) }}>{{ $slot }}</a>
@else
    <button type="button" {{ $attributes->class([$classes]) }}>{{ $slot }}</button>
@endif
