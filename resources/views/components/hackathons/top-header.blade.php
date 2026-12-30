<header class="border-b border-white/10 bg-dark text-white">
    <div class="mx-auto flex h-[72px] max-w-7xl items-center justify-between gap-3 px-4 sm:px-7 lg:px-8">
        <a href="{{ route('hackathons.index') }}" class="flex items-center gap-3" aria-label="إدارة الهاكاثونات">
            <span class="flex size-10 items-center justify-center rounded-xl bg-primary text-xl font-bold">⌘</span>
            <span class="text-xl font-extrabold tracking-tight" dir="ltr">Hackathon <span class="text-accent">Hub</span></span>
            <span class="hidden border-r border-white/20 pr-3 text-xs text-white/60 sm:inline">مساحة المنظّم</span>
        </a>
        <div class="flex items-center gap-3">
            <a href="{{ route('hackathons.index') }}" class="hidden text-sm text-white/70 transition hover:text-white sm:inline">الهاكاثونات</a>
            <span class="flex size-9 items-center justify-center rounded-full border border-white/25 bg-white/10 text-sm font-bold">{{ mb_substr(auth()->user()->name ?? 'م', 0, 1) }}</span>
            <span class="hidden max-w-40 truncate text-sm font-medium sm:inline">{{ auth()->user()->name ?? 'المستخدم' }}</span>
        </div>
    </div>
</header>
