<div class="space-y-6">

    {{-- Personal Information --}}
    <div class="rounded-2xl border border-border bg-surface p-6">

        <div class="mb-6 flex items-center gap-3">

            <div class="flex size-10 items-center justify-center
                        rounded-xl bg-primary/10 text-primary">
                <i data-lucide="user-round" class="size-5"></i>
            </div>

            <div>
                <h3 class="font-bold">البيانات الشخصية</h3>

                <p class="text-sm text-text-secondary">
                    بيانات المستخدم الأساسية
                </p>
            </div>

        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            <x-input
                name="name"
                label="اسم المستخدم"
                placeholder="أدخل الاسم الكامل"
                :value="$user->name ?? ''"
                icon-start="user"
                required
            />

            <x-input
                name="email"
                type="email"
                label="البريد الإلكتروني"
                placeholder="example@email.com"
                :value="$user->email ?? ''"
                icon-start="mail"
                required
            />

            <x-input
                name="phone"
                type="tel"
                label="رقم الهاتف"
                placeholder="09xxxxxxxx"
                :value="$user->phone ?? ''"
                icon-start="phone"
            />

            <x-input
                name="age"
                type="number"
                label="العمر"
                placeholder="مثال: 25"
                :value="$user->age ?? ''"
                min="1"
                max="120"
            />

            <x-select
                name="gender"
                label="الجنس"
                :options="[
                    'male' => 'ذكر',
                    'female' => 'أنثى',
                ]"
                :value="$user->gender ?? null"
                placeholder="اختر الجنس"
            />

            <x-select
                name="status"
                label="حالة الحساب"
                :options="[
                    'active' => 'نشط',
                    'inactive' => 'غير نشط',
                    'suspended' => 'موقوف',
                ]"
                :value="$user->status ?? 'active'"
                required
                :disabled="isset($user) && $user->id === auth()->id()"
            />

            <div class="md:col-span-2">

                <x-file-input
                    name="avatar"
                    label="الصورة الشخصية"
                    accept="image/jpeg,image/png,image/webp"
                    hint="JPG أو PNG أو WEBP بحد أقصى 2 ميجابايت"
                />

                @if (isset($user) && $user->avatar)

                    <div class="mt-3 flex items-center gap-3">

                        <x-avatar
                            :name="$user->name"
                            :src="asset($user->avatar)"
                            size="lg"
                        />

                        <span class="text-sm text-text-secondary">
                            الصورة الحالية
                        </span>

                    </div>

                @endif

            </div>

        </div>

    </div>

    {{-- Account Information --}}
    <div class="rounded-2xl border border-border bg-surface p-6">

        <div class="mb-6 flex items-center gap-3">

            <div class="flex size-10 items-center justify-center
                        rounded-xl bg-secondary/10 text-secondary">
                <i data-lucide="lock-keyhole" class="size-5"></i>
            </div>

            <div>
                <h3 class="font-bold">تسجيل الدخول والدور</h3>

                <p class="text-sm text-text-secondary">
                    كلمة المرور والصلاحيات
                </p>
            </div>

        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            <x-password-input
                name="password"
                label="كلمة المرور"
                :required="!isset($user)"
                autocomplete="new-password"
            />

            <x-password-input
                name="password_confirmation"
                label="تأكيد كلمة المرور"
                :required="!isset($user)"
                autocomplete="new-password"
            />

            <div class="md:col-span-2 max-w-xl">

               <div class="md:col-span-2">

    <label class="mb-3 block font-medium">
        أدوار المستخدم
    </label>

    @php
        $selectedRoles = old(
            'role_ids',
            isset($user)
                ? $user->roles->pluck('id')->toArray()
                : []
        );
    @endphp

    <div class="grid grid-cols-2 gap-3">

        @foreach ($roles as $id => $name)

            <label class="flex items-center gap-3 rounded-xl
                          border border-border bg-surface p-4">

                <input
                    type="checkbox"
                    name="role_ids[]"
                    value="{{ $id }}"
                    @checked(in_array($id, $selectedRoles))
                    @disabled(isset($user) && $user->id === auth()->id())
                    class="size-4 accent-primary"
                >

                <span>{{ $name }}</span>

            </label>

        @endforeach

    </div>

    @error('role_ids')
        <p class="mt-2 text-sm text-error">{{ $message }}</p>
    @enderror

    @error('role_ids.*')
        <p class="mt-2 text-sm text-error">{{ $message }}</p>
    @enderror

</div>

            </div>

        </div>

        @isset($user)

            <p class="mt-4 text-sm text-text-secondary">
                اترك كلمة المرور فارغة إذا لم ترغب في تغييرها.

                @if ($user->id === auth()->id())
                    لا يمكنك تغيير دورك أو حالة حسابك من هذه الصفحة.
                @endif
            </p>

        @endisset

    </div>

    {{-- Actions --}}
    <div class="flex items-center justify-end gap-3">

        <x-button
            :href="route('users.index')"
            variant="ghost"
        >
            إلغاء
        </x-button>

        <x-button
            type="submit"
            variant="primary"
            icon-start="save"
        >
            {{ $buttonText }}
        </x-button>

    </div>

</div>