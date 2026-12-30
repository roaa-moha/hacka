@props(['hackathon' => null, 'current' => 1])

@php
    $steps = [
        'المعلومات الأساسية',
        'مسارات الهاكاثون',
        'المراحل والجدول الزمني',
        'الجوائز',
        'شروط المشاركة',
        'استمارة التسجيل',
    ];
@endphp

<div class="mb-6 rounded-xl border border-border bg-surface p-3">

    <div class="grid grid-cols-3 gap-2 lg:grid-cols-6">

        @foreach ($steps as $number => $title)
            @php
                $step = $number + 1;

                $url = null;

                if ($hackathon) {
                    if ($step === 1) {
                        $url = route('hackathons.edit', $hackathon);
                    }

                    if ($step === 2) {
                        $url = route('hackathons.tracks.edit', $hackathon);
                    }
                    if ($step === 3) {
                        $url = route('hackathons.phases.edit', $hackathon);
                    }
                    if ($step === 4) {
                        $url = route('hackathons.prizes.edit', $hackathon);
                    }

                    if ($step === 5) {
                        $url = route('hackathons.conditions.edit', $hackathon);
                    }

                    if ($step === 6) {
                        $url = route('hackathons.form.edit', $hackathon);
                    }
                }
            @endphp

            @if ($url)
                <a href="{{ $url }}" @class([
                    'rounded-lg border p-3 text-center text-xs font-bold',
                    'border-primary bg-primary/10 text-primary' => $current === $step,
                    'border-border bg-background text-text-secondary' => $current !== $step,
                ])>
                    {{ $step }}. {{ $title }}
                </a>
            @else
                <div @class([
                    'rounded-lg border p-3 text-center text-xs font-bold',
                    'border-primary bg-primary/10 text-primary' => $current === $step,
                    'border-border bg-background text-text-secondary opacity-60' =>
                        $current !== $step,
                ])>
                    {{ $step }}. {{ $title }}
                </div>
            @endif
        @endforeach

    </div>

</div>
