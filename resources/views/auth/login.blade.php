<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>تسجيل الدخول | Hackathon Hub</title>

    <link rel="icon" href="{{ asset('images/logo.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-background font-sans text-text-primary">

    <main class="grid min-h-screen lg:grid-cols-2">

        <section class="flex items-center justify-center
            px-6 py-12 lg:px-12 md:mr-28">

            <div class="w-full max-w-lg rounded-3xl p-0.75
                bg-linear-to-br from-accent via-primary to-secondary
                shadow-xl">

                <div class="rounded-[21px] bg-surface p-8 sm:p-12">

                    <img
                        src="{{ asset('images/logo.png') }}"
                        alt="Hackathon Hub"
                        class="mx-auto mb-6 h-24 w-auto object-contain"
                    >

                    {{-- Header --}}
                    <div class="mb-8 text-center">

                        <h1 class="mb-3 text-3xl font-bold">
                            تسجيل الدخول
                        </h1>

                        <p class="text-text-secondary">
                            مرحباً بعودتك، سجل دخولك للمتابعة.
                        </p>

                    </div>

                    {{-- Success Message --}}
                    @if (session('success'))
                        <div class="mb-5 rounded-xl bg-success/10
                            p-4 text-sm text-success">

                            {{ session('success') }}

                        </div>
                    @endif

                    {{-- Login Form --}}
                    <form
                        method="POST"
                        action="{{ route('login.store') }}"
                        class="space-y-6"
                    >

                        @csrf

                        <x-input
                            name="email"
                            type="email"
                            label="البريد الإلكتروني"
                            placeholder="name@example.com"
                            :value="old('email')"
                            icon-start="mail"
                            autocomplete="username"
                            required
                        />

                        <x-password-input
                            name="password"
                            label="كلمة المرور"
                            placeholder="أدخل كلمة المرور"
                            autocomplete="current-password"
                            required
                        />

                        <x-button
                            type="submit"
                            variant="primary"
                            size="lg"
                            :full-width="true"
                        >
                            تسجيل الدخول
                        </x-button>

                    </form>

                    {{-- Footer --}}
                    <p class="mt-10 border-t border-border pt-6
                        text-center text-sm text-text-secondary">

                        &copy; {{ date('Y') }} Hackathon Hub

                    </p>
<div class="mt-6 text-center">

    <p class="mb-2 text-sm text-text-secondary">
        هل أنت شركة أو جهة منظمة؟
    </p>

    <a
        href="{{ route('organizations.register') }}"
        class="font-medium text-primary hover:text-primary-hover hover:underline"
    >
        إنشاء حساب جهة منظمة
    </a>

</div>
                </div>

            </div>

        </section>

        <section class="flex items-center justify-center
            px-6 py-12 lg:px-10">

            <div class="absolute -top-24 -right-24 size-96
                rounded-full bg-primary/30 blur-3xl">
            </div>

            <div class="absolute -bottom-24 -left-24 size-96
                rounded-full bg-secondary/30 blur-3xl">
            </div>

            <div class="absolute top-1/2 left-0 size-64
                rounded-full bg-accent/10 blur-3xl">
            </div>

            {{-- Branding Content --}}
            <div class="relative text-center">

                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Hackathon Hub"
                    class="mx-auto mb-8 h-64 w-full object-contain"
                >

                <h2 class="mb-6 text-5xl font-bold" dir="ltr">
                    Hackathon
                    <span class="bg-linear-to-r from-accent
                        via-primary to-secondary
                        bg-clip-text text-transparent">
                        Hub
                    </span>
                </h2>

                <h3 class="mb-4 text-2xl font-bold">
                    حيث تبدأ الأفكار
                </h3>

                <p class="mx-auto max-w-sm text-lg
                    leading-relaxed text-dark">

                    منصتك المتكاملة لتنظيم وإدارة الهاكاثونات
                    وتحويل الأفكار إلى واقع.

                </p>

                <p class="mt-8 font-medium text-primary">
                    نظم · تعاون · ابتكر
                </p>

            </div>

        </section>

    </main>

</body>

</html>