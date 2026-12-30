@extends('layouts.master')

@section('title', 'تفاصيل الشركة')

@section('content')

    @php
        $types = [
            'university' => 'جامعة',
            'company' => 'شركة',
            'government' => 'جهة حكومية',
            'nonprofit' => 'منظمة غير ربحية',
            'other' => 'أخرى',
        ];

        $statusLabels = [
            'pending' => 'معلقة',
            'approved' => 'نشطة',
            'rejected' => 'مرفوضة',
        ];
    @endphp

    {{-- Header --}}
    <div class="mb-6">

        <x-button :href="route('organizations.index', [
            'tab' => $organization->trashed() ? 'trashed' : $organization->status,
        ])" variant="ghost" icon-start="arrow-right">
            العودة إلى الشركات
        </x-button>

        <div class="mt-4 flex flex-wrap items-center justify-between gap-4">

            <div>

                <h2 class="text-2xl font-bold text-text-primary">
                    تفاصيل الشركة
                </h2>

                <p class="mt-1 text-sm text-text-secondary">
                    مراجعة معلومات الجهة وطلب التسجيل
                </p>

            </div>

            @if ($organization->trashed())
                <x-badge variant="danger" dot>
                    محذوفة
                </x-badge>
            @elseif ($organization->status === 'approved')
                <x-badge variant="success" dot>
                    نشطة
                </x-badge>
            @elseif ($organization->status === 'pending')
                <x-badge variant="warning" dot>
                    معلقة
                </x-badge>
            @else
                <x-badge variant="danger" dot>
                    مرفوضة
                </x-badge>
            @endif

        </div>

    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

        {{-- Main Details --}}
        <div class="space-y-6 lg:col-span-2">

            {{-- Company Identity --}}
            <div class="rounded-2xl border border-border bg-surface p-6">

                <div class="mb-6 flex items-center gap-4">

                    @if ($organization->logo)
                        <img src="{{ asset($organization->logo) }}" alt="{{ $organization->owners->first()->name }}"
                            class="size-20 rounded-2xl border border-border object-contain p-2">
                    @else
                        <div
                            class="flex size-20 items-center justify-center
                                    rounded-2xl bg-primary/10 text-primary">

                            <i data-lucide="building-2" class="size-10"></i>

                        </div>
                    @endif

                    <div>

                        <h3 class="text-xl font-bold text-text-primary">
                            {{ $organization->owners->first()->name }}
                        </h3>

                        <p class="mt-1 text-sm text-text-secondary">
                            {{ $types[$organization->type] ?? 'غير محدد' }}
                        </p>

                        <p class="mt-1 text-xs text-text-secondary">
                            رقم الطلب: #{{ $organization->id }}
                        </p>

                    </div>

                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>
                        <p class="text-xs text-text-secondary">
                            البريد الإلكتروني
                        </p>

                        <p class="mt-1 font-medium">
                            {{ $organization->owners->first()->email }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-text-secondary">
                            رقم الهاتف
                        </p>

                        <p class="mt-1 font-medium">
                            {{ $organization->owners->first()->phone ?: '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-text-secondary">
                            العنوان
                        </p>

                        <p class="mt-1 font-medium">
                            {{ $organization->address ?: 'غير محدد' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-text-secondary">
                            الموقع الإلكتروني
                        </p>

                        @if ($organization->website)
                            <a href="{{ $organization->website }}" target="_blank" rel="noopener noreferrer"
                                class="mt-1 inline-block break-all font-medium text-primary hover:underline">
                                {{ $organization->website }}
                            </a>
                        @else
                            <p class="mt-1">—</p>
                        @endif
                    </div>

                    <div>
                        <p class="text-xs text-text-secondary">
                            تاريخ التسجيل
                        </p>

                        <p class="mt-1 font-medium">
                            {{ $organization->created_at->format('Y/m/d') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-text-secondary">
                            حالة حساب المستخدم
                        </p>

                        <p class="mt-1 font-medium">
                            @if ($organization->owners->first()->status === 'active')
                                نشط
                            @elseif ($organization->owners->first()->status === 'inactive')
                                غير نشط
                            @else
                                موقوف
                            @endif
                        </p>
                    </div>

                </div>

            </div>

            {{-- Description --}}
            <div class="rounded-2xl border border-border bg-surface p-6">

                <h3 class="mb-4 flex items-center gap-2 font-bold">
                    <i data-lucide="file-text" class="size-5 text-secondary"></i>
                    نبذة عن الشركة
                </h3>

                <p class="whitespace-pre-line leading-8 text-text-secondary">
                    {{ $organization->description ?: 'لم تتم إضافة نبذة عن الشركة.' }}
                </p>

            </div>

            {{-- Official Document --}}
            <div class="rounded-2xl border border-border bg-surface p-6">

                <h3 class="mb-4 flex items-center gap-2 font-bold">
                    <i data-lucide="file-check" class="size-5 text-primary"></i>
                    المستند الرسمي
                </h3>

                <p class="mb-4 text-sm text-text-secondary">
                    المستند المرفق لإثبات هوية الجهة المنظمة.
                </p>

                @if ($organization->document)
                    <div
                        class="flex flex-wrap items-center justify-between
                                gap-4 rounded-xl border border-border bg-background p-4">

                        <div class="flex items-center gap-3">

                            <div
                                class="flex size-11 items-center justify-center
                                        rounded-xl bg-primary/10 text-primary">

                                <i data-lucide="file-text" class="size-6"></i>

                            </div>

                            <div>
                                <p class="font-medium">
                                    المستند الرسمي
                                </p>

                                <p class="text-xs text-text-secondary">
                                    ملف مرفق بطلب التسجيل
                                </p>
                            </div>

                        </div>

                        <x-button :href="route('organizations.document', $organization->id)" variant="outline" icon-start="download">
                            تحميل المستند
                        </x-button>

                    </div>
                @else
                    <p class="text-sm text-text-secondary">
                        لا يوجد مستند مرفق.
                    </p>
                @endif

            </div>

            {{-- Rejection Reason --}}
            @if ($organization->rejection_reason)
                <div class="rounded-2xl border border-error/20 bg-error/5 p-6">

                    <h3 class="mb-3 flex items-center gap-2 font-bold text-error">

                        <i data-lucide="alert-circle" class="size-5"></i>

                        سبب رفض الطلب

                    </h3>

                    <p class="whitespace-pre-line leading-7 text-text-primary">
                        {{ $organization->rejection_reason }}
                    </p>

                </div>
            @endif

        </div>

        {{-- Actions --}}
        <div class="space-y-6">

            <div class="rounded-2xl border border-border bg-surface p-6">

                <h3 class="mb-4 font-bold text-text-primary">
                    إدارة الطلب
                </h3>

                {{-- Pending Company --}}
                @if (!$organization->trashed() && $organization->status === 'pending')
                    @can('organizations.approve')
                        <form method="POST" action="{{ route('organizations.approve', $organization->id) }}"
                            onsubmit="return confirm('هل تريد الموافقة على هذه الشركة وتفعيل حسابها؟')" class="mb-4">
                            @csrf

                            <x-button type="submit" variant="success" icon-start="check-circle" :full-width="true">
                                قبول الشركة
                            </x-button>

                        </form>
                    @endcan

                    @can('organizations.reject')
                        <form method="POST" action="{{ route('organizations.reject', $organization->id) }}" class="space-y-3">
                            @csrf

                            <x-textarea name="rejection_reason" label="سبب الرفض" placeholder="اكتب سبب رفض طلب الشركة..."
                                rows="4" required />

                            <x-button type="submit" variant="danger" icon-start="x-circle" :full-width="true">
                                رفض الطلب
                            </x-button>

                        </form>
                    @endcan
                @endif

                {{-- Deleted Company --}}
                @if ($organization->trashed())
                    @can('organizations.restore')
                        <form method="POST" action="{{ route('organizations.restore', $organization->id) }}"
                            onsubmit="return confirm('هل تريد استرجاع الشركة وإعادتها للمراجعة؟')">
                            @csrf

                            <x-button type="submit" variant="primary" icon-start="rotate-ccw" :full-width="true">
                                استرجاع الشركة
                            </x-button>

                        </form>
                    @endcan
                @else
                    @can('organizations.delete')
                        <form method="POST" action="{{ route('organizations.destroy', $organization->id) }}"
                            onsubmit="return confirm('هل تريد نقل هذه الشركة إلى المحذوفة؟')" class="mt-4">
                            @csrf
                            @method('DELETE')

                            <x-button type="submit" variant="danger" icon-start="trash-2" :full-width="true">
                                حذف الشركة
                            </x-button>

                        </form>
                    @endcan
                @endif

                @if (!$organization->trashed() && $organization->status !== 'pending')
                    <p class="mt-4 text-sm leading-6 text-text-secondary">
                        هذا الطلب ليس قيد المراجعة حاليًا.
                    </p>
                @endif

            </div>

            {{-- Account Info --}}
            <div class="rounded-2xl border border-primary/20 bg-primary/5 p-5">

                <div class="mb-2 flex items-center gap-2 text-primary">

                    <i data-lucide="shield-check" class="size-5"></i>

                    <h4 class="font-bold">
                        حالة التسجيل
                    </h4>

                </div>

                <p class="text-sm leading-7 text-text-secondary">

                    @if ($organization->trashed())
                        هذه الشركة في المحذوفة.
                        يمكن استرجاعها وإعادة مراجعتها.
                    @elseif ($organization->status === 'pending')
                        الشركة تنتظر موافقة الإدارة.
                        حساب تسجيل الدخول غير مفعل بعد.
                    @elseif ($organization->status === 'approved')
                        تمت الموافقة على الشركة،
                        وحسابها مفعل ويمكنها تسجيل الدخول.
                    @else
                        تم رفض طلب الشركة،
                        وحساب تسجيل الدخول غير مفعل.
                    @endif

                </p>

            </div>

        </div>

    </div>

@endsection
