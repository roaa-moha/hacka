@extends('layouts.hackathons')

@section('title', 'مسارات الهاكاثون')

@section('content')

<x-hackathons.page-heading
    title="مسارات الهاكاثون"
    description="أضف المسارات التي يمكن للفرق المشاركة فيها."
/>

<x-hackathons.steps-nav :hackathon="$hackathon" :current="2" />

<form
    action="{{ route('hackathons.tracks.update', $hackathon) }}"
    method="POST"
    class="overflow-hidden rounded-2xl border border-border bg-surface shadow-sm"
>
    @csrf
    @method('PUT')

    {{-- رأس البطاقة --}}
    <div class="flex flex-wrap items-center justify-between gap-3
                border-b border-border bg-background/80 p-5 sm:p-7">

        <div class="flex items-center gap-3">

            <span class="flex size-12 items-center justify-center
                         rounded-xl bg-primary/10 text-primary">
                <i data-lucide="layers" class="size-6"></i>
            </span>

            <div>
                <h2 class="text-xl font-extrabold">
                    مسارات الهاكاثون
                </h2>

                <p class="mt-1 text-sm text-text-secondary">
                    حدد المجالات التي يمكن للفرق الاختيار منها.
                </p>
            </div>

        </div>

        <span class="rounded-lg bg-primary/10 px-3 py-1.5
                     text-xs font-bold text-primary">
            الخطوة 2 من 6
        </span>

    </div>

    {{-- محتوى الصفحة --}}
    <div class="space-y-5 p-5 sm:p-7">

        @if ($errors->any())
            <div class="rounded-xl border border-error/20
                        bg-error/5 p-4 text-sm text-error">

                <p class="font-bold">يرجى تصحيح الأخطاء التالية:</p>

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
                    المسارات
                </h3>

                <p class="mt-1 text-sm text-text-secondary">
                    يمكنك إضافة أكثر من مسار لكل هاكاثون.
                </p>
            </div>

            <span class="rounded-lg bg-background px-3 py-2
                         text-sm text-text-secondary">
                عدد المسارات:
                <strong id="tracks-count" class="text-primary">0</strong>
            </span>

        </div>

        @php
            $tracks = old(
                'tracks',
                $hackathon->tracks->map(fn ($track) => [
                    'name' => $track->name,
                    'description' => $track->description,
                ])->toArray()
            );
        @endphp

        {{-- قائمة المسارات --}}
        <div id="tracks-container" class="space-y-4">

            @foreach ($tracks as $index => $track)

                <div class="track-card rounded-xl border border-border
                            bg-surface p-5">

                    <div class="mb-5 flex items-center justify-between
                                border-b border-border pb-4">

                        <div class="flex items-center gap-3">

                            <span class="flex size-9 items-center justify-center
                                         rounded-lg bg-primary/10 text-primary">
                                <i data-lucide="layers" class="size-5"></i>
                            </span>

                            <h3 class="track-title font-bold text-dark">
                                المسار {{ $loop->iteration }}
                            </h3>

                        </div>

                        <button
                            type="button"
                            onclick="removeTrack(this)"
                            class="rounded-lg p-2 text-error
                                   transition hover:bg-error/10"
                            aria-label="حذف المسار"
                        >
                            <i data-lucide="trash-2" class="size-5"></i>
                        </button>

                    </div>

                    <div class="space-y-4">

                        <x-input
                            name="tracks[{{ $index }}][name]"
                            label="اسم المسار"
                            :value="$track['name'] ?? ''"
                            placeholder="مثال: الذكاء الاصطناعي"
                            required
                        />

                        <x-textarea
                            name="tracks[{{ $index }}][description]"
                            label="وصف المسار"
                            :value="$track['description'] ?? ''"
                            placeholder="اكتب وصفًا مختصرًا للمسار"
                            :rows="3"
                            required
                        />

                    </div>

                </div>

            @endforeach

        </div>

        {{-- زر إضافة مسار --}}
        <button
            type="button"
            onclick="addTrack()"
            id="add-track-btn"
            class="flex w-full items-center justify-center gap-2
                   rounded-xl border-2 border-dashed border-secondary/30
                   bg-secondary/5 p-4 font-bold text-secondary
                   transition hover:border-secondary hover:bg-secondary/10"
        >
            <i data-lucide="plus" class="size-5"></i>
            إضافة مسار جديد
        </button>

    </div>

    {{-- أزرار أسفل الصفحة --}}
    <div class="flex flex-wrap items-center justify-between gap-3
                border-t border-border px-5 py-4 sm:px-7">

        <x-button
            variant="outline"
            :href="route('hackathons.edit', $hackathon)"
            iconStart="arrow-right"
        >
            السابق
        </x-button>

        <x-button type="submit" iconEnd="save">
            حفظ المسارات
        </x-button>

    </div>

</form>

{{-- قالب المسار الجديد --}}
<template id="track-template">

    <div class="track-card rounded-xl border border-border
                bg-surface p-5">

        <div class="mb-5 flex items-center justify-between
                    border-b border-border pb-4">

            <div class="flex items-center gap-3">

                <span class="flex size-9 items-center justify-center
                             rounded-lg bg-primary/10 text-primary">
                    <i data-lucide="layers" class="size-5"></i>
                </span>

                <h3 class="track-title font-bold text-dark">
                    مسار جديد
                </h3>

            </div>

            <button
                type="button"
                onclick="removeTrack(this)"
                class="rounded-lg p-2 text-error hover:bg-error/10"
                aria-label="حذف المسار"
            >
                <i data-lucide="trash-2" class="size-5"></i>
            </button>

        </div>

        <div class="space-y-4">

            <div>
                <label class="mb-1.5 block text-sm font-medium">
                    اسم المسار <span class="text-error">*</span>
                </label>

                <input
                    type="text"
                    data-field="name"
                    placeholder="مثال: الذكاء الاصطناعي"
                    required
                    maxlength="255"
                    class="min-h-11 w-full rounded-lg border border-border
                           bg-surface px-3.5 text-sm
                           focus:border-primary focus:outline-none"
                >
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium">
                    وصف المسار <span class="text-error">*</span>
                </label>

                <textarea
                    data-field="description"
                    rows="3"
                    placeholder="اكتب وصفًا مختصرًا للمسار"
                    required
                    class="w-full rounded-lg border border-border
                           bg-surface px-3.5 py-3 text-sm
                           focus:border-primary focus:outline-none"
                ></textarea>
            </div>

        </div>

    </div>

</template>

<script>
    const tracksContainer = document.getElementById('tracks-container');
    const trackTemplate = document.getElementById('track-template');

    // تحديث أسماء الحقول والترقيم بعد الإضافة أو الحذف
    function updateTracks() {
        const cards = tracksContainer.querySelectorAll('.track-card');

        cards.forEach((card, index) => {
            card.querySelector('.track-title').textContent =
                `المسار ${index + 1}`;

            const name = card.querySelector(
                '[name$="[name]"], [data-field="name"]'
            );

            const description = card.querySelector(
                '[name$="[description]"], [data-field="description"]'
            );

            name.name = `tracks[${index}][name]`;
            description.name = `tracks[${index}][description]`;
        });

        document.getElementById('tracks-count').textContent = cards.length;

        document.getElementById('add-track-btn').disabled = cards.length >= 30;
    }

    // إضافة مسار
    function addTrack() {
        if (tracksContainer.querySelectorAll('.track-card').length >= 30) {
            return;
        }

        const clone = trackTemplate.content.cloneNode(true);

        tracksContainer.appendChild(clone);

        updateTracks();

        tracksContainer.lastElementChild
            .querySelector('input')
            .focus();

        if (window.lucide) {
            window.lucide.createIcons();
        }
    }

    // حذف مسار
    function removeTrack(button) {
        button.closest('.track-card').remove();
        updateTracks();
    }

    // إذا لم توجد مسارات نبدأ بمسار فارغ
    if (!tracksContainer.querySelector('.track-card')) {
        addTrack();
    } else {
        updateTracks();
    }
</script>

@endsection