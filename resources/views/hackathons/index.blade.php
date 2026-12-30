@extends('layouts.hackathons')
@section('title', 'إدارة الهاكاثونات')
@section('content')
@php
    $user = auth()->user();
    $admin = $user->hasRole('Super Admin');
    $canCreate = $admin || $user->can('hackathons.create');
    $canEdit = $admin || $user->can('hackathons.update');
    $count = $hackathons->total();
@endphp
<section class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <div class="mb-2 flex items-center gap-2 text-sm text-text-secondary"><i data-lucide="layout-grid" class="size-4"></i> إدارة المحتوى</div>
        <h1 class="text-3xl font-extrabold text-dark">الهاكاثونات</h1>
        <p class="mt-2 text-sm leading-6 text-text-secondary">تابع هاكاثوناتك وأدر معلوماتها الأساسية من مكان واحد.</p>
    </div>
    @if($canCreate)
        <x-button :href="route('hackathons.create')" size="lg" iconStart="plus">إنشاء هاكاثون جديد</x-button>
    @endif
</section>
<div class="mb-6 grid gap-4 sm:grid-cols-3">
    <div class="rounded-2xl border border-border bg-surface p-5 shadow-sm">
        <span class="mb-3 flex size-10 items-center justify-center rounded-xl bg-primary/10 text-primary"><i data-lucide="calendar-days" class="size-5"></i></span>
        <p class="text-sm text-text-secondary">إجمالي الهاكاثونات</p><p class="mt-1 text-3xl font-extrabold text-dark">{{ $count }}</p>
    </div>
    <div class="rounded-2xl border border-border bg-surface p-5 shadow-sm">
        <span class="mb-3 flex size-10 items-center justify-center rounded-xl bg-warning/10 text-warning"><i data-lucide="file-pen-line" class="size-5"></i></span>
        <p class="text-sm text-text-secondary">المسودات في القائمة</p><p class="mt-1 text-3xl font-extrabold text-dark">{{ $hackathons->getCollection()->where('status', 'draft')->count() }}</p>
        <p class="mt-1 text-xs text-text-secondary">في الصفحة المعروضة</p>
    </div>
    <div class="rounded-2xl border border-border bg-surface p-5 shadow-sm">
        <span class="mb-3 flex size-10 items-center justify-center rounded-xl bg-success/10 text-success"><i data-lucide="check-circle-2" class="size-5"></i></span>
        <p class="text-sm text-text-secondary">المنشورة في القائمة</p><p class="mt-1 text-3xl font-extrabold text-dark">{{ $hackathons->getCollection()->where('status', 'published')->count() }}</p>
        <p class="mt-1 text-xs text-text-secondary">في الصفحة المعروضة</p>
    </div>
</div>
@if($hackathons->count())
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2"><h2 class="text-lg font-extrabold text-dark">جميع الهاكاثونات</h2><span class="rounded-full bg-primary/10 px-3 py-1 text-xs font-bold text-primary">{{ $count }} هاكاثون</span></div>
    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @foreach($hackathons as $hackathon)
            <article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-border bg-surface shadow-sm transition-all duration-200 hover:-translate-y-1 hover:border-primary/30 hover:shadow-lg">
                <div class="relative flex h-36 items-center justify-center overflow-hidden bg-linear-to-bl from-dark via-primary to-secondary p-5">
                    <div class="absolute -end-12 -top-12 size-40 rounded-full border border-white/15"></div>
                    <div class="absolute -bottom-20 -start-10 size-52 rounded-full border border-white/10"></div>
                    @if($hackathon->logo)
                        <div class="relative flex size-20 items-center justify-center overflow-hidden rounded-2xl bg-white p-2 shadow-lg"><img src="{{ asset('storage/' . $hackathon->logo) }}" class="size-full object-contain" alt="شعار {{ $hackathon->name }}" loading="lazy"></div>
                    @else
                        <div class="relative flex size-16 items-center justify-center rounded-2xl border border-white/20 bg-white/15 text-white"><i data-lucide="trophy" class="size-8"></i></div>
                    @endif
                    <span @class([
                        'absolute start-4 top-4 inline-flex rounded-full border border-white/20 px-3 py-1 text-xs font-bold backdrop-blur',
                        'bg-warning/90 text-dark' => $hackathon->status === 'draft',
                        'bg-success/90 text-white' => $hackathon->status === 'published',
                        'bg-white/90 text-dark' => !in_array($hackathon->status, ['draft', 'published']),
                    ])>{{ $hackathon->status === 'draft' ? 'مسودة' : ($hackathon->status === 'published' ? 'منشور' : $hackathon->status) }}</span>
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <div class="mb-3 flex flex-wrap gap-2">
                        <span class="max-w-full truncate rounded-lg bg-primary/10 px-2.5 py-1 text-xs font-bold text-primary">{{ $hackathon->type ?? 'غير محدد' }}</span>
                    </div>
                    <h3 class="mb-2 line-clamp-2 min-h-12 text-lg font-extrabold leading-6 text-dark">{{ $hackathon->name ?: 'هاكاثون بدون اسم' }}</h3>
                    <p class="mb-4 line-clamp-2 min-h-10 text-sm leading-5 text-text-secondary">{{ $hackathon->description ?: 'لم تُضف نبذة لهذا الهاكاثون بعد.' }}</p>
                    <div class="mt-auto space-y-3 border-t border-border pt-4 text-sm">
                        <div class="flex items-center gap-2 text-text-secondary"><i data-lucide="map-pin" class="size-4 shrink-0 text-primary"></i><span class="truncate">{{ $hackathon->location ?: 'لم يحدد المكان' }}</span></div>
                        <div class="flex items-center gap-2 text-text-secondary"><i data-lucide="calendar-range" class="size-4 shrink-0 text-primary"></i><span dir="ltr">{{ $hackathon->start_date?->format('Y/m/d') ?? '—' }} — {{ $hackathon->end_date?->format('Y/m/d') ?? '—' }}</span></div>
                        <div class="flex items-center gap-2 text-text-secondary"><i data-lucide="users" class="size-4 shrink-0 text-primary"></i><span>{{ $hackathon->target_participants ?? '—' }} مشارك مستهدف</span></div>
                    </div>
                    <div class="mt-5 flex items-center justify-between gap-2 border-t border-border pt-4">
                        @if($canEdit)
                            <x-button variant="primary" size="sm" iconStart="pencil" :href="route('hackathons.edit', $hackathon)">تعديل الهاكاثون</x-button>
                        @else
                            <span class="text-xs text-text-secondary">للعرض فقط</span>
                        @endif
                        <span class="max-w-[120px] truncate text-xs text-text-secondary" title="{{ $hackathon->organization?->type }}">جهة #{{ $hackathon->organization_id }}</span>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
    <div class="mt-8">{{ $hackathons->links() }}</div>
@else
    <div class="flex flex-col items-center rounded-2xl border border-dashed border-border bg-surface px-6 py-14 text-center">
        <span class="mb-4 flex size-16 items-center justify-center rounded-2xl bg-primary/10 text-primary"><i data-lucide="calendar-plus" class="size-8"></i></span>
        <h2 class="text-xl font-extrabold">لا توجد هاكاثونات حتى الآن</h2>
        <p class="mt-2 max-w-md text-sm leading-6 text-text-secondary">أضف أول هاكاثون وابدأ بمعلوماته الأساسية.</p>
        @if($canCreate)<div class="mt-5"><x-button iconStart="plus" :href="route('hackathons.create')">إنشاء أول هاكاثون</x-button></div>@endif
    </div>
@endif
@endsection
