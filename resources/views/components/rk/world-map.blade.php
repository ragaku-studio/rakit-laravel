@props(['markers' => ['id', 'sg', 'my']])

@php
    // Positions are in the coordinate space of public/images/world-map.svg.
    $places = [
        'id' => ['Indonesia', 796.7, 250.6],
        'sg' => ['Singapore', 788.3, 229.6],
        'my' => ['Malaysia', 782.5, 224.7],
        'au' => ['Australia', 872.2, 302.8],
    ];
    $map = asset('images/world-map.svg');
@endphp

<div {{ $attributes->class(['flex items-center rounded-xl border border-gray-200 bg-gray-50 p-3 dark:border-white/10 dark:bg-white/5']) }}>
    <svg viewBox="0 0 1000 390" class="h-auto w-full" role="img" aria-label="World map highlighting {{ collect($markers)->map(fn (string $code): string => $places[$code][0])->implode(', ') }}">
        <use href="{{ $map }}#land" class="fill-gray-300 dark:fill-white/15" />
        @foreach ($markers as $code)
            @php([$name, $x, $y] = $places[$code])
            <use href="{{ $map }}#{{ $code }}" class="fill-primary-400 dark:fill-primary-500" />
        @endforeach
        @foreach ($markers as $code)
            @php([$name, $x, $y] = $places[$code])
            <g>
                <title>{{ $name }}</title>
                <circle cx="{{ $x }}" cy="{{ $y }}" r="18" class="fill-primary-600/25" />
                <circle cx="{{ $x }}" cy="{{ $y }}" r="8" class="fill-primary-800 stroke-white dark:fill-warning-400" stroke-width="2" />
            </g>
        @endforeach
    </svg>
</div>
