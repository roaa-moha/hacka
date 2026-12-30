@extends('layouts.master')

@section('title', 'مستخدمو الجهة')

@section('content')

<div class="space-y-6">

    <div class="flex flex-wrap items-center justify-between gap-4">

        <div>
            <h2 class="text-2xl font-bold">
                مستخدمو الجهة
            </h2>

            <p class="mt-1 text-sm text-text-secondary">
                إدارة المستخدمين التابعين لجهتك فقط
            </p>
        </div>

        @can('organization.users.create')
            <x-button
                :href="route('organization-users.create')"
                variant="primary"
                icon-start="user-plus"
            >
                إضافة مستخدم
            </x-button>
        @endcan

    </div>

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
                action="{{ route('organization-users.index') }}"
                class="flex items-center gap-2"
            >
                <x-search-input
                    name="search"
                    placeholder="بحث بالاسم أو البريد..."
                    :value="request('search')"
                />

                <x-icon-button
                    type="submit"
                    icon="search"
                    label="بحث"
                    variant="primary"
                />
            </form>

        </div>

        <x-data-table
            :headers="['المستخدم', 'البريد الإلكتروني', 'الهاتف', 'الحالة', 'الإجراءات']"
            :has-rows="$users->isNotEmpty()"
            empty="لا يوجد مستخدمون مرتبطون بجهتك"
        >

            @foreach ($users as $user)

                <tr class="hover:bg-background">

                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">

                            <x-avatar
                                :name="$user->name"
                                :src="$user->avatar ? asset($user->avatar) : null"
                                size="md"
                            />

                            <span class="font-bold">
                                {{ $user->name }}
                            </span>

                        </div>
                    </td>

                    <td class="px-5 py-4">
                        {{ $user->email }}
                    </td>

                    <td class="px-5 py-4">
                        {{ $user->phone ?: '—' }}
                    </td>

                    <td class="px-5 py-4">

                        @if ($user->status === 'active')
                            <x-badge variant="success">
                                نشط
                            </x-badge>
                        @elseif ($user->status === 'inactive')
                            <x-badge variant="warning">
                                غير نشط
                            </x-badge>
                        @else
                            <x-badge variant="danger">
                                موقوف
                            </x-badge>
                        @endif

                    </td>

                    <td class="px-5 py-4">

                        <div class="flex items-center gap-2">

                            @can('organization.users.update')
                                <x-icon-button
                                    :href="route('organization-users.edit', $user)"
                                    icon="pencil"
                                    label="تعديل"
                                    variant="secondary"
                                    size="sm"
                                />
                            @endcan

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
                                        label="إزالة"
                                        variant="danger"
                                        size="sm"
                                    />
                                </form>
                            @endcan

                        </div>

                    </td>

                </tr>

            @endforeach

        </x-data-table>

        @if ($users->hasPages())
            <div class="border-t border-border p-5">
                <x-pagination :paginator="$users" />
            </div>
        @endif

    </div>

</div>

@endsection