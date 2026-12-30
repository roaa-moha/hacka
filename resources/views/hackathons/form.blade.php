@php
    // الاستدعاء في create لا يمرر hackathon؛ هذا السطر يمنع undefined variable.
    $hackathon = $hackathon ?? null;
    $types = [
        'هاكاثون تقني وبرمجي' => 'هاكاثون تقني وبرمجي',
        'هاكاثون الابتكار وريادة الأعمال' => 'هاكاثون الابتكار وريادة الأعمال',
        'هاكاثون التصميم والإبداع' => 'هاكاثون التصميم والإبداع',
        'هاكاثون هندسي' => 'هاكاثون هندسي',
        'هاكاثون بحثي وعلمي' => 'هاكاثون بحثي وعلمي',
        'هاكاثون متعدد التخصصات' => 'هاكاثون متعدد التخصصات',
    ];
    $fields = [
        'التكنولوجيا والتحول الرقمي' => 'التكنولوجيا والتحول الرقمي',
        'الصحة والرعاية الصحية' => 'الصحة والرعاية الصحية',
        'التعليم والتدريب' => 'التعليم والتدريب',
        'البيئة والاستدامة' => 'البيئة والاستدامة',
        'الطاقة والموارد الطبيعية' => 'الطاقة والموارد الطبيعية',
        'المالية والخدمات المصرفية' => 'المالية والخدمات المصرفية',
        'الأعمال والاقتصاد' => 'الأعمال والاقتصاد',
        'المدن الذكية' => 'المدن الذكية',
        'متعدد المجالات' => 'متعدد المجالات',
        'أخرى' => 'أخرى',
    ];
@endphp
@if ($errors->any())
    <div role="alert" class="mb-6 rounded-xl border border-error/20 bg-error/5 p-4 text-sm text-error">
        <p class="font-bold">يرجى تصحيح الحقول التالية:</p>
        <ul class="mt-2 list-inside list-disc space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
@if(auth()->user()->hasRole('Super Admin') && !$hackathon)
    <div class="mb-5">
        <x-select name="organization_id" label="الجهة المنظمة" :options="$organizations->mapWithKeys(fn ($org) => [$org->id => 'جهة رقم ' . $org->id . ' — ' . $org->type])->toArray()" :value="old('organization_id')" placeholder="اختر الجهة المنظمة" required />
    </div>
@endif
<h3 class="mb-4 text-base font-extrabold text-dark">تفاصيل الهاكاثون</h3>
<div class="grid gap-x-5 gap-y-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <x-input name="name" label="اسم الهاكاثون" :value="$hackathon?->name" placeholder="مثال: هاكاثون الابتكار الرقمي" required />
    </div>
    <x-select name="type" label="نوع الهاكاثون" :options="$types" :value="$hackathon?->type" placeholder="اختر نوع الهاكاثون" required />
    <x-select name="field" label="مجال الهاكاثون" :options="$fields" :value="$hackathon?->field" placeholder="اختر مجال الهاكاثون" required />
    <div class="md:col-span-2">
        <label class="mb-2 block text-sm font-bold">شعار الهاكاثون <span class="font-normal text-text-secondary">(اختياري)</span></label>
        <div class="flex flex-wrap items-center gap-4 rounded-xl border border-dashed border-border bg-background px-4 py-4">
            <span class="flex size-14 items-center justify-center overflow-hidden rounded-lg border border-border bg-white text-primary">
                @if($hackathon?->logo)
                    <img src="{{ asset('storage/' . $hackathon->logo) }}" alt="شعار الهاكاثون" class="size-full object-contain">
                @else
                    <i data-lucide="image" class="size-6"></i>
                @endif
            </span>
            <div class="min-w-0 flex-1">
                <input type="file" name="logo" accept="image/png,image/jpeg,image/webp" class="block w-full max-w-md text-sm file:me-3 file:rounded-lg file:border-0 file:bg-primary/10 file:px-4 file:py-2 file:font-bold file:text-primary">
                <p class="mt-1 text-xs text-text-secondary">PNG أو JPG أو WEBP بحجم 2 ميغابايت كحد أقصى.</p>
            </div>
        </div>
        @error('logo')<p class="mt-1 text-sm text-error">{{ $message }}</p>@enderror
    </div>
    <x-textarea name="description" label="نبذة عن الهاكاثون" :value="$hackathon?->description" placeholder="اكتب وصفًا مختصرًا عن الهاكاثون" :rows="4" required />
    <x-textarea name="objectives" label="أهداف الهاكاثون" :value="$hackathon?->objectives" placeholder="ما الذي يسعى الهاكاثون إلى تحقيقه؟" :rows="4" required />
</div>
<div class="my-7 border-t border-border"></div>
<h3 class="mb-4 flex items-center gap-2 text-base font-extrabold text-dark"><i data-lucide="map-pin" class="size-5 text-primary"></i> المكان والموعد</h3>
<div class="grid gap-x-5 gap-y-5 md:grid-cols-2">
    <x-input name="location" label="مكان انعقاد الهاكاثون" :value="$hackathon?->location" placeholder="مثال: طرابلس، ليبيا" required />
    <x-input name="target_participants" label="عدد المشاركين المستهدف" type="number" min="1" :value="$hackathon?->target_participants" placeholder="مثال: 100" required />
    <x-input name="start_date" label="تاريخ البداية" type="date" :value="$hackathon?->start_date?->format('Y-m-d')" required />
    <x-input name="end_date" label="تاريخ النهاية" type="date" :value="$hackathon?->end_date?->format('Y-m-d')" required />
    <div class="md:col-span-2 rounded-lg bg-accent/10 px-4 py-3 text-sm font-semibold text-dark">
        <span class="inline-flex items-center gap-2"><i data-lucide="clock" class="size-4 text-accent"></i> المدة الإجمالية: <span id="hackathon-duration" class="text-text-secondary">تُحسب بعد تحديد التاريخين</span></span>
    </div>
    <div class="md:col-span-2">
        <x-textarea name="sponsors_partners" label="المؤسسات الراعية والشريكة (اختياري)" :value="$hackathon?->sponsors_partners" :rows="2" placeholder="أسماء الرعاة والشركاء" />
    </div>
</div>
@once
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const start = document.querySelector('[name="start_date"]');
    const end = document.querySelector('[name="end_date"]');
    const output = document.getElementById('hackathon-duration');
    function updateDuration() {
        if (!start?.value || !end?.value) { output.textContent = 'تُحسب بعد تحديد التاريخين'; return; }
        const days = (Date.parse(end.value) - Date.parse(start.value)) / 86400000 + 1;
        output.textContent = days > 0 ? `${Math.round(days)} يوم` : 'تاريخ النهاية يجب ألا يسبق البداية';
    }
    start?.addEventListener('change', updateDuration);
    end?.addEventListener('change', updateDuration);
    updateDuration();
});
</script>
@endpush
@endonce
