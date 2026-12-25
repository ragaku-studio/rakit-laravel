@props(['axes', 'series', 'max'])

@php
    $count = count($axes);
    $point = function (int $index, float $radius) use ($count): array {
        $angle = deg2rad(-90 + 360 / $count * $index);

        return [round(150 + cos($angle) * $radius, 2), round(125 + sin($angle) * $radius, 2)];
    };
    $polygon = fn (array $radii): string => collect($radii)->map(fn (float $radius, int $index): string => implode(',', $point($index, $radius)))->implode(' ');
@endphp

<div class="relative mx-auto w-full max-w-sm">
    <svg viewBox="0 0 300 250" class="w-full" role="img" aria-label="Radar chart">
        @foreach (range(1, 4) as $ring)
            <polygon points="{{ $polygon(array_fill(0, $count, 22.5 * $ring)) }}" fill="none" class="stroke-gray-200 dark:stroke-white/10" />
        @endforeach
        @foreach ($axes as $index => $axis)
            @php([$x, $y] = $point($index, 90))
            @php([$labelX, $labelY] = $point($index, 106))
            <line x1="150" y1="125" x2="{{ $x }}" y2="{{ $y }}" class="stroke-gray-200 dark:stroke-white/10" />
            <text x="{{ $labelX }}" y="{{ $labelY + 3 }}" text-anchor="{{ abs($labelX - 150) < 5 ? 'middle' : ($labelX > 150 ? 'start' : 'end') }}" class="fill-gray-500 text-[9px]">{{ $axis }}</text>
        @endforeach
        @foreach ($series as $item)
            <polygon points="{{ $polygon(array_map(fn (int|float $value): float => $value / $max * 90, $item['values'])) }}" fill="currentColor" fill-opacity="0.18" stroke="currentColor" stroke-width="2" stroke-linejoin="round" class="rk-pop {{ $item['class'] }}" />
        @endforeach
    </svg>

    @foreach ($series as $item)
        @foreach ($item['values'] as $index => $value)
            @php([$x, $y] = $point($index, $value / $max * 90))
            <div class="absolute -mt-1.5 -ml-1.5 h-3 w-3 {{ $item['class'] }}" style="left: {{ $x / 3 }}%; top: {{ $y / 2.5 }}%">
                <span class="rk-tip block h-3 w-3 rounded-full border-2 border-white bg-current dark:border-gray-900" tabindex="0" data-tip="{{ $item['name'] }} · {{ $axes[$index] }}: {{ $value }}"></span>
            </div>
        @endforeach
    @endforeach
</div>
