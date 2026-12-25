@props(['series', 'labels', 'max', 'suffix' => '', 'height' => 'h-52', 'smooth' => true, 'markers' => false, 'ticks' => null])

@php
    $labels = array_values($labels);
    $hover = array_map(fn (array $item): array => [
        'name' => $item['name'] ?? '',
        'class' => $item['class'],
        'values' => array_values($item['values']),
        // Same vertical mapping as ChartPath: 4 units of padding in a 200 unit box.
        'tops' => array_map(fn (int|float $value): float => round((196 - $value / $max * 192) / 2, 2), array_values($item['values'])),
    ], $series);
@endphp

<div class="flex gap-3">
    <div class="{{ $height }} hidden shrink-0 flex-col justify-between text-right text-[11px] text-gray-500 sm:flex">
        @foreach (range(4, 0) as $step)
            <span>{{ round($max / 4 * $step, 1) }}{{ $suffix }}</span>
        @endforeach
    </div>
    <div class="min-w-0 flex-1" x-data="{ point: null, labels: @js($labels), lines: @js($hover) }">
        <div
            class="relative touch-pan-y"
            x-on:pointermove="const box = $el.getBoundingClientRect(); point = Math.max(0, Math.min(labels.length - 1, Math.round(($event.clientX - box.left) / box.width * (labels.length - 1))))"
            x-on:pointerdown="const box = $el.getBoundingClientRect(); point = Math.max(0, Math.min(labels.length - 1, Math.round(($event.clientX - box.left) / box.width * (labels.length - 1))))"
            x-on:pointerleave="point = null"
        >
            <svg viewBox="0 0 1000 200" preserveAspectRatio="none" class="{{ $height }} block w-full" role="img" aria-label="Line chart">
                @foreach ([4, 52, 100, 148, 196] as $y)
                    <line x1="0" y1="{{ $y }}" x2="1000" y2="{{ $y }}" class="stroke-gray-200 dark:stroke-white/10" vector-effect="non-scaling-stroke" />
                @endforeach
                <g class="rk-reveal">
                    @foreach ($series as $item)
                        @php
                            $path = \App\Filament\Support\ChartPath::make($item['values'], $max, smooth: $smooth);
                            $gradient = 'rk-area-'.\Illuminate\Support\Str::random(8);
                        @endphp
                        <g class="{{ $item['class'] }}">
                            <defs>
                                <linearGradient id="{{ $gradient }}" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="currentColor" stop-opacity="0.32" />
                                    <stop offset="100%" stop-color="currentColor" stop-opacity="0.02" />
                                </linearGradient>
                            </defs>
                            <path d="{{ $path['area'] }}" fill="url(#{{ $gradient }})" />
                            <path d="{{ $path['line'] }}" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" vector-effect="non-scaling-stroke" />
                        </g>
                    @endforeach
                </g>
            </svg>

            @if ($markers)
                @foreach ($hover as $line)
                    @foreach ($line['tops'] as $top)
                        <span class="pointer-events-none absolute -mt-1 -ml-1 h-2 w-2 rounded-full border-2 border-current bg-white dark:bg-gray-900 {{ $line['class'] }}" style="left: {{ $loop->index / (count($labels) - 1) * 100 }}%; top: {{ $top }}%"></span>
                    @endforeach
                @endforeach
            @endif

            <template x-if="point !== null">
                <div class="pointer-events-none absolute inset-0">
                    <div class="absolute inset-y-0 border-l border-dashed border-gray-300 dark:border-white/20" x-bind:style="`left: ${point / (labels.length - 1) * 100}%`"></div>
                    <template x-for="line in lines">
                        <span x-bind:class="line.class" class="absolute -mt-1.5 -ml-1.5 h-3 w-3 rounded-full border-2 border-white bg-current dark:border-gray-900" x-bind:style="`left: ${point / (labels.length - 1) * 100}%; top: ${line.tops[point]}%`"></span>
                    </template>
                    <div class="absolute top-2 z-10 rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs whitespace-nowrap shadow-lg dark:border-white/10 dark:bg-gray-900" x-bind:style="point < labels.length / 2 ? `left: calc(${point / (labels.length - 1) * 100}% + 12px)` : `right: calc(${100 - point / (labels.length - 1) * 100}% + 12px)`">
                        <p class="mb-1 font-semibold text-gray-900 dark:text-white" x-text="labels[point]"></p>
                        <template x-for="line in lines">
                            <p class="flex items-center gap-2 text-gray-600 dark:text-gray-300">
                                <span x-bind:class="line.class"><span class="block h-2 w-2 rounded-full bg-current"></span></span>
                                <span x-text="line.name"></span>
                                <strong class="ms-auto text-gray-900 dark:text-white" x-text="line.values[point].toLocaleString('en-US') + @js($suffix)"></strong>
                            </p>
                        </template>
                    </div>
                </div>
            </template>
        </div>
        <div class="mt-2 flex justify-between text-[11px] text-gray-500">
            @foreach ($ticks ?? $labels as $label)
                <span @class(['max-sm:hidden' => count($ticks ?? $labels) > 12 && $loop->index % 4 !== 0])>{{ $label }}</span>
            @endforeach
        </div>
    </div>
</div>
