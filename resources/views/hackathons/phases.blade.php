@extends('layouts.hackathons')

@section('title', 'المراحل والجدول الزمني')

@section('content')

<x-hackathons.page-heading
    title="المراحل والجدول الزمني"
    description="حدّد مواعيد مراحل الهاكاثون، من التسجيل حتى إعلان الفائزين."
/>

<x-hackathons.steps-nav
    :hackathon="$hackathon"
    :current="3"
/>

@php
    $phaseNames = [
        'registration' => 'الإطلاق والتسجيل',
        'screening' => 'الفرز والقبول',
        'mentoring' => 'الإرشاد وبدء العمل',
        'training' => 'التدريب وورش العمل',
        'judging' => 'التحكيم',
        'closing' => 'إعلان الفائزين والحفل الختامي',
    ];

    $phaseIcons = [
        'registration' => 'clipboard-list',
        'screening' => 'list-checks',
        'mentoring' => 'users',
        'training' => 'graduation-cap',
        'judging' => 'scale',
        'closing' => 'trophy',
    ];

    $savedPhases = $hackathon->phases->keyBy('phase_key');
@endphp

<form
    action="{{ route('hackathons.phases.update', $hackathon) }}"
    method="POST"
    class="overflow-hidden rounded-2xl border border-border bg-surface shadow-sm"
>
    @csrf
    @method('PUT')

    {{-- عنوان البطاقة --}}
    <div class="flex flex-wrap items-center justify-between gap-3
                border-b border-border bg-background/80 p-5 sm:p-7">

        <div class="flex items-center gap-3">
            <span class="flex size-12 items-center justify-center
                         rounded-xl bg-primary/10 text-primary">
                <i data-lucide="calendar-days" class="size-6"></i>
            </span>

            <div>
                <h2 class="text-xl font-extrabold">
                    المراحل والجدول الزمني
                </h2>

                <p class="mt-1 text-sm text-text-secondary">
                    لكل مرحلة تاريخ بداية ونهاية.
                </p>
            </div>
        </div>

        <span class="rounded-lg bg-primary/10 px-3 py-1.5
                     text-xs font-bold text-primary">
            الخطوة 3 من 6
        </span>
    </div>

    <div class="space-y-6 p-5 sm:p-7">

        @if($errors->any())
            <div class="rounded-xl border border-error/20
                        bg-error/5 p-4 text-sm text-error">

                <p class="font-bold">
                    يرجى تصحيح الأخطاء التالية:
                </p>

                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-xl border border-info/20
                    bg-info/5 p-4 text-sm text-text-primary">

            <div class="flex items-start gap-3">
                <i data-lucide="info"
                   class="mt-0.5 size-5 shrink-0 text-info"></i>

                <p>
                    المراحل مرتّبة زمنيًا، ويمكن أن يتداخل
                    التدريب مع الإرشاد.
                    مرحلة التدريب اختيارية ويمكن تعطيلها.
                </p>
            </div>

        </div>

        {{-- المراحل الست --}}
        <div class="relative space-y-4">

            @foreach($phaseNames as $key => $title)

                @php
                    $phase = $savedPhases->get($key);

                    $enabled = old(
                        "phases.$key.is_enabled",
                        $phase?->is_enabled ?? true
                    );

                    $startDate = old(
                        "phases.$key.start_date",
                        $phase?->start_date?->format('Y-m-d')
                    );

                    $endDate = old(
                        "phases.$key.end_date",
                        $phase?->end_date?->format('Y-m-d')
                    );
                @endphp

                <div
                    class="rounded-xl border border-border bg-surface
                           p-4 transition hover:border-primary/30 sm:p-5"
                >

                    <div class="mb-5 flex flex-wrap items-center
                                justify-between gap-3">

                        <div class="flex items-center gap-3">

                            <span class="flex size-11 items-center
                                         justify-center rounded-xl
                                         bg-primary/10 text-primary">

                                <i data-lucide="{{ $phaseIcons[$key] }}"
                                   class="size-5"></i>

                            </span>

                            <div>
                                <p class="text-xs font-semibold text-text-secondary">
                                    المرحلة {{ $loop->iteration }}
                                </p>

                                <h3 class="font-extrabold text-dark">
                                    {{ $title }}
                                </h3>
                            </div>

                        </div>

                        @if($key === 'training')

                            <label class="flex cursor-pointer
                                          items-center gap-3 text-sm font-bold">

                                <span>تفعيل التدريب</span>

                                <input
                                    type="hidden"
                                    name="phases[training][is_enabled]"
                                    value="0"
                                >

                                <input
                                    type="checkbox"
                                    id="training-enabled"
                                    name="phases[training][is_enabled]"
                                    value="1"
                                    @checked($enabled)
                                    class="size-5 accent-primary"
                                >

                            </label>

                        @else

                            <span class="rounded-lg bg-accent/10 px-3 py-1.5
                                         text-xs font-bold text-accent">
                                مرحلة أساسية
                            </span>

                        @endif

                    </div>

                    <div
                        @if($key === 'training')
                            id="training-dates"
                        @endif
                        class="grid gap-5 sm:grid-cols-2"
                    >

                        <x-input
                            type="date"
                            name="phases[{{ $key }}][start_date]"
                            label="تاريخ البداية"
                            :value="$startDate"
                        />

                        <x-input
                            type="date"
                            name="phases[{{ $key }}][end_date]"
                            label="تاريخ النهاية"
                            :value="$endDate"
                        />

                    </div>

                    @if($key === 'training')
                        <p class="mt-3 text-xs text-text-secondary">
                            التدريب اختياري، ويمكن تحديد مواعيد
                            متداخلة مع الإرشاد.
                        </p>
                    @endif

                </div>

            @endforeach

        </div>

    </div>

    {{-- الأزرار --}}
    <div class="flex flex-wrap items-center justify-between gap-3
                border-t border-border px-5 py-4 sm:px-7">

        <x-button
            variant="outline"
            :href="route('hackathons.tracks.edit', $hackathon)"
            iconStart="arrow-right"
        >
            السابق
        </x-button>

        <x-button type="submit" iconEnd="save">
            حفظ المراحل
        </x-button>

    </div>

</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('training-enabled');
    const dates = document.getElementById('training-dates');

    if (!toggle || !dates) return;

    function updateTraining() {
        const inputs = dates.querySelectorAll('input[type="date"]');

        inputs.forEach(input => {
            input.disabled = !toggle.checked;
        });

        dates.classList.toggle('opacity-40', !toggle.checked);
    }

    toggle.addEventListener('change', updateTraining);

    updateTraining();
});
</script>

@endsection