@extends('layouts.hackathons')

@section('title', 'إعداد استمارة التسجيل')

@section('content')

<x-hackathons.page-heading
    title="إعداد استمارة التسجيل"
    description="حددي البيانات التي سيطلبها النظام من المشاركين."
/>

<x-hackathons.steps-nav
    :hackathon="$hackathon"
    :current="6"
/>

@php
    $fields = old(
        'fields',
        $hackathon->formFields->map(fn ($field) => [
            'id' => $field->id,
            'label' => $field->label,
            'type' => $field->type,
            'is_required' => $field->is_required ? 1 : 0,
        ])->toArray()
    );
@endphp

<form
    method="POST"
    action="{{ route('hackathons.form.update', $hackathon) }}"
    class="overflow-hidden rounded-2xl border border-border
           bg-surface shadow-sm"
>
    @csrf
    @method('PUT')

    <div class="flex items-center justify-between
                border-b border-border bg-background/80 p-5 sm:p-7">

        <div class="flex items-center gap-3">
            <span class="flex size-12 items-center justify-center
                         rounded-xl bg-secondary/10 text-secondary">
                <i data-lucide="clipboard-list" class="size-6"></i>
            </span>

            <div>
                <h2 class="text-xl font-extrabold">
                    إعداد استمارة التسجيل
                </h2>
                <p class="mt-1 text-sm text-text-secondary">
                    الخطوة الأخيرة من إعداد الهاكاثون.
                </p>
            </div>
        </div>

        <span class="rounded-lg bg-primary/10 px-3 py-1.5
                     text-xs font-bold text-primary">
            الخطوة 6 من 6
        </span>
    </div>

    <div class="space-y-7 p-5 sm:p-7">

        @if(session('success'))
            <div class="rounded-xl bg-success/10 p-4 text-sm text-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="rounded-xl bg-error/10 p-4 text-sm text-error">
                <ul class="list-inside list-disc">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- الحقول الثابتة --}}
        <section class="space-y-4">

            <h3 class="text-lg font-extrabold text-dark">
                بيانات قائد الفريق
            </h3>

            <p class="text-sm text-text-secondary">
                هذه الحقول ثابتة ويطلبها النظام تلقائيًا من قائد الفريق.
            </p>

            <div class="grid gap-3 sm:grid-cols-2">
                @foreach([
                    'الاسم الكامل',
                    'البريد الإلكتروني',
                    'رقم الهاتف',
                    'العمر',
                    'الجنس',
                    'الحالة الأكاديمية أو المهنية',
                    'التخصص',
                    'المهارات',
                ] as $label)

                    <div class="flex items-center justify-between
                                rounded-lg border border-border
                                bg-background p-3">

                        <span class="text-sm font-bold">
                            {{ $label }}
                        </span>

                        <span class="rounded-md bg-primary/10
                                     px-2 py-1 text-xs text-primary">
                            ثابت
                        </span>
                    </div>

                @endforeach
            </div>
        </section>

        <div class="border-t border-border"></div>

        {{-- بيانات الفريق --}}
      {{-- بيانات الفريق وأعضائه --}}
<section class="overflow-hidden rounded-xl border border-border bg-surface">

    {{-- عنوان القسم --}}
    <div class="flex items-center justify-between gap-3
                border-b border-border bg-background/50 p-4">

        <div class="flex items-center gap-3">

            <span class="flex size-10 items-center justify-center
                         rounded-lg bg-primary/10 text-primary">
                <i data-lucide="users" class="size-5"></i>
            </span>

            <h3 class="text-lg font-extrabold text-dark">
                بيانات الفريق وأعضائه
            </h3>

        </div>

        <span class="flex items-center gap-1
                     rounded-lg bg-background px-3 py-1.5
                     text-xs font-bold text-dark">

            <i data-lucide="lock-keyhole" class="size-3.5"></i>
            ثابت

        </span>

    </div>

    {{-- محتوى القسم --}}
    <div class="space-y-5 p-4 sm:p-5">

        {{-- اسم الفريق --}}
        <div class="grid gap-3 md:grid-cols-2">

            <div class="flex min-h-12 items-center justify-between
                        rounded-lg border border-border
                        bg-background px-4 py-3">

                <span class="text-sm font-bold text-dark">
                    اسم الفريق
                    <span class="text-error">*</span>
                </span>

            </div>

        </div>

        {{-- بطاقة عضو الفريق --}}
        <div class="rounded-xl border border-border p-4">

            <div class="mb-4 flex flex-wrap items-center
                        justify-between gap-3">

                <h4 class="font-extrabold text-dark">
                    بطاقة عضو الفريق
                </h4>

                <span class="inline-flex items-center gap-1.5
                             rounded-lg bg-primary/10
                             px-3 py-1.5 text-xs font-bold text-primary">

                    <i data-lucide="zap" class="size-4"></i>

                    تتكرر حسب حجم الفريق

                </span>

            </div>

            {{-- الحقول الثابتة للعضو --}}
            <div class="grid gap-3 md:grid-cols-2">

                {{-- الاسم الكامل --}}
                <div class="flex min-h-12 items-center justify-between
                            rounded-lg border border-border
                            bg-background px-4 py-3">

                    <span class="text-sm font-bold text-dark">
                        الاسم الكامل
                        <span class="text-error">*</span>
                    </span>

                </div>

                {{-- الجنس --}}
                <div class="flex min-h-12 items-center justify-between
                            rounded-lg border border-border
                            bg-background px-4 py-3">

                    <span class="text-sm font-bold text-dark">
                        الجنس
                        <span class="text-error">*</span>
                    </span>

                </div>

                {{-- العمر --}}
                <div class="flex min-h-12 items-center justify-between
                            rounded-lg border border-border
                            bg-background px-4 py-3">

                    <span class="text-sm font-bold text-dark">
                        العمر
                        <span class="text-error">*</span>
                    </span>

                </div>

                {{-- التخصص --}}
                <div class="flex min-h-12 items-center justify-between
                            rounded-lg border border-border
                            bg-background px-4 py-3">

                    <span class="text-sm font-bold text-dark">
                        التخصص
                        <span class="text-error">*</span>
                    </span>

                    <span class="text-xs text-text-secondary">
                        اختيار واحد وإضافة
                    </span>

                </div>

                {{-- المهارات --}}
                <div class="flex min-h-12 items-center justify-between
                            rounded-lg border border-border
                            bg-background px-4 py-3 md:col-span-2">

                    <span class="text-sm font-bold text-dark">
                        المهارات
                        <span class="text-error">*</span>
                    </span>

                    <span class="text-xs text-text-secondary">
                        اختيار متعدد وإضافة
                    </span>

                </div>

            </div>

        </div>

        <p class="text-sm text-text-secondary">
            سيتم إنشاء بطاقة لكل عضو عند تسجيل الفريق،
            وفق الحد الأدنى والأقصى المحددين في شروط المشاركة،
            ويُحتسب قائد الفريق ضمن العدد.
        </p>

    </div>

</section>

        <div class="border-t border-border"></div>

        {{-- فكرة المشروع --}}
        <section class="space-y-4">

            <h3 class="text-lg font-extrabold text-dark">
                وصف فكرة المشروع
            </h3>

            <div class="flex flex-wrap items-center justify-between
                        gap-4 rounded-xl border border-border p-4">

                <div>
                    <p class="font-bold">
                        إظهار حقل فكرة المشروع
                    </p>

                    <p class="mt-1 text-sm text-text-secondary">
                        عند التفعيل سيطلب من الفريق وصف فكرة مشروعه.
                    </p>
                </div>

                <input
                    type="hidden"
                    name="require_project_idea"
                    value="0"
                >

                <label class="flex cursor-pointer items-center gap-2">
                    <input
                        type="checkbox"
                        name="require_project_idea"
                        value="1"
                        @checked(old(
                            'require_project_idea',
                            $hackathon->require_project_idea
                        ))
                        class="size-5 accent-primary"
                    >
                    <span class="text-sm font-bold">تفعيل</span>
                </label>

            </div>
        </section>

        <div class="border-t border-border"></div>

        {{-- الأسئلة المخصصة --}}
        <section class="space-y-4">

            <div class="flex flex-wrap items-center justify-between gap-2">

                <div>
                    <h3 class="text-lg font-extrabold text-dark">
                        أسئلة إضافية
                    </h3>

                    <p class="mt-1 text-sm text-text-secondary">
                        أضيفي أسئلة خاصة بهذا الهاكاثون.
                    </p>
                </div>

                <span class="text-sm text-text-secondary">
                    عدد الأسئلة:
                    <strong id="fields-count">0</strong>
                </span>
            </div>

            <div id="fields-container" class="space-y-4">

                @foreach($fields as $index => $field)

                    <div class="custom-field rounded-xl
                                border border-border p-4">

                        <div class="mb-4 flex items-center justify-between">

                            <h4 class="field-title font-bold">
                                سؤال {{ $loop->iteration }}
                            </h4>

                            <button
                                type="button"
                                onclick="removeField(this)"
                                class="rounded-lg p-2 text-error
                                       hover:bg-error/10"
                                aria-label="حذف السؤال"
                            >
                                <i data-lucide="trash-2" class="size-5"></i>
                            </button>
                        </div>

                        <input
                            type="hidden"
                            data-field="id"
                            name="fields[{{ $index }}][id]"
                            value="{{ $field['id'] ?? '' }}"
                        >

                        <div class="grid gap-4 sm:grid-cols-2">

                            <div>
                                <label class="mb-2 block text-sm font-bold">
                                    نص السؤال
                                </label>

                                <input
                                    type="text"
                                    data-field="label"
                                    name="fields[{{ $index }}][label]"
                                    value="{{ $field['label'] ?? '' }}"
                                    maxlength="255"
                                    required
                                    class="w-full rounded-lg border
                                           border-border p-3"
                                    placeholder="مثال: لماذا ترغب في المشاركة؟"
                                >
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-bold">
                                    نوع الإجابة
                                </label>

                                <select
                                    data-field="type"
                                    name="fields[{{ $index }}][type]"
                                    class="w-full rounded-lg border
                                           border-border bg-white p-3"
                                >
                                    <option value="text"
                                        @selected(($field['type'] ?? '') === 'text')>
                                        نص قصير
                                    </option>

                                    <option value="textarea"
                                        @selected(($field['type'] ?? '') === 'textarea')>
                                        نص طويل
                                    </option>
                                </select>
                            </div>
                        </div>

                        <label class="mt-4 flex items-center gap-2 text-sm">
                            <input
                                type="hidden"
                                data-field="required-hidden"
                                value="0"
                            >

                            <input
                                type="checkbox"
                                data-field="is_required"
                                name="fields[{{ $index }}][is_required]"
                                value="1"
                                @checked($field['is_required'] ?? true)
                                class="size-4 accent-primary"
                            >

                            إجابة إجبارية
                        </label>

                    </div>

                @endforeach
            </div>

            <button
                type="button"
                id="add-field-btn"
                onclick="addField()"
                class="flex w-full items-center justify-center gap-2
                       rounded-xl border-2 border-dashed
                       border-secondary/30 bg-secondary/5
                       p-4 font-bold text-secondary
                       hover:border-secondary"
            >
                <i data-lucide="plus" class="size-5"></i>
                إضافة سؤال
            </button>

        </section>
{{-- تأكيد المشاركة والموافقة على الشروط --}}
<section class="overflow-hidden rounded-xl border border-border bg-surface">

    {{-- عنوان القسم --}}
    <div class="flex flex-wrap items-center justify-between gap-3
                border-b border-border bg-background/50 p-4">

        <div class="flex items-center gap-3">

            <span class="flex size-10 items-center justify-center
                         rounded-lg bg-primary/10 text-primary">
                <i data-lucide="shield-check" class="size-5"></i>
            </span>

            <h3 class="text-lg font-extrabold text-dark">
                تأكيد المشاركة والموافقة على الشروط
            </h3>

        </div>

        <span class="inline-flex items-center gap-1.5 rounded-lg
                     bg-background px-3 py-1.5 text-xs font-bold text-dark">
            <i data-lucide="lock-keyhole" class="size-4"></i>
            ثابت
        </span>

    </div>

    <div class="space-y-6 p-4 sm:p-5">

        {{-- سؤال تأكيد المشاركة --}}
        <div class="space-y-3">

            <p class="text-sm font-bold leading-7 text-dark">
                هل تؤكد استعدادك أنت وجميع أعضاء فريقك للمشاركة
                في الهاكاثون والالتزام بمواعيده ومراحله حتى نهايته
                في حال قبولكم؟

                <span class="text-error">*</span>
            </p>

            {{-- معاينة خيارات الإجابة --}}
            <div class="grid max-w-sm grid-cols-2 gap-3">

                <div class="flex min-h-11 items-center gap-3 rounded-lg
                            border border-border bg-background px-4">

                    <span class="size-4 rounded-full border-2 border-border
                                 bg-white"></span>

                    <span class="text-sm font-bold text-dark">
                        نعم
                    </span>

                </div>

                <div class="flex min-h-11 items-center gap-3 rounded-lg
                            border border-border bg-background px-4">

                    <span class="size-4 rounded-full border-2 border-border
                                 bg-white"></span>

                    <span class="text-sm font-bold text-dark">
                        لا
                    </span>

                </div>

            </div>

        </div>

        <div class="border-t border-border"></div>

        {{-- الموافقة على شروط المشاركة --}}
        <div class="space-y-3">

            <p class="text-sm font-bold text-dark">
                الموافقة على شروط المشاركة
                <span class="text-error">*</span>
            </p>

            <div class="flex min-h-12 items-center gap-3 rounded-lg
                        border border-border bg-background px-4 py-3">

                <span class="flex size-5 shrink-0 items-center justify-center
                             rounded border border-border bg-white">
                </span>

                <span class="text-sm text-dark">
                    أوافق على شروط المشاركة الخاصة بهذا الهاكاثون.
                </span>

            </div>

            <p class="text-xs text-text-secondary">
                سيُطلب من قائد الفريق تأكيد الاستعداد والموافقة
                على شروط المشاركة قبل إرسال طلب التسجيل.
            </p>

        </div>

    </div>

</section>
        <div class="rounded-xl bg-info/5 p-4 text-sm text-text-secondary">
            تظهر للمشارك أيضًا حقول تأكيد المشاركة
            والموافقة على الشروط، وهي حقول ثابتة.
        </div>

    </div>

    <div class="flex flex-wrap items-center justify-between gap-3
                border-t border-border px-5 py-4 sm:px-7">

        <x-button
            variant="outline"
            :href="route('hackathons.conditions.edit', $hackathon)"
            iconStart="arrow-right"
        >
            السابق
        </x-button>

        @if($hackathon->status === 'draft')
            <x-button type="submit" iconEnd="save">
                حفظ إعدادات الاستمارة
            </x-button>
        @endif
    </div>
</form>

{{-- قالب سؤال جديد --}}
<template id="field-template">
    <div class="custom-field rounded-xl border border-border p-4">

        <div class="mb-4 flex items-center justify-between">
            <h4 class="field-title font-bold">سؤال جديد</h4>

            <button
                type="button"
                onclick="removeField(this)"
                class="rounded-lg p-2 text-error hover:bg-error/10"
                aria-label="حذف السؤال"
            >
                <i data-lucide="trash-2" class="size-5"></i>
            </button>
        </div>

        <input type="hidden" data-field="id" value="">

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-bold">نص السؤال</label>
                <input
                    type="text"
                    data-field="label"
                    required
                    maxlength="255"
                    placeholder="اكتبي السؤال"
                    class="w-full rounded-lg border border-border p-3"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">نوع الإجابة</label>
                <select
                    data-field="type"
                    class="w-full rounded-lg border border-border bg-white p-3"
                >
                    <option value="text">نص قصير</option>
                    <option value="textarea">نص طويل</option>
                </select>
            </div>
        </div>

        <label class="mt-4 flex items-center gap-2 text-sm">
            <input
                type="checkbox"
                data-field="is_required"
                value="1"
                checked
                class="size-4 accent-primary"
            >
            إجابة إجبارية
        </label>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('fields-container');
    const template = document.getElementById('field-template');
    const addButton = document.getElementById('add-field-btn');
    const counter = document.getElementById('fields-count');

    function refreshFields() {
        const cards = container.querySelectorAll('.custom-field');

        cards.forEach((card, index) => {
            card.querySelector('.field-title').textContent =
                `سؤال ${index + 1}`;

            for (const key of ['id', 'label', 'type']) {
                card.querySelector(`[data-field="${key}"]`).name =
                    `fields[${index}][${key}]`;
            }

            const checkbox = card.querySelector(
                '[data-field="is_required"]'
            );

            checkbox.name = `fields[${index}][is_required]`;

            // ضمان إرسال 0 عند عدم تحديد إجابة إجبارية
            let hidden = card.querySelector(
                '[data-field="required-hidden"]'
            );

            if (!hidden) {
                hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.dataset.field = 'required-hidden';
                hidden.value = '0';
                checkbox.before(hidden);
            }

            hidden.name = `fields[${index}][is_required]`;
        });

        counter.textContent = cards.length;
        addButton.disabled = cards.length >= 10;
    }

    window.addField = function () {
        if (container.querySelectorAll('.custom-field').length >= 10) {
            return;
        }

        container.appendChild(
            template.content.cloneNode(true)
        );

        refreshFields();

        container.lastElementChild
            .querySelector('[data-field="label"]')
            .focus();

        window.lucide?.createIcons();
    };

    window.removeField = function (button) {
        button.closest('.custom-field').remove();
        refreshFields();
    };

    refreshFields();
});
</script>

@endsection