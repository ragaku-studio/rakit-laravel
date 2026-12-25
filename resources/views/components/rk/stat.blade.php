@props(['label', 'value', 'delta' => null, 'note' => 'vs last month', 'icon' => null])

<div {{ $attributes->class(['rk-card min-w-0 p-5']) }}>
    @if ($icon)
        <div class="mb-5 flex h-11 w-11 items-center justify-center rounded-xl bg-gray-100 text-primary-800 dark:bg-white/5 dark:text-primary-300">
            <x-filament::icon :icon="$icon" class="h-6 w-6" />
        </div>
    @endif
    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $label }}</p>
    <div class="mt-2 flex flex-wrap items-end justify-between gap-2">
        <p class="font-[Outfit] text-2xl font-bold text-gray-900 tabular-nums dark:text-white"><x-rk.count :value="$value" /></p>
        @if ($delta)
            <x-rk.delta :value="$delta" :note="$note" />
        @endif
    </div>
</div>
