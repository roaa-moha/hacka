@props(['title', 'description' => ''])
<div class="mb-6">
    <div class="mb-3 flex items-center gap-2 text-sm text-text-secondary">
        <a href="{{ route('hackathons.index') }}" class="hover:text-primary">الهاكاثونات</a>
        <span>‹</span>
        <span class="font-semibold text-text-primary">{{ $title }}</span>
    </div>
    <h1 class="text-2xl font-extrabold leading-tight text-dark sm:text-3xl">{{ $title }}</h1>
    @if($description)<p class="mt-2 text-sm text-text-secondary sm:text-base">{{ $description }}</p>@endif
</div>
