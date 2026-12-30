@props([
    'headers' => [],
    'empty' => 'لا توجد بيانات',
    'hasRows' => true,
    'colspan' => null,
])

<div {{ $attributes->class([
    'w-full overflow-hidden rounded-2xl border border-border bg-surface shadow-sm'
]) }}>

    <div class="w-full overflow-x-auto">

        <table class="w-full min-w-[650px] text-sm">

            @if (count($headers))
                <thead class="bg-background">
                    <tr>
                        @foreach ($headers as $header)
                            <th
                                scope="col"
                                class="whitespace-nowrap border-b border-border
                                       px-5 py-4 text-right font-semibold text-text-primary"
                            >
                                {{ $header }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
            @endif

            <tbody class="divide-y divide-border text-text-primary">

                @if ($hasRows)

                    {{ $slot }}

                @else

                    <tr>
                        <td
                            colspan="{{ $colspan ?? max(count($headers), 1) }}"
                            class="px-5 py-14 text-center text-text-secondary"
                        >
                            <div class="flex flex-col items-center gap-3">

                                <div class="flex size-12 items-center justify-center
                                            rounded-xl bg-primary/10 text-primary">

                                    <i data-lucide="inbox" class="size-6"></i>

                                </div>

                                <span>{{ $empty }}</span>

                            </div>
                        </td>
                    </tr>

                @endif

            </tbody>

        </table>

    </div>

</div>