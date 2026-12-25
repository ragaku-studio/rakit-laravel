@props(['title' => null, 'subtitle' => null])

<div {{ $attributes->class(['rk-card min-w-0 p-5 sm:p-6']) }}>
    @if ($title)
        <div class="mb-5 flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="font-[Outfit] text-lg font-semibold text-gray-900 dark:text-white">{{ $title }}</h2>
                @if ($subtitle)
                    <p class="mt-0.5 text-sm text-gray-600 dark:text-gray-400">{{ $subtitle }}</p>
                @endif
            </div>
            {{ $actions ?? '' }}
        </div>
    @endif

    {{ $slot }}
</div>
