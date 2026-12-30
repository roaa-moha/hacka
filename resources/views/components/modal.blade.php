@props(['id', 'title' => null, 'size' => 'md'])
@php $sizes = ['sm'=>'max-w-md','md'=>'max-w-xl','lg'=>'max-w-3xl','xl'=>'max-w-5xl']; @endphp
<dialog id="{{ $id }}" aria-modal="true" @if($title) aria-labelledby="{{ $id }}-title" @endif
    {{ $attributes->class(['w-[calc(100%-2rem)] rounded-xl border-0 bg-surface p-0 text-text-primary shadow-xl backdrop:bg-dark/50 '.($sizes[$size] ?? $sizes['md'])]) }}>
    <div class="flex items-center justify-between border-b border-border px-6 py-4">
        @if($title)<h2 id="{{ $id }}-title" class="text-lg font-semibold">{{ $title }}</h2>@else<span></span>@endif
        <form method="dialog"><button type="submit" aria-label="إغلاق" class="rounded-lg p-1.5 text-text-secondary hover:bg-background focus-visible:ring-2 focus-visible:ring-primary/20"><i data-lucide="x" class="h-5 w-5"></i></button></form>
    </div>
    <div class="px-6 py-5">{{ $slot }}</div>
</dialog>
