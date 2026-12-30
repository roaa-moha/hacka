<header class="sticky top-0 z-20 flex items-center
    justify-between gap-4 border-b border-border
    bg-surface px-6 py-4">

    {{-- Page Title --}}
    <div>

        <h1 class="text-xl font-bold">
            @yield('title', 'HackthonHub')
        </h1>

        <p class="mt-1 text-xs text-text-secondary">
            نظام إدارة الهاكاثونات
        </p>

    </div>

    {{-- User Information --}}
    <div class="flex items-center gap-3">

        <div class="flex size-11 items-center justify-center
            rounded-full bg-primary/10 text-primary">

            <i data-lucide="user-round" class="size-5"></i>

        </div>

        <div class="hidden sm:block">

            <p class="text-sm font-bold">
                {{ auth()->user()->name }}
            </p>

            <p class="text-xs text-text-secondary">
                {{ auth()->user()->email }}
            </p>

        </div>

    </div>

</header>