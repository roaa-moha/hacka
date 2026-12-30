<aside class="flex w-full shrink-0 flex-col bg-dark
    text-white lg:sticky lg:top-0 lg:h-screen lg:w-64">

    {{-- Logo --}}
    <div class="px-6 py-6 text-center">

        <img src="{{ asset('images/logo.png') }}" alt="Hackathon Hub" class="mx-auto mb-3 h-20 w-auto object-contain">

        <h2 class="text-xl font-bold" dir="ltr">
            Hackathon <span class="text-accent">Hub</span>
        </h2>

        <p class="mt-2 text-xs text-white/50">
            نظام إدارة الهاكاثونات
        </p>

    </div>

    {{-- Gradient Line --}}
    <div class="h-1 bg-linear-to-l
        from-accent via-primary to-secondary">
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 space-y-6 overflow-y-auto p-4">

        {{-- Main Menu --}}
        <div class="space-y-2">

            <p class="px-4 text-xs text-white/40">
                القائمة الرئيسية
            </p>

            <x-shared.sidebar-link :href="route('dashboard')" icon="layout-dashboard" :active="request()->routeIs('dashboard')">
                لوحة التحكم
            </x-shared.sidebar-link>

        </div>

        {{-- System Management --}}
        <div class="space-y-2">

            <p class="px-4 text-xs text-white/40">
                إدارة النظام
            </p>

            @can('roles.view')
                <x-shared.sidebar-link :href="route('roles.index')" icon="shield-check" :active="request()->routeIs('roles.*')">
                    الأدوار والصلاحيات
                </x-shared.sidebar-link>
            @endcan

            @if (auth()->user()->hasRole('Super Admin') ||
                    auth()->user()->can('users.view') ||
                    auth()->user()->can('organization.users.view'))
                <x-shared.sidebar-link :href="route('users.index')" icon="users" :active="request()->routeIs('users.*', 'organization-users.*')">
                    المستخدمون
                </x-shared.sidebar-link>
            @endif
            @can('organizations.view')
                <x-shared.sidebar-link :href="route('organizations.index')" icon="building-2" :active="request()->routeIs('organizations.index', 'organizations.show')">
                    الشركات المنظمة
                </x-shared.sidebar-link>
            @endcan

            @if (auth()->user()->hasRole('Super Admin') || auth()->user()->can('hackathons.view'))
                <x-shared.sidebar-link :href="route('hackathons.index')" icon="calendar-days" :active="request()->routeIs('hackathons.*')">
                    إدارة الهاكاثونات
                </x-shared.sidebar-link>
            @endif

        </div>

    </nav>

    {{-- Logout --}}
    <div class="border-t border-white/10 p-4">

        <form method="POST" action="{{ route('logout') }}">

            @csrf

            <button type="submit"
                class="flex w-full items-center gap-3
                    rounded-xl px-4 py-3 text-sm
                    text-error hover:bg-error/10">

                <i data-lucide="log-out" class="size-5"></i>

                تسجيل الخروج

            </button>

        </form>

    </div>

</aside>
