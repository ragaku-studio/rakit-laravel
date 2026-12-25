@props(['values'])

@php($path = \App\Filament\Support\ChartPath::make($values, max($values), 100, 40, 3))

<svg viewBox="0 0 100 40" preserveAspectRatio="none" {{ $attributes->class(['rk-reveal h-10 w-28 shrink-0']) }} aria-hidden="true">
    <path d="{{ $path['area'] }}" fill="currentColor" fill-opacity="0.12" />
    <path d="{{ $path['line'] }}" fill="none" stroke="currentColor" stroke-width="1.5" vector-effect="non-scaling-stroke" />
</svg>
