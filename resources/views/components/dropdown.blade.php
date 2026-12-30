@props(['label' => 'خيارات', 'icon' => 'chevron-down', 'align' => 'end'])
<details {{ $attributes->class(['group relative inline-block']) }}>
    <summary class="inline-flex min-h-10 cursor-pointer list-none items-center gap-2 rounded-lg border border-border bg-surface px-3 py-2 text-sm font-medium text-text-primary hover:bg-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/20 [&::-webkit-details-marker]:hidden">
        {{ $label }} <i data-lucide="{{ $icon }}" class="h-4 w-4 transition-transform group-open:rotate-180" aria-hidden="true"></i>
    </summary>
    <div class="absolute z-30 mt-2 min-w-44 rounded-lg border border-border bg-surface p-1 shadow-lg {{ $align === 'start' ? 'start-0' : 'end-0' }}">
        {{ $slot }}
    </div>
</details>
