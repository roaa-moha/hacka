<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>تسجيل شركة | Hackathon Hub</title>

    <link rel="icon" href="{{ asset('images/logo.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-background font-sans text-text-primary">

    <main class="mx-auto max-w-4xl px-4 py-10">

        {{-- Header --}}
        <div class="mb-8 text-center">

            <img src="{{ asset('images/logo.png') }}" alt="Hackathon Hub"
                class="mx-auto mb-4 h-24 w-auto object-contain">

            <h1 class="text-3xl font-bold text-text-primary">
                تسجيل جهة منظمة
            </h1>

            <p class="mt-2 text-text-secondary">
                سجّل بيانات جهتك للانضمام إلى منصة Hackathon Hub
            </p>

        </div>

        <form method="POST" action="{{ route('organizations.register.store') }}" enctype="multipart/form-data"
            class="space-y-6">
            @csrf

            {{-- Account Data --}}
            <div class="rounded-2xl border border-border bg-surface p-6">

                <div class="mb-6 flex items-center gap-3">

                    <div
                        class="flex size-11 items-center justify-center
                                rounded-xl bg-primary/10 text-primary">
                        <i data-lucide="building-2" class="size-6"></i>
                    </div>

                    <div>
                        <h2 class="text-lg font-bold">
                            بيانات حساب الجهة
                        </h2>

                        <p class="text-sm text-text-secondary">
                            تُستخدم لتسجيل الدخول بعد قبول الطلب
                        </p>
                    </div>

                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    <x-input name="name" label="اسم الجهة" placeholder="أدخل الاسم الرسمي للجهة"
                        icon-start="building-2" required />

                    <x-input name="email" type="email" label="البريد الإلكتروني" placeholder="info@company.com"
                        icon-start="mail" required />

                    <x-input name="phone" type="tel" label="رقم الهاتف" placeholder="09xxxxxxxx"
                        icon-start="phone" />

                    <div class="hidden md:block"></div>

                    <x-password-input name="password" label="كلمة المرور" required />

                    <x-password-input name="password_confirmation" label="تأكيد كلمة المرور" required />

                </div>

            </div>

            {{-- Organization Details --}}
            <div class="rounded-2xl border border-border bg-surface p-6">

                <div class="mb-6 flex items-center gap-3">

                    <div
                        class="flex size-11 items-center justify-center
                                rounded-xl bg-secondary/10 text-secondary">
                        <i data-lucide="clipboard-list" class="size-6"></i>
                    </div>

                    <div>
                        <h2 class="text-lg font-bold">
                            تفاصيل الجهة المنظمة
                        </h2>

                        <p class="text-sm text-text-secondary">
                            معلومات إضافية تساعد الإدارة على مراجعة الطلب
                        </p>
                    </div>

                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    <x-select name="type" label="نوع الجهة" :options="[
                        'university' => 'جامعة',
                        'company' => 'شركة',
                        'government' => 'جهة حكومية',
                        'nonprofit' => 'منظمة غير ربحية',
                        'other' => 'أخرى',
                    ]" placeholder="اختر نوع الجهة"
                        required />

                    <x-input name="website" type="url" label="الموقع الإلكتروني" placeholder="https://example.com"
                        icon-start="globe" />

                    <div class="md:col-span-2">

                        <x-input name="address" label="عنوان الجهة" placeholder="المدينة والعنوان"
                            icon-start="map-pin" />

                    </div>

                    <div class="md:col-span-2">

                        <x-textarea name="description" label="نبذة عن الجهة"
                            placeholder="اكتب نبذة مختصرة عن نشاط الجهة..." rows="4" />

                    </div>

                    <x-file-input name="logo" label="شعار الجهة" accept=".jpg,.jpeg,.png,.webp"
                        hint="صورة JPG أو PNG أو WEBP، بحد أقصى 2MB" />

                    <x-file-input name="document" label="المستند الرسمي" accept=".pdf,.jpg,.jpeg,.png,.webp"
                        hint="مستند يثبت هوية الجهة، PDF أو صورة، بحد أقصى 5MB" />

                </div>

            </div>

            {{-- Notice --}}
            <div
                class="flex items-start gap-3 rounded-xl
                        border border-primary/20 bg-primary/5 p-4">

                <i data-lucide="info" class="mt-0.5 size-5 shrink-0 text-primary"></i>

                <p class="text-sm leading-7 text-text-secondary">
                    بعد إرسال الطلب، ستتم مراجعة بيانات الجهة
                    والمستند الرسمي من قِبل الإدارة.
                    لن تتمكن الجهة من تسجيل الدخول حتى الموافقة على طلبها.
                </p>

            </div>

            {{-- Actions --}}
            <div class="flex flex-wrap items-center justify-between gap-4">

                <x-button :href="route('login')" variant="ghost" icon-start="arrow-right">
                    العودة لتسجيل الدخول
                </x-button>

                <x-button type="submit" variant="primary" size="lg" icon-start="send">
                    إرسال طلب التسجيل
                </x-button>

            </div>

        </form>

    </main>

</body>

</html>
