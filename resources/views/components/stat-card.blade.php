@props(['title', 'value', 'icon' => 'chart-column-increasing', 'description' => null])
<x-card {{ $attributes }}>
    <div class="flex items-center justify-between gap-3">
        <p class="text-sm font-medium text-text-secondary">{{ $title }}</p>
        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary/10 text-primary-hover"><i data-lucide="{{ $icon }}" class="h-5 w-5"></i></span>
    </div>
    <p class="mt-3 text-3xl font-bold text-text-primary">{{ $value }}</p>
    @if($description)<p class="mt-1 text-xs text-text-secondary">{{ $description }}</p>@endif
</x-card>
