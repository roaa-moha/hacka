<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'لوحة التحكم') | Hackathon Hub</title>

    <link rel="icon" href="{{ asset('images/logo.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-background font-sans text-text-primary">

    <div class="flex min-h-screen flex-col lg:flex-row">

        {{-- Sidebar --}}
        <x-shared.sidebar />

        {{-- Main Content --}}
        <div class="flex min-w-0 flex-1 flex-col">

            {{-- Navbar --}}
            <x-shared.navbar />

            <main class="flex-1 p-6">

                @if (session('success'))
                    <div class="mb-5 rounded-xl bg-success/10
                        p-4 text-success">

                        {{ session('success') }}

                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 rounded-xl bg-error/10
                        p-4 text-error">

                        {{ session('error') }}

                    </div>
                @endif

                @yield('content')

            </main>

            {{-- Footer --}}
            <footer class="border-t border-border bg-surface
                p-4 text-center text-sm text-text-secondary">

                جميع الحقوق محفوظة
                &copy; {{ date('Y') }} Hackathon Hub

            </footer>

        </div>

    </div>

</body>

</html>