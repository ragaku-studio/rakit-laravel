@props(['rings', 'label' => null, 'total' => null])

{{-- Concentric progress rings; each ring is ['label', 'value' (0-100), 'class']. --}}
<div class="relative mx-auto h-52 w-52">
    <svg viewBox="0 0 120 120" class="h-full w-full -rotate-90" role="img" aria-label="Radial chart">
        @foreach ($rings as $index => $ring)
            @php($radius = 54 - $index * 9)
            <circle cx="60" cy="60" r="{{ $radius }}" fill="none" stroke-width="6" class="stroke-gray-100 dark:stroke-white/10" />
            <circle cx="60" cy="60" r="{{ $radius }}" fill="none" stroke="currentColor" stroke-width="6" stroke-linecap="round" pathLength="100" stroke-dasharray="{{ $ring['value'] }} 100" class="rk-sweep transition hover:opacity-80 {{ $ring['class'] }}"><title>{{ $ring['label'] }}: {{ $ring['value'] }}%</title></circle>
        @endforeach
    </svg>
    @if ($total)
        <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
            <span class="text-xs text-gray-500">{{ $label }}</span>
            <span class="font-[Outfit] text-lg font-bold text-gray-900 dark:text-white"><x-rk.count :value="$total" /></span>
        </div>
    @endif
</div>
