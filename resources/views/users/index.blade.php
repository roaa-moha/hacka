@extends('layouts.master')

@section('title', 'إدارة المستخدمين')

@section('content')

<div class="space-y-6">

    {{-- العنوان --}}
    <div class="flex flex-wrap items-center justify-between gap-4">

        <div>
            <h2 class="text-2xl font-bold text-text-primary">
                إدارة المستخدمين
            </h2>

            <p class="mt-1 text-sm text-text-secondary">
                {{ $isAdmin
                    ? 'عرض جميع مستخدمي النظام والجهات التابعين لها'
                    : 'عرض المستخدمين التابعين لجهتك' }}
            </p>
        </div>

        {{-- زر الإضافة --}}
        @if($isAdmin)

            @can('users.create')
                <x-button
                    :href="route('users.create')"
                    variant="primary"
                    icon-start="user-plus"
                >
                    إضافة مستخدم
                </x-button>
            @endcan

        @else

            @can('organization.users.create')
                <x-button
                    :href="route('organization-users.create')"
                    variant="primary"
                    icon-start="user-plus"
                >
                    إضافة مستخدم
                </x-button>
            @endcan

        @endif

    </div>

    {{-- الجدول --}}
    <div class="overflow-hidden rounded-2xl border border-border bg-surface">

        <div class="flex flex-wrap items-center justify-between gap-4 p-5">

            <div>
                <h3 class="font-bold">قائمة المستخدمين</h3>

                <p class="mt-1 text-xs text-text-secondary">
                    إجمالي المستخدمين: {{ $users->total() }}
                </p>
            </div>

            <form
                method="GET"
                action="{{ route('users.index') }}"
                class="flex items-center gap-2"
            >
                <x-search-input
                    name="search"
                    placeholder="بحث بالاسم أو البريد أو الهاتف..."
                    :value="request('search')"
                />

                <x-icon-button
                    type="submit"
                    icon="search"
                    label="بحث"
                    variant="primary"
                />

                @if(request()->filled('search'))
                    <x-icon-button
                        :href="route('users.index')"
                        icon="x"
                        label="مسح البحث"
                        variant="ghost"
                    />
                @endif
            </form>

        </div>

        @php
            $headers = [
                'المستخدم',
                'البريد الإلكتروني',
                'الهاتف',
                'الحالة',
                'الدور',
            ];

            if ($isAdmin) {
                $headers[] = 'الجهات التابع لها';
            }

            $headers[] = 'الإجراءات';
        @endphp

        <x-data-table
            :headers="$headers"
            :has-rows="$users->isNotEmpty()"
            empty="لا يوجد مستخدمون"
        >

            @foreach($users as $user)

                <tr class="transition-colors hover:bg-background">

                    {{-- المستخدم --}}
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">

                            <x-avatar
                                :name="$user->name"
                                :src="$user->avatar ? asset($user->avatar) : null"
                                size="md"
                            />

                            <div>
                                <p class="font-bold">
                                    {{ $user->name }}
                                </p>

                                <p class="text-xs text-text-secondary">
                                    #{{ $user->id }}
                                </p>
                            </div>

                        </div>
                    </td>

                    {{-- البريد --}}
                    <td class="px-5 py-4">
                        {{ $user->email }}
                    </td>

                    {{-- الهاتف --}}
                    <td class="px-5 py-4">
                        {{ $user->phone ?: '—' }}
                    </td>

                    {{-- الحالة --}}
                    <td class="px-5 py-4">

                        @if($user->status === 'active')
                            <x-badge variant="success">نشط</x-badge>
                        @elseif($user->status === 'inactive')
                            <x-badge variant="warning">غير نشط</x-badge>
                        @else
                            <x-badge variant="danger">موقوف</x-badge>
                        @endif

                    </td>

                    {{-- الدور --}}
                    <td class="px-5 py-4">

                        @forelse($user->roles as $role)

                            <x-badge variant="secondary">
                                {{ $role->name }}
                            </x-badge>

                        @empty
                            <span class="text-text-secondary">—</span>
                        @endforelse

                    </td>

                    {{-- الجهات: للسوبر أدمن فقط --}}
                    @if($isAdmin)

                        <td class="px-5 py-4">

                            @php
                                $organizations = $user->organizations
                                    ->concat($user->ownedOrganizations)
                                    ->unique('id');

                                $types = [
                                    'company' => 'شركة',
                                    'university' => 'جامعة',
                                    'government' => 'جهة حكومية',
                                    'nonprofit' => 'منظمة غير ربحية',
                                    'other' => 'جهة أخرى',
                                ];
                            @endphp

                            <div class="flex flex-wrap gap-2">

                                @forelse($organizations as $organization)

                                    <x-badge variant="secondary">
                                        {{ $types[$organization->type] ?? 'جهة' }}
                                        #{{ $organization->id }}
                                    </x-badge>

                                @empty
                                    <span class="text-text-secondary">
                                        غير تابع لأي جهة
                                    </span>
                                @endforelse

                            </div>

                        </td>

                    @endif

                    {{-- الإجراءات --}}
                    <td class="px-5 py-4">

                        <div class="flex items-center gap-2">

                            @if($isAdmin)

                                @can('users.update')
                                    <x-icon-button
                                        :href="route('users.edit', $user)"
                                        icon="pencil"
                                        label="تعديل"
                                        variant="secondary"
                                        size="sm"
                                    />
                                @endcan

                                @if(auth()->id() !== $user->id)

                                    @can('users.delete')
                                        <form
                                            method="POST"
                                            action="{{ route('users.destroy', $user) }}"
                                            onsubmit="return confirm('هل تريد حذف المستخدم؟')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <x-icon-button
                                                type="submit"
                                                icon="trash-2"
                                                label="حذف"
                                                variant="danger"
                                                size="sm"
                                            />
                                        </form>
                                    @endcan

                                @endif

                            @else

                                @php
                                    // عدد الجهات التي ينتمي إليها المستخدم
                                    $canEdit = !$user->ownedOrganizations->count()
                                        && $user->organizations->count() === 1;
                                @endphp

                                @if($canEdit)
                                    @can('organization.users.update')
                                        <x-icon-button
                                            :href="route('organization-users.edit', $user)"
                                            icon="pencil"
                                            label="تعديل"
                                            variant="secondary"
                                            size="sm"
                                        />
                                    @endcan
                                @endif

                                @can('organization.users.delete')
                                    <form
                                        method="POST"
                                        action="{{ route('organization-users.destroy', $user) }}"
                                        onsubmit="return confirm('هل تريد إزالة المستخدم من جهتك؟')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <x-icon-button
                                            type="submit"
                                            icon="trash-2"
                                            label="إزالة من الجهة"
                                            variant="danger"
                                            size="sm"
                                        />
                                    </form>
                                @endcan

                            @endif

                        </div>

                    </td>

                </tr>

            @endforeach

        </x-data-table>

        @if($users->hasPages())
            <div class="border-t border-border p-5">
                <x-pagination :paginator="$users" />
            </div>
        @endif

    </div>

</div>

@endsection