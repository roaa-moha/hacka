<div class="space-y-6">

    @if (!isset($user))

        <div class="rounded-xl border border-primary/20 bg-primary/5 p-4">

            <p class="text-sm leading-7 text-text-secondary">
                أدخل البريد الإلكتروني أولًا.
                إذا كان الحساب موجودًا، سيتم ربطه بجهتك عند الحفظ
                دون تغيير بياناته.

                إذا كان جديدًا، أكمل بياناته وكلمة المرور.
            </p>

        </div>

    @endif

    <div class="rounded-2xl border border-border bg-surface p-6">

        <h3 class="mb-6 text-lg font-bold">
            البيانات الشخصية
        </h3>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            <x-input
                name="email"
                type="email"
                label="البريد الإلكتروني"
                :value="$user->email ?? ''"
                required
            />

            <x-input
                name="name"
                label="اسم المستخدم"
                :value="$user->name ?? ''"
            />

            <x-input
                name="phone"
                type="tel"
                label="رقم الهاتف"
                :value="$user->phone ?? ''"
            />

            <x-input
                name="age"
                type="number"
                label="العمر"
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

            <div class="md:col-span-2">

                <x-file-input
                    name="avatar"
                    label="الصورة الشخصية"
                    accept="image/jpeg,image/png,image/webp"
                    hint="JPG أو PNG أو WEBP، بحد أقصى 2MB"
                />

                @if (isset($user) && $user->avatar)
                    <div class="mt-3">
                        <x-avatar
                            :name="$user->name"
                            :src="asset($user->avatar)"
                            size="lg"
                        />
                    </div>
                @endif

            </div>

        </div>

    </div>

    <div class="rounded-2xl border border-border bg-surface p-6">

        <h3 class="mb-6 text-lg font-bold">
            بيانات تسجيل الدخول
        </h3>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            <x-password-input
                name="password"
                label="كلمة المرور"
            />

            <x-password-input
                name="password_confirmation"
                label="تأكيد كلمة المرور"
            />

        </div>

        <p class="mt-4 text-sm text-text-secondary">
            @isset($user)
                اترك كلمة المرور فارغة للاحتفاظ بالكلمة الحالية.
            @else
                كلمة المرور مطلوبة للحساب الجديد فقط.
            @endisset
        </p>

    </div>

    @if ($errors->any())
        <div class="rounded-xl border border-error/20 bg-error/5 p-4 text-error">
            <ul class="list-inside list-disc space-y-1 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="flex justify-end gap-3">

        <x-button
            :href="route('organization-users.index')"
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