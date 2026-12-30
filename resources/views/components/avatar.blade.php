@props(['name' => 'مستخدم', 'src' => null, 'size' => 'md', 'alt' => null])
@php
    $sizes = ['sm'=>'h-8 w-8 text-xs','md'=>'h-10 w-10 text-sm','lg'=>'h-14 w-14 text-lg'];
    $parts = preg_split('/\s+/u', trim($name));
    $initials = implode('', array_map(fn($s) => mb_substr($s,0,1), array_slice($parts,0,2)));
@endphp
<span {{ $attributes->class(['inline-flex shrink-0 items-center justify-center overflow-hidden rounded-full bg-primary/10 font-semibold text-primary-hover '.($sizes[$size] ?? $sizes['md'])]) }}>
    @if($src)<img src="{{ $src }}" alt="{{ $alt ?? $name }}" class="h-full w-full object-cover">
    @else<span aria-label="{{ $name }}">{{ $initials }}</span>@endif
</span>
