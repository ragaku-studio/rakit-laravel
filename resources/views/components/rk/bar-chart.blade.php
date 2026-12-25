@props(['labels', 'series', 'showValues' => false, 'axis' => null])

@php
    $labels = array_values($labels);
    $totals = array_map(fn (int $i): float => array_sum(array_map(fn (array $item): float => $item['values'][$i], $series)), array_keys($labels));
    $single = count($series) === 1;
    $axis ??= ! $single;

    // Round the scale up to four even steps, so every grid line lands on a readable number.
    $rough = max(max($totals), 1) / 4;
    $magnitude = 10 ** floor(log10($rough));
    $step = collect([1, 1.5, 2, 2.5, 3, 4, 5, 6, 8, 10])->first(fn (int|float $factor): bool => $factor * $magnitude >= $rough) * $magnitude;
    $max = $step * 4;
@endphp

<div class="flex gap-3 pt-5">
    @if ($axis)
        <div class="relative h-48 w-7 shrink-0 text-right text-[11px] text-gray-500" aria-hidden="true">
            @foreach (range(0, 4) as $line)
                <span class="absolute right-0 translate-y-1/2" style="bottom: {{ $line * 25 }}%">{{ number_format($step * $line, $step < 1 ? 1 : 0) }}</span>
            @endforeach
        </div>
    @endif

    <div class="min-w-0 flex-1">
        <div class="relative h-48">
            @foreach (range(0, 4) as $line)
                <div class="rk-gridline pointer-events-none absolute inset-x-0 border-t border-gray-200 dark:border-white/10" style="bottom: {{ $line * 25 }}%"></div>
            @endforeach

            <div class="relative flex h-full items-stretch gap-1.5 sm:gap-3">
                @foreach ($labels as $i => $label)
                    <div class="group flex min-w-0 flex-1 flex-col items-center justify-end" tabindex="0" aria-label="{{ $label }}: {{ number_format($totals[$i]) }}">
                        <div class="relative flex w-full flex-col items-center justify-end" style="height: {{ round($totals[$i] / $max * 100, 2) }}%">
                            @if ($showValues)
                                <span class="absolute bottom-full mb-1 text-[11px] text-gray-600 dark:text-gray-400">{{ number_format($totals[$i]) }}</span>
                            @endif
                            <div @class([
                                'pointer-events-none absolute bottom-full z-10 mb-2 rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs whitespace-nowrap opacity-0 shadow-lg transition group-hover:opacity-100 group-focus:opacity-100 dark:border-white/10 dark:bg-gray-900',
                                'left-0' => $i < count($labels) / 2,
                                'right-0' => $i >= count($labels) / 2,
                            ])>
                                <p class="font-semibold text-gray-900 dark:text-white">{{ $label }}</p>
                                @foreach ($series as $item)
                                    <p class="text-gray-600 dark:text-gray-300">{{ $item['name'] }}: <strong>{{ number_format($item['values'][$i]) }}</strong></p>
                                @endforeach
                            </div>
                            <div @class(['rk-grow flex h-full w-full max-w-7 flex-col-reverse overflow-hidden transition group-hover:brightness-110', 'rounded-full' => $single, 'rounded-xl' => ! $single]) style="animation-delay: {{ $i * 45 }}ms">
                                @foreach ($series as $item)
                                    <div @class([$item['class'] => ! $single, 'bg-linear-to-t from-primary-600 to-primary-400' => $single]) style="flex: {{ $item['values'][$i] }}"></div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-2 flex gap-1.5 sm:gap-3">
            @foreach ($labels as $label)
                <span class="min-w-0 flex-1 text-center text-[11px] text-gray-500">{{ $label }}</span>
            @endforeach
        </div>
    </div>
</div>
