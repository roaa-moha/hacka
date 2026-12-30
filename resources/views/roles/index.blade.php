@extends('layouts.master')

@section('title', 'الأدوار والصلاحيات')

@section('content')


    <div class="mb-6 flex items-center justify-between gap-4">

        <div>
            <h2 class="text-2xl font-bold">
                الأدوار والصلاحيات
            </h2>

            <p class="mt-1 text-sm text-text-secondary">
                إدارة أدوار النظام والتحكم في الصلاحيات
            </p>
        </div>
        @can('roles.create')
            <x-button :href="route('roles.create')" variant="primary" icon-start="plus">
                إضافة دور جديد
            </x-button>
        @endcan

    </div>
    {{-- Matrix Card --}}
    <div class="overflow-hidden rounded-2xl
        border border-border bg-surface shadow-sm">

        {{-- Matrix Header --}}
        <div class="flex flex-wrap items-center
            justify-between gap-4 border-b border-border p-5">

            <h3 class="font-bold">
                مصفوفة الأدوار والصلاحيات
            </h3>

            {{-- Statistics --}}
            <div class="flex flex-wrap items-center gap-3">

                <div
                    class="flex items-center gap-2 rounded-xl
                    bg-primary/10 px-4 py-2 text-sm text-primary">

                    <i data-lucide="users" class="size-4"></i>

                    الأدوار

                    <span class="font-bold">
                        {{ $roles->count() }}
                    </span>

                </div>

                <div
                    class="flex items-center gap-2 rounded-xl
                    bg-secondary/10 px-4 py-2 text-sm text-secondary">

                    <i data-lucide="shield-check" class="size-4"></i>

                    الصلاحيات

                    <span class="font-bold">
                        {{ $permissions->flatten(1)->count() }}
                    </span>

                </div>

                <div
                    class="flex items-center gap-2 rounded-xl
                    bg-warning/10 px-4 py-2 text-sm text-warning">

                    <i data-lucide="layers" class="size-4"></i>

                    المجموعات

                    <span class="font-bold">
                        {{ $permissions->count() }}
                    </span>

                </div>

            </div>

        </div>

        {{-- Matrix Table --}}
        <div class="max-h-[65vh] overflow-auto">

            <table class="w-full border-separate
                border-spacing-0 text-sm">

                {{-- Table Header --}}
                <thead class="sticky top-0 z-30 bg-background">

                    <tr>

                        <th
                            class="sticky right-0 z-40 min-w-64 border-b
                   border-l border-border bg-background p-5 text-right">
                            الصلاحية
                        </th>

                        @forelse ($roles as $role)
                            <th class="min-w-44 border-b border-l
                       border-border bg-background p-5">

                                <div class="mb-4 font-bold text-text-primary">
                                    {{ $role->name }}
                                </div>

                                <div class="flex items-center justify-center gap-2">

                                    {{-- Edit --}}
                                    <div class="flex items-center justify-center gap-2">

                                        @can('roles.update')
                                            <x-icon-button :href="route('roles.edit', $role)" icon="pencil" label="تعديل الدور"
                                                variant="secondary" size="sm" />
                                        @endcan
                                        <form method="POST" action="{{ route('roles.destroy', $role) }}"
                                            onsubmit="return confirm('هل أنت متأكد من حذف هذا الدور؟')">

                                            @csrf
                                            @method('DELETE')
                                            @can('roles.delete')
                                                <x-icon-button type="submit" icon="trash-2" label="حذف الدور" variant="danger"
                                                    size="sm" />
                                            @endcan

                                        </form>

                                    </div>

                                </div>

                            </th>

                        @empty

                            <th class="min-w-48 border-b border-border
                       p-5 text-text-secondary">
                                لا توجد أدوار
                            </th>
                        @endforelse

                    </tr>

                </thead>
                {{-- Table Body --}}
                <tbody>

                    @forelse ($permissions as $group => $items)

                        {{-- Permission Group --}}
                        <tr class="bg-primary/5">

                            <td
                                class="sticky right-0 z-20
                                border-b border-l border-border
                                bg-surface p-0">

                                <div
                                    class="flex items-center gap-3
                                    bg-primary/5 px-5 py-4">

                                    <div
                                        class="flex size-8 items-center
                                        justify-center rounded-lg
                                        bg-primary/10 text-primary">

                                        <i data-lucide="folder" class="size-4">
                                        </i>

                                    </div>

                                    <span class="font-bold text-primary">

                                        {{ __('permissions.groups.' . $group) }}

                                    </span>

                                    <span
                                        class="rounded-full bg-surface
                                        px-2 py-1 text-xs
                                        text-text-secondary">

                                        {{ $items->count() }}

                                    </span>

                                </div>

                            </td>

                            <td colspan="{{ max(1, $roles->count()) }}" class="border-b border-border">

                            </td>

                        </tr>

                        {{-- Permissions Rows --}}
                        @foreach ($items as $permission)
                            <tr class="group hover:bg-background">

                                {{-- Permission Name --}}
                                <td
                                    class="sticky right-0 z-10
                                    border-b border-l border-border
                                    bg-surface px-5 py-4
                                    group-hover:bg-background">

                                    <span class="text-text-primary">

                                        {{ __('permissions.' . $permission->name) }}

                                    </span>

                                </td>

                                {{-- Role Permissions --}}
                                @foreach ($roles as $role)
                                    <td
                                        class="border-b border-l
                                        border-border px-5 py-3
                                        text-center">

                                        @if ($role->permissions->contains('id', $permission->id))
                                            <span
                                                class="inline-flex size-8
                                                items-center justify-center
                                                rounded-full bg-success/10
                                                text-success"
                                                title="يمتلك الصلاحية">

                                                <i data-lucide="check" class="size-5">
                                                </i>

                                            </span>
                                        @else
                                            <span
                                                class="inline-flex size-8
                                                items-center justify-center
                                                text-text-secondary/30"
                                                title="لا يمتلك الصلاحية">

                                                <i data-lucide="minus" class="size-4">
                                                </i>

                                            </span>
                                        @endif

                                    </td>
                                @endforeach

                                @if ($roles->isEmpty())
                                    <td
                                        class="border-b border-border
                                        text-center text-text-secondary">

                                        —

                                    </td>
                                @endif

                            </tr>
                        @endforeach

                    @empty

                        <tr>
                            <td colspan="{{ max(1, $roles->count()) + 1 }}" class="p-12 text-center text-text-secondary">

                                لا توجد صلاحيات مسجلة في النظام.

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Table Footer --}}
        <div class="flex flex-wrap items-center gap-6
            border-t border-border p-4 text-sm">

            <div class="flex items-center gap-2">

                <span
                    class="flex size-7 items-center justify-center
                    rounded-full bg-success/10 text-success">

                    <i data-lucide="check" class="size-4"></i>

                </span>

                يمتلك الصلاحية

            </div>

            <div class="flex items-center gap-2
                text-text-secondary">

                <i data-lucide="minus" class="size-4"></i>

                لا يمتلك الصلاحية

            </div>

        </div>

    </div>

@endsection
