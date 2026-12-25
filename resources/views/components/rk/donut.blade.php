@props(['segments', 'total' => null, 'label' => 'Total', 'thickness' => 16])

@php
    $sum = array_sum(array_column($segments, 'value')) ?: 1;
    $offset = 0;
@endphp

<div class="relative mx-auto h-48 w-48 shrink-0">
    <svg viewBox="0 0 120 120" class="h-full w-full -rotate-90" role="img" aria-label="Donut chart">
        @foreach ($segments as $segment)
            @php($share = $segment['value'] / $sum * 100)
            <circle cx="60" cy="60" r="{{ 56 - $thickness / 2 }}" fill="none" stroke="currentColor" stroke-width="{{ $thickness }}" pathLength="100" class="rk-sweep transition hover:opacity-80 {{ $segment['class'] }}" stroke-dasharray="{{ $share }} {{ 100 - $share }}" stroke-dashoffset="{{ -$offset }}"><title>{{ $segment['label'] }}: {{ number_format($segment['value']) }}</title></circle>
            @php($offset += $share)
        @endforeach
    </svg>
    @if ($total !== null)
    <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
        <span class="font-[Outfit] text-2xl font-bold text-gray-900 dark:text-white"><x-rk.count :value="$total" /></span>
        <span class="text-xs text-gray-600 dark:text-gray-400">{{ $label }}</span>
    </div>
    @endif
</div>
