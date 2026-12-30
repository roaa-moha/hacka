@props(['size' => 'md', 'label' => 'جار التحميل'])
@php $sizes = ['sm'=>'h-4 w-4 border-2','md'=>'h-6 w-6 border-[3px]','lg'=>'h-9 w-9 border-4']; @endphp
<span role="status" aria-label="{{ $label }}" {{ $attributes->class(['inline-block animate-spin rounded-full border-primary border-t-transparent '.($sizes[$size] ?? $sizes['md'])]) }}>
    <span class="sr-only">{{ $label }}</span>
</span>
