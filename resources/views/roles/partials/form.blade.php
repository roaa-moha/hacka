@php

    $selectedPermissions = old(
        'permissions',
        isset($role) ? $role->permissions->pluck('id')->toArray() : []
    ) ?? [];

@endphp

<div class="space-y-6">

    {{-- Role Information --}}
    <div class="rounded-2xl border border-border
        bg-surface p-6">

        <div class="mb-5 flex items-center gap-3">

            <div class="flex size-10 items-center justify-center
                rounded-xl bg-primary/10 text-primary">

                <i data-lucide="shield-check" class="size-5"></i>

            </div>

            <div>

                <h3 class="font-bold">
                    بيانات الدور
                </h3>

                <p class="text-sm text-text-secondary">
                    أدخل الاسم الخاص بالدور.
                </p>

            </div>

        </div>

        <div class="max-w-xl">

            <x-input
                name="name"
                label="اسم الدور"
                placeholder="مثال: مدير المستخدمين"
                :value="old('name', $role->name ?? '')"
                required
            />

        </div>

    </div>

    {{-- Permissions --}}
    <div class="rounded-2xl border border-border
        bg-surface p-6">

        <div class="mb-6 flex flex-wrap items-center
            justify-between gap-4">

            <div class="flex items-center gap-3">

                <div class="flex size-10 items-center
                    justify-center rounded-xl
                    bg-secondary/10 text-secondary">

                    <i data-lucide="key-round" class="size-5"></i>

                </div>

                <div>

                    <h3 class="font-bold">
                        صلاحيات الدور
                    </h3>

                    <p class="text-sm text-text-secondary">
                        حدد الصلاحيات التي يمتلكها هذا الدور.
                    </p>

                </div>

            </div>

            {{-- Select All Permissions --}}
            <label class="flex cursor-pointer items-center gap-2
                rounded-lg bg-background px-4 py-2 text-sm">

                <input
                    type="checkbox"
                    id="select-all-permissions"
                    class="size-4 accent-primary"
                >

                تحديد جميع الصلاحيات

            </label>

        </div>

        @error('permissions')
            <p class="mb-4 text-sm text-error">
                {{ $message }}
            </p>
        @enderror

        @error('permissions.*')
            <p class="mb-4 text-sm text-error">
                {{ $message }}
            </p>
        @enderror

        {{-- Permissions Groups --}}
        <div class="space-y-4">

            @forelse ($permissions as $group => $items)

                <div class="permission-group overflow-hidden
                    rounded-xl border border-border">

                    {{-- Group Header --}}
                    <div class="flex flex-wrap items-center
                        justify-between gap-3
                        border-b border-border bg-background p-4">

                        <div class="flex items-center gap-3">

                            <i data-lucide="folder"
                                class="size-5 text-primary">
                            </i>

                            <h4 class="font-bold">

                                {{ __('permissions.groups.' . $group) }}

                            </h4>

                            <span class="rounded-full bg-primary/10
                                px-2 py-1 text-xs text-primary">

                                {{ $items->count() }}

                            </span>

                        </div>

                        {{-- Select Group --}}
                        <label class="flex cursor-pointer
                            items-center gap-2 text-sm">

                            <input
                                type="checkbox"
                                class="group-checkbox size-4 accent-primary"
                            >

                            تحديد الكل

                        </label>

                    </div>

                    {{-- Group Permissions --}}
                    <div class="grid grid-cols-1 gap-3
                        p-4 sm:grid-cols-2 xl:grid-cols-3">

                        @foreach ($items as $permission)

                            <label class="flex cursor-pointer
                                items-center gap-3 rounded-lg
                                border border-border p-4
                                hover:border-primary
                                hover:bg-primary/5">

                                <input
                                    type="checkbox"
                                    name="permissions[]"
                                    value="{{ $permission->id }}"
                                    class="permission-checkbox
                                        size-4 shrink-0 accent-primary"

                                    @checked(in_array(
                                        $permission->id,
                                        $selectedPermissions
                                    ))
                                >

                                <span class="text-sm">

                                    {{ __('permissions.' . $permission->name) }}

                                </span>

                            </label>

                        @endforeach

                    </div>

                </div>

            @empty

                <p class="p-6 text-center text-text-secondary">

                    لا توجد صلاحيات مسجلة.

                </p>

            @endforelse

        </div>

    </div>

    {{-- Form Actions --}}
    <div class="flex items-center justify-end gap-3">

        <a href="{{ route('roles.index') }}"
            class="rounded-xl border border-border
            bg-surface px-6 py-3 text-sm
            text-text-secondary hover:bg-background">

            إلغاء

        </a>

        <x-button type="submit" variant="primary">

            <i data-lucide="save" class="size-4"></i>

            {{ $buttonText }}

        </x-button>

    </div>

</div>