@extends('layouts.hackathons')

@section('title', 'شروط المشاركة')

@section('content')

<x-hackathons.page-heading
    title="شروط المشاركة"
    description="حدّد الفئات المستهدفة والأعمار والتخصصات وحجم الفرق."
/>

<x-hackathons.steps-nav
    :hackathon="$hackathon"
    :current="5"
/>

@php
    $majors = old('target_majors', $hackathon->target_majors ?? []);
@endphp

<form
    action="{{ route('hackathons.conditions.update', $hackathon) }}"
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
                <i data-lucide="users" class="size-6"></i>
            </span>

            <div>
                <h2 class="text-xl font-extrabold text-dark">
                    شروط المشاركة
                </h2>

                <p class="mt-1 text-sm text-text-secondary">
                    حدّد شروط قبول المشاركين والفرق في الهاكاثون.
                </p>
            </div>

        </div>

        <span class="rounded-lg bg-primary/10 px-3 py-1.5
                     text-xs font-bold text-primary">
            الخطوة 5 من 6
        </span>

    </div>

    <div class="space-y-7 p-5 sm:p-7">

        @if(session('success'))
            <div class="rounded-xl border border-success/20
                        bg-success/10 p-4 text-sm text-success">
                {{ session('success') }}
            </div>
        @endif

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

        {{-- الفئات والأعمار --}}
        <section class="space-y-5">

            <div class="flex items-center gap-2">
                <i data-lucide="users" class="size-5 text-primary"></i>
                <h3 class="font-extrabold text-dark">
                    الفئات والأعمار المستهدفة
                </h3>
            </div>

            <div>
                <x-input
                    name="target_audience"
                    label="الفئات المستهدفة"
                    :value="$hackathon->target_audience"
                    placeholder="مثال: طلبة الجامعات والخريجون"
                    required
                />

                <p class="mt-1 text-xs text-text-secondary">
                    تُحفظ الفئات المستهدفة كنص عادي.
                </p>
            </div>

            <div class="grid gap-5 md:grid-cols-2">

                <x-input
                    name="min_age"
                    type="number"
                    min="1"
                    label="الحد الأدنى للعمر"
                    :value="$hackathon->min_age"
                    placeholder="مثال: 18"
                    required
                />

                <x-input
                    name="max_age"
                    type="number"
                    min="1"
                    label="الحد الأقصى للعمر"
                    :value="$hackathon->max_age"
                    placeholder="مثال: 35"
                    required
                />

            </div>

        </section>

        <div class="border-t border-border"></div>

        {{-- التخصصات --}}
        <section class="space-y-4">

            <div class="flex flex-wrap items-center justify-between gap-3">

                <div>
                    <h3 class="font-extrabold text-dark">
                        التخصصات المستهدفة
                    </h3>

                    <p class="mt-1 text-sm text-text-secondary">
                        أضيفي التخصصات المسموح لها بالمشاركة.
                    </p>
                </div>

                <span class="rounded-lg bg-secondary/10 px-3 py-2
                             text-sm font-bold text-secondary">
                    عدد التخصصات:
                    <span id="majors-count">0</span>
                </span>

            </div>

            <div id="majors-container" class="space-y-3">

                @foreach($majors as $index => $major)
                    <div class="major-row flex items-center gap-3
                                rounded-xl border border-border
                                bg-background p-3">

                        <span class="flex size-10 shrink-0 items-center
                                     justify-center rounded-lg
                                     bg-secondary/10 text-secondary">
                            <i data-lucide="graduation-cap" class="size-5"></i>
                        </span>

                        <input
                            type="text"
                            name="target_majors[{{ $index }}]"
                            value="{{ $major }}"
                            maxlength="255"
                            required
                            placeholder="مثال: علوم الحاسوب"
                            aria-label="اسم التخصص"
                            class="major-input min-h-11 min-w-0 flex-1 rounded-lg
                                   border border-border bg-white px-3
                                   text-sm focus:border-primary focus:outline-none"
                        >

                        <button
                            type="button"
                            onclick="removeMajor(this)"
                            aria-label="حذف التخصص"
                            class="rounded-lg p-2 text-error hover:bg-error/10"
                        >
                            <i data-lucide="trash-2" class="size-5"></i>
                        </button>

                    </div>
                @endforeach

            </div>

            <button
                type="button"
                id="add-major-btn"
                onclick="addMajor()"
                class="flex w-full items-center justify-center gap-2
                       rounded-xl border-2 border-dashed
                       border-secondary/30 bg-secondary/5
                       p-4 font-bold text-secondary
                       hover:border-secondary hover:bg-secondary/10"
            >
                <i data-lucide="plus" class="size-5"></i>
                إضافة تخصص جديد
            </button>

        </section>

        <div class="border-t border-border"></div>

        {{-- حجم الفريق --}}
        <section class="space-y-5">

            <div class="flex items-center gap-2">
                <i data-lucide="users-round" class="size-5 text-primary"></i>

                <h3 class="font-extrabold text-dark">
                    حجم الفريق
                </h3>
            </div>

            <div class="grid gap-5 md:grid-cols-2">

                <x-input
                    name="min_team_members"
                    label="الحد الأدنى لأعضاء الفريق"
                    type="number"
                    min="2"
                    :value="$hackathon->min_team_members"
                    placeholder="مثال: 2"
                    required
                />

                <x-input
                    name="max_team_members"
                    label="الحد الأقصى لأعضاء الفريق"
                    type="number"
                    min="2"
                    :value="$hackathon->max_team_members"
                    placeholder="مثال: 5"
                    required
                />

            </div>

            <p class="text-xs text-text-secondary">
                قائد الفريق محسوب ضمن عدد الأعضاء.
            </p>

        </section>

        <div class="border-t border-border"></div>

        {{-- الشروط الإضافية --}}
        <section class="space-y-4">

            <div class="flex items-center gap-2">
                <i data-lucide="clipboard-check"
                   class="size-5 text-primary"></i>

                <h3 class="font-extrabold text-dark">
                    شروط إضافية
                </h3>
            </div>

            <x-textarea
                name="additional_conditions"
                label="شروط المشاركة الإضافية (اختياري)"
                :value="$hackathon->additional_conditions"
                :rows="4"
                placeholder="مثال: الالتزام بحضور جميع مراحل الهاكاثون"
            />

        </section>

    </div>

    {{-- أزرار الصفحة --}}
    <div class="flex flex-wrap items-center justify-between gap-3
                border-t border-border bg-surface px-5 py-4 sm:px-7">

        <x-button
            variant="outline"
            :href="route('hackathons.prizes.edit', $hackathon)"
            iconStart="arrow-right"
        >
            السابق
        </x-button>

        <x-button type="submit" iconEnd="save">
            حفظ شروط المشاركة
        </x-button>

    </div>

</form>

{{-- قالب تخصص جديد --}}
<template id="major-template">

    <div class="major-row flex items-center gap-3
                rounded-xl border border-border bg-background p-3">

        <span class="flex size-10 shrink-0 items-center
                     justify-center rounded-lg
                     bg-secondary/10 text-secondary">

            <i data-lucide="graduation-cap" class="size-5"></i>

        </span>

        <input
            type="text"
            maxlength="255"
            required
            placeholder="مثال: الهندسة"
            aria-label="اسم التخصص"
            class="major-input min-h-11 min-w-0 flex-1
                   rounded-lg border border-border
                   bg-white px-3 text-sm
                   focus:border-primary focus:outline-none"
        >

        <button
            type="button"
            onclick="removeMajor(this)"
            aria-label="حذف التخصص"
            class="rounded-lg p-2 text-error hover:bg-error/10"
        >
            <i data-lucide="trash-2" class="size-5"></i>
        </button>

    </div>

</template>

<script>
    const majorsContainer = document.getElementById('majors-container');
    const majorTemplate = document.getElementById('major-template');

    function updateMajors() {
        const rows = majorsContainer.querySelectorAll('.major-row');

        rows.forEach((row, index) => {
            row.querySelector('.major-input').name =
                `target_majors[${index}]`;
        });

        document.getElementById('majors-count').textContent =
            rows.length;

        document.getElementById('add-major-btn').disabled =
            rows.length >= 30;
    }

    function addMajor() {
        if (majorsContainer.querySelectorAll('.major-row').length >= 30) {
            return;
        }

        majorsContainer.appendChild(
            majorTemplate.content.cloneNode(true)
        );

        updateMajors();

        majorsContainer.lastElementChild
            .querySelector('input')
            .focus();

        if (window.lucide) {
            window.lucide.createIcons();
        }
    }

    function removeMajor(button) {
        button.closest('.major-row').remove();
        updateMajors();
    }

    if (!majorsContainer.querySelector('.major-row')) {
        addMajor();
    } else {
        updateMajors();
    }
</script>

@endsection