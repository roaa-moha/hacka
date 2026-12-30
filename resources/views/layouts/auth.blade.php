<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'المصادقة') | Hackathon Hub</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="min-h-screen bg-background font-sans text-text-primary">

    <main class="grid min-h-screen lg:grid-cols-2">

        {{-- Form Section --}}
        <section class="flex flex-col bg-surface px-6 py-8 sm:px-12 lg:px-16">

            {{-- Logo --}}
            <div class="flex items-center gap-3" dir="ltr">

                <div class="flex size-11 items-center justify-center
                    rounded-xl bg-primary text-white shadow-lg shadow-primary/20">

                    <i data-lucide="code-xml" class="size-6"></i>

                </div>

                <span class="text-xl font-bold text-dark">
                    Hackathon<span class="text-primary">Hub</span>
                </span>

            </div>

            {{-- Page Content --}}
            <div class="mx-auto flex w-full max-w-md flex-1
                flex-col justify-center py-12">

                @yield('content')

            </div>

            {{-- Footer --}}
            <footer class="text-center text-sm text-text-secondary">
                جميع الحقوق محفوظة &copy; {{ date('Y') }} Hackathon Hub
            </footer>

        </section>

        {{-- Branding Section --}}
        <aside class="relative m-4 hidden overflow-hidden
            rounded-3xl bg-dark p-12 text-white lg:flex
            lg:flex-col lg:items-center lg:justify-center">

            <div aria-hidden="true"
                class="absolute -top-24 -right-24 size-96
                rounded-full bg-primary/30 blur-3xl">
            </div>

            <div aria-hidden="true"
                class="absolute -bottom-24 -left-24 size-96
                rounded-full bg-secondary/30 blur-3xl">
            </div>

            <div class="relative z-10 w-full max-w-lg text-center">

                {{-- Illustration --}}
                <div class="relative mx-auto mb-14 flex h-64
                    max-w-sm items-center justify-center">

                    <div class="absolute size-64 rounded-full
                        border border-white/10">
                    </div>

                    <div class="absolute size-52 rounded-full
                        border border-dashed border-white/20">
                    </div>

                    <div class="relative flex h-44 w-64 flex-col
                        rounded-2xl border border-white/20
                        bg-white/10 p-5 shadow-2xl backdrop-blur-xl">

                        <div class="flex gap-2" dir="ltr">
                            <span class="size-2.5 rounded-full bg-error"></span>
                            <span class="size-2.5 rounded-full bg-warning"></span>
                            <span class="size-2.5 rounded-full bg-accent"></span>
                        </div>

                        <div class="flex flex-1 items-center justify-center">
                            <i data-lucide="code-xml"
                                class="size-20 text-accent">
                            </i>
                        </div>

                    </div>

                    <div class="absolute top-4 left-2 flex size-16
                        -rotate-12 items-center justify-center
                        rounded-2xl bg-secondary shadow-xl">

                        <i data-lucide="users" class="size-8"></i>

                    </div>

                    <div class="absolute right-0 bottom-3 flex size-16
                        rotate-12 items-center justify-center
                        rounded-2xl bg-primary shadow-xl">

                        <i data-lucide="trophy" class="size-8"></i>

                    </div>

                </div>

                <span class="mb-5 inline-flex items-center gap-2
                    rounded-full border border-white/10
                    bg-white/5 px-4 py-2 text-sm text-accent">

                    <i data-lucide="sparkles" class="size-4"></i>

                    مساحة للابتكار والإبداع

                </span>

                <h2 class="mb-5 text-4xl leading-tight font-bold">
                    حيث تبدأ الأفكار
                    <span class="text-accent">وتصنع المستقبل</span>
                </h2>

                <p class="mx-auto max-w-sm text-lg leading-relaxed
                    text-slate-300">

                    منصة متكاملة لتنظيم وإدارة الهاكاثونات،
                    وتمكين المبدعين من تحويل أفكارهم إلى واقع.

                </p>

                <div class="mt-10 flex justify-center gap-2">
                    <span class="h-1.5 w-8 rounded-full bg-accent"></span>
                    <span class="size-1.5 rounded-full bg-white/30"></span>
                    <span class="size-1.5 rounded-full bg-white/30"></span>
                </div>

            </div>

        </aside>

    </main>



</body>

</html>