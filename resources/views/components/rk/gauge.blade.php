@props(['segments', 'max' => 100])

<div class="relative mx-auto w-full max-w-64">
    <svg viewBox="0 0 240 132" class="w-full" role="img" aria-label="Gauge chart">
        <path d="M 20 120 A 100 100 0 0 1 220 120" fill="none" stroke-width="14" stroke-linecap="round" pathLength="100" class="stroke-gray-200 dark:stroke-white/10" />
        @php($offset = 0)
        @foreach ($segments as $segment)
            @php($share = $segment['value'] / $max * 100)
            <path d="M 20 120 A 100 100 0 0 1 220 120" fill="none" stroke="currentColor" stroke-width="14" pathLength="100" stroke-linecap="{{ count($segments) === 1 ? 'round' : 'butt' }}" class="rk-sweep {{ $segment['class'] }}" stroke-dasharray="{{ $share }} 100" stroke-dashoffset="{{ -$offset }}" />
            @php($offset += $share)
        @endforeach
    </svg>
    <div class="absolute inset-x-0 bottom-1 text-center">{{ $slot }}</div>
</div>
