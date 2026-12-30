@props(['items' => []])
<nav aria-label="مسار الصفحة" {{ $attributes }}>
    <ol class="flex flex-wrap items-center gap-2 text-sm text-text-secondary">
        @foreach($items as $item)
            @if(!$loop->first)<li aria-hidden="true"><i data-lucide="chevron-left" class="h-4 w-4"></i></li>@endif
            <li>
                @if(!empty($item['url']) && !$loop->last)
                    <a href="{{ $item['url'] }}" class="hover:text-primary-hover hover:underline">{{ $item['label'] }}</a>
                @else
                    <span @if($loop->last) aria-current="page" @endif class="{{ $loop->last ? 'font-medium text-text-primary' : '' }}">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
