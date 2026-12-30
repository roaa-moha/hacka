@props(['icon' => 'inbox', 'title' => 'لا توجد بيانات', 'description' => null])
<div {{ $attributes->class(['flex flex-col items-center justify-center rounded-xl border border-dashed border-border bg-surface px-6 py-12 text-center']) }}>
    <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-primary/10 text-primary-hover">
        <i data-lucide="{{ $icon }}" class="h-6 w-6" aria-hidden="true"></i>
    </div>
    <h3 class="text-base font-semibold text-text-primary">{{ $title }}</h3>
    @if($description)<p class="mt-1 max-w-sm text-sm text-text-secondary">{{ $description }}</p>@endif
    @if(trim((string)$slot))<div class="mt-4">{{ $slot }}</div>@endif
</div>
