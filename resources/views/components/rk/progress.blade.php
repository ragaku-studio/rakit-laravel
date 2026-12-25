@props(['value'])

<div {{ $attributes->class(['flex w-32 shrink-0 items-center gap-3']) }}>
    <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-gray-200 dark:bg-white/10">
        <div class="rk-grow-x h-full rounded-full bg-linear-to-r from-primary-400 to-primary-600" style="width: {{ $value }}%"></div>
    </div>
    <span class="w-9 text-right text-xs font-semibold text-gray-700 dark:text-gray-200">{{ $value }}%</span>
</div>
