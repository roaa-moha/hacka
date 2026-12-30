@extends('layouts.hackathons')
@section('title', 'إنشاء هاكاثون جديد')
@section('content')
    <x-hackathons.page-heading title="إنشاء هاكاثون جديد" description="ابدأ بإدخال المعلومات الأساسية، وسنضيف بقية الخطوات لاحقًا." />
    <x-hackathons.steps-nav />
    <form action="{{ route('hackathons.store') }}" method="POST" enctype="multipart/form-data" class="overflow-hidden rounded-2xl border border-border bg-surface shadow-sm">
        @csrf
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border bg-background/80 p-5 sm:p-7">
            <div class="flex items-center gap-3">
                <span class="flex size-12 items-center justify-center rounded-xl bg-primary/10 text-primary"><i data-lucide="info" class="size-6"></i></span>
                <div><h2 class="text-xl font-extrabold">المعلومات الأساسية</h2><p class="mt-1 text-sm text-text-secondary">عرّف بالهاكاثون وحدّد الموعد والمكان.</p></div>
            </div>
            <span class="rounded-lg bg-primary/10 px-3 py-1.5 text-xs font-bold text-primary">الخطوة 1 من 6</span>
        </div>
        <div class="p-5 sm:p-7">@include('hackathons.form')</div>
        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-border bg-surface px-5 py-4 sm:px-7">
            <x-button variant="outline" :href="route('hackathons.index')">إلغاء</x-button>
            <x-button type="submit" iconEnd="save">حفظ المعلومات الأساسية</x-button>
        </div>
    </form>
@endsection
