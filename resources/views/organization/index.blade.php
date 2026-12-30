@extends('layouts.master')

@section('title', 'الشركات المنظمة')

@section('content')

    {{-- Page Header --}}
    <div class="mb-6">

        <h2 class="text-2xl font-bold text-text-primary">
            الشركات المنظمة
        </h2>

        <p class="mt-1 text-sm text-text-secondary">
            مراجعة طلبات تسجيل الجهات وإدارة حالاتها
        </p>

    </div>

    {{-- Status Tabs --}}
    @php
        $tabs = [
            'pending' => [
                'label' => 'المعلقة',
                'icon' => 'clock-3',
            ],
            'approved' => [
                'label' => 'النشطة',
                'icon' => 'check-circle',
            ],
            'rejected' => [
                'label' => 'المرفوضة',
                'icon' => 'x-circle',
            ],
            'trashed' => [
                'label' => 'المحذوفة',
                'icon' => 'trash-2',
            ],
        ];

        $types = [
            'university' => 'جامعة',
            'company' => 'شركة',
            'government' => 'جهة حكومية',
            'nonprofit' => 'منظمة غير ربحية',
            'other' => 'أخرى',
        ];
    @endphp

    <div class="mb-6 grid grid-cols-2 gap-3 lg:grid-cols-4">

        @foreach ($tabs as $key => $item)
            <a href="{{ route('organizations.index', ['tab' => $key]) }}"
                class="rounded-2xl border p-4 transition
                {{ $tab === $key
                    ? 'border-primary bg-primary text-white shadow-sm'
                    : 'border-border bg-surface text-text-primary hover:border-primary/40' }}">

                <div class="flex items-center justify-between gap-2">

                    <i data-lucide="{{ $item['icon'] }}" class="size-5"></i>

                    <span class="text-2xl font-bold">
                        {{ $counts[$key] }}
                    </span>

                </div>

                <p class="mt-3 text-sm font-medium">
                    {{ $item['label'] }}
                </p>

            </a>
        @endforeach

    </div>

    {{-- Table Card --}}
    <div class="overflow-hidden rounded-2xl border border-border bg-surface">

        {{-- Search --}}
        <div class="flex flex-wrap items-center justify-between gap-4 p-5">

            <div class="flex items-center gap-3">

                <div
                    class="flex size-10 items-center justify-center
                            rounded-xl bg-secondary/10 text-secondary">

                    <i data-lucide="building-2" class="size-5"></i>

                </div>

                <div>

                    <h3 class="font-bold">
                        قائمة الشركات
                    </h3>

                    <p class="text-xs text-text-secondary">
                        عدد النتائج: {{ $organizations->total() }}
                    </p>

                </div>

            </div>

            <form method="GET" action="{{ route('organizations.index') }}"
                class="flex w-full items-center gap-2 sm:w-auto">

                {{-- Preserve Active Tab --}}
                <input type="hidden" name="tab" value="{{ $tab }}">

                <div class="min-w-0 flex-1 sm:w-72">

                    <x-search-input name="search" placeholder="ابحث باسم الشركة أو البريد..." :value="request('search')" />

                </div>

                <x-icon-button type="submit" icon="search" label="بحث" variant="primary" />

                @if (request()->filled('search'))
                    <x-icon-button :href="route('organizations.index', ['tab' => $tab])" icon="x" label="مسح البحث" variant="ghost" />
                @endif

            </form>

        </div>

        {{-- Reusable Data Table --}}
        <x-data-table class="!rounded-none !border-0 !shadow-none" :headers="['الشركة', 'نوع الجهة', 'الهاتف', 'تاريخ التسجيل', 'الحالة', 'الإجراءات']" :has-rows="$organizations->isNotEmpty()"
            empty="لا توجد شركات في هذه القائمة">

            @foreach ($organizations as $organization)
                <tr class="transition-colors hover:bg-background">

                    {{-- Company --}}
                    <td class="px-5 py-4">

                        <div class="flex items-center gap-3">

                            @if ($organization->logo)
                                <img src="{{ asset($organization->logo) }}" alt="{{ $organization->owners->first()->name }}"
                                    class="size-11 rounded-xl border border-border object-contain">
                            @else
                                <div
                                    class="flex size-11 items-center justify-center
                                            rounded-xl bg-primary/10 text-primary">

                                    <i data-lucide="building-2" class="size-5"></i>

                                </div>
                            @endif

                            <div>

                                <p class="font-bold text-text-primary">
                                    {{ $organization->owners->first()->name }}
                                </p>

                                <p class="text-xs text-text-secondary">
                                    {{ $organization->owners->first()->email }}
                                </p>

                            </div>

                        </div>

                    </td>

                    {{-- Type --}}
                    <td class="px-5 py-4">

                        {{ $types[$organization->type] ?? 'غير محدد' }}

                    </td>

                    {{-- Phone --}}
                    <td class="whitespace-nowrap px-5 py-4 text-text-secondary">

                        {{ $organization->owners->first()->phone ?: '—' }}

                    </td>

                    {{-- Date --}}
                    <td class="whitespace-nowrap px-5 py-4 text-text-secondary">

                        {{ $organization->created_at->format('Y/m/d') }}

                    </td>

                    {{-- Status --}}
                    <td class="px-5 py-4">

                        @if ($organization->trashed())
                            <x-badge variant="danger" dot>
                                محذوفة
                            </x-badge>
                        @elseif ($organization->status === 'pending')
                            <x-badge variant="warning" dot>
                                معلقة
                            </x-badge>
                        @elseif ($organization->status === 'approved')
                            <x-badge variant="success" dot>
                                نشطة
                            </x-badge>
                        @else
                            <x-badge variant="danger" dot>
                                مرفوضة
                            </x-badge>
                        @endif

                    </td>

                    {{-- Actions --}}
                    <td class="px-5 py-4">

                        <div class="flex items-center gap-2">
                            @can('organizations.show')
                                <x-icon-button :href="route('organizations.show', $organization->id)" icon="eye" label="عرض تفاصيل الشركة" variant="primary"
                                    size="sm" />
                            @endcan


                            @if ($organization->trashed())
                                @can('organizations.restore')
                                    <form method="POST" action="{{ route('organizations.restore', $organization->id) }}"
                                        onsubmit="return confirm('هل تريد استرجاع الشركة للمراجعة؟')">
                                        @csrf

                                        <x-icon-button type="submit" icon="rotate-ccw" label="استرجاع الشركة" variant="success"
                                            size="sm" />

                                    </form>
                                @endcan
                            @endif


                        </div>

                    </td>

                </tr>
            @endforeach

        </x-data-table>

        {{-- Pagination --}}
        @if ($organizations->hasPages())
            <div class="border-t border-border px-5 py-4">

                <x-pagination :paginator="$organizations" />

            </div>
        @endif

    </div>

@endsection
