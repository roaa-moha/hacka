@props([
    'href' => '#',
    'icon' => null,
    'active' => false,
    'disabled' => false,
])

<a
    href="{{ $disabled ? '#' : $href }}"

    @if ($disabled)
        aria-disabled="true"
        tabindex="-1"
    @endif

    @class([
        'flex items-center gap-3 rounded-xl px-4 py-3',
        'text-sm transition-colors',

        'bg-primary text-white' => $active,

        'text-white/70 hover:bg-white/10 hover:text-white'
            => !$active && !$disabled,

        'pointer-events-none opacity-40 text-white'
            => $disabled,
    ])
>

    @if ($icon)
        <i data-lucide="{{ $icon }}" class="size-5"></i>
    @endif

    <span>{{ $slot }}</span>

</a>