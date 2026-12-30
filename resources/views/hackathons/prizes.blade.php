@extends('layouts.hackathons')

@section('title', 'جوائز الهاكاثون')

@section('content')

<x-hackathons.page-heading
    title="جوائز الهاكاثون"
    description="حدّد الجوائز المقدمة للفرق الفائزة."
/>

<x-hackathons.steps-nav
    :hackathon="$hackathon"
    :current="4"
/>

@php
    $prizes = old('prizes', $hackathon->prizes ?? []);

    $positions = [
        'الأول',
        'الثاني',
        'الثالث',
        'الرابع',
        'الخامس',
        'السادس',
        'السابع',
        'الثامن',
        'التاسع',
        'العاشر',
    ];
@endphp

<form
    action="{{ route('hackathons.prizes.update', $hackathon) }}"
    method="POST"
    class="overflow-hidden rounded-2xl border border-border bg-surface shadow-sm"
>
    @csrf
    @method('PUT')

    {{-- عنوان الصفحة --}}
    <div class="flex flex-wrap items-center justify-between gap-3
                border-b border-border bg-background/80 p-5 sm:p-7">

        <div class="flex items-center gap-3">

            <span class="flex size-12 items-center justify-center
                         rounded-xl bg-secondary/10 text-secondary">
                <i data-lucide="trophy" class="size-6"></i>
            </span>

            <div>
                <h2 class="text-xl font-extrabold text-dark">
                    الجوائز
                </h2>

                <p class="mt-1 text-sm text-text-secondary">
                    أضف مراكز الفائزين ووصف الجائزة لكل مركز.
                </p>
            </div>
        </div>

        <span class="rounded-lg bg-primary/10 px-3 py-1.5
                     text-xs font-bold text-primary">
            الخطوة 4 من 6
        </span>

    </div>

    {{-- المحتوى --}}
    <div class="space-y-6 p-5 sm:p-7">

        @if ($errors->any())
            <div class="rounded-xl border border-error/20
                        bg-error/5 p-4 text-sm text-error">

                <p class="font-bold">
                    يرجى تصحيح الأخطاء التالية:
                </p>

                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-3">

            <div>
                <h3 class="text-base font-extrabold text-dark">
                    مراكز الجوائز
                </h3>

                <p class="mt-1 text-sm text-text-secondary">
                    تُرتب المراكز تلقائيًا من الأول إلى الأخير.
                </p>
            </div>

            <span class="rounded-lg bg-background px-3 py-2
                         text-sm text-text-secondary">

                عدد الجوائز:
                <strong id="prizes-count" class="text-primary">0</strong>

            </span>

        </div>

        {{-- بطاقات الجوائز --}}
        <div id="prizes-container" class="space-y-4">

            @foreach ($prizes as $index => $prize)

                <div class="prize-card rounded-xl border border-border
                            bg-surface p-4 sm:p-5">

                    <div class="mb-4 flex items-center
                                justify-between gap-3">

                        <div class="flex items-center gap-3">

                            <span class="prize-icon flex size-11
                                         items-center justify-center
                                         rounded-xl bg-warning/10 text-warning">
                                <i data-lucide="trophy" class="size-5"></i>
                            </span>

                            <div>
                                <p class="text-xs text-text-secondary">
                                    جائزة الفائزين
                                </p>

                                <h3 class="prize-title font-extrabold text-dark">
                                    المركز {{ $positions[$index] ?? ($index + 1) }}
                                </h3>
                            </div>

                        </div>

                        <button
                            type="button"
                            class="rounded-lg p-2 text-error
                                   transition hover:bg-error/10"
                            onclick="removePrize(this)"
                            aria-label="حذف الجائزة"
                        >
                            <i data-lucide="trash-2" class="size-5"></i>
                        </button>

                    </div>

                    <label class="mb-1.5 block text-sm font-bold text-dark">
                        وصف الجائزة
                        <span class="text-error">*</span>
                    </label>

                    <textarea
                        name="prizes[{{ $index }}][description]"
                        rows="3"
                        maxlength="2000"
                        required
                        placeholder="مثال: 10000 دينار ليبي وشهادة تقدير"
                        class="prize-description w-full rounded-lg
                               border border-border bg-surface
                               px-3.5 py-3 text-sm text-text-primary
                               placeholder:text-text-secondary
                               outline-none focus:border-primary
                               focus:ring-2 focus:ring-primary/10"
                    >{{ $prize['description'] ?? '' }}</textarea>

                </div>

            @endforeach

        </div>

        {{-- إضافة جائزة --}}
        <button
            type="button"
            id="add-prize-btn"
            onclick="addPrize()"
            class="flex w-full items-center justify-center gap-2
                   rounded-xl border-2 border-dashed
                   border-secondary/30 bg-secondary/5 p-4
                   font-bold text-secondary transition
                   hover:border-secondary hover:bg-secondary/10"
        >
            <i data-lucide="plus" class="size-5"></i>
            إضافة مركز جديد
        </button>

        <div class="rounded-xl border border-info/20
                    bg-info/5 p-4 text-sm text-text-secondary">

            <div class="flex items-start gap-3">
                <i data-lucide="info"
                   class="mt-0.5 size-5 shrink-0 text-info"></i>

                <p>
                    يمكنك تحديد جائزة مالية أو عينية أو تدريبية،
                    أو الجمع بينها في وصف المركز.
                </p>
            </div>

        </div>

    </div>

    {{-- أزرار الصفحة --}}
    <div class="flex flex-wrap items-center justify-between gap-3
                border-t border-border px-5 py-4 sm:px-7">

        <x-button
            variant="outline"
            :href="route('hackathons.phases.edit', $hackathon)"
            iconStart="arrow-right"
        >
            السابق
        </x-button>

        <x-button type="submit" iconEnd="save">
            حفظ الجوائز
        </x-button>

    </div>

</form>

{{-- قالب إضافة جائزة جديدة --}}
<template id="prize-template">

    <div class="prize-card rounded-xl border border-border
                bg-surface p-4 sm:p-5">

        <div class="mb-4 flex items-center justify-between gap-3">

            <div class="flex items-center gap-3">

                <span class="prize-icon flex size-11 items-center
                             justify-center rounded-xl
                             bg-warning/10 text-warning">
                    <i data-lucide="trophy" class="size-5"></i>
                </span>

                <div>
                    <p class="text-xs text-text-secondary">
                        جائزة الفائزين
                    </p>

                    <h3 class="prize-title font-extrabold text-dark">
                        مركز جديد
                    </h3>
                </div>

            </div>

            <button
                type="button"
                onclick="removePrize(this)"
                class="rounded-lg p-2 text-error hover:bg-error/10"
                aria-label="حذف الجائزة"
            >
                <i data-lucide="trash-2" class="size-5"></i>
            </button>

        </div>

        <label class="mb-1.5 block text-sm font-bold text-dark">
            وصف الجائزة <span class="text-error">*</span>
        </label>

        <textarea
            rows="3"
            maxlength="2000"
            required
            placeholder="مثال: 10000 دينار ليبي وشهادة تقدير"
            class="prize-description w-full rounded-lg
                   border border-border bg-surface
                   px-3.5 py-3 text-sm text-text-primary
                   outline-none focus:border-primary
                   focus:ring-2 focus:ring-primary/10"
        ></textarea>

    </div>

</template>

<script>
    const prizesContainer = document.getElementById('prizes-container');
    const prizeTemplate = document.getElementById('prize-template');

    const positionNames = [
        'الأول',
        'الثاني',
        'الثالث',
        'الرابع',
        'الخامس',
        'السادس',
        'السابع',
        'الثامن',
        'التاسع',
        'العاشر',
    ];

    function updatePrizes() {
        const cards = prizesContainer.querySelectorAll('.prize-card');

        cards.forEach((card, index) => {
            const position = positionNames[index] ?? (index + 1);

            card.querySelector('.prize-title').textContent =
                `المركز ${position}`;

            card.querySelector('.prize-description').name =
                `prizes[${index}][description]`;
        });

        document.getElementById('prizes-count').textContent =
            cards.length;

        document.getElementById('add-prize-btn').disabled =
            cards.length >= 20;
    }

    function addPrize() {
        if (prizesContainer.querySelectorAll('.prize-card').length >= 20) {
            return;
        }

        prizesContainer.appendChild(
            prizeTemplate.content.cloneNode(true)
        );

        updatePrizes();

        prizesContainer.lastElementChild
            .querySelector('textarea')
            .focus();

        if (window.lucide) {
            window.lucide.createIcons();
        }
    }

    function removePrize(button) {
        button.closest('.prize-card').remove();
        updatePrizes();
    }

    // بداية جديدة: أظهر بطاقة جائزة فارغة
    if (!prizesContainer.querySelector('.prize-card')) {
        addPrize();
    } else {
        updatePrizes();
    }
</script>

@endsection