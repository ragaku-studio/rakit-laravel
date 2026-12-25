@props(['value', 'note' => null])

@php($down = str_starts_with($value, '-'))

<span class="inline-flex items-center gap-1.5 font-sans text-xs font-normal tracking-normal text-gray-600 dark:text-gray-400">
    <span @class([
        'rounded-full px-2 py-0.5 font-semibold',
        'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400' => ! $down,
        'bg-rose-50 text-rose-700 dark:bg-rose-500/15 dark:text-rose-400' => $down,
    ])>{{ $value }}</span>
    {{ $note }}
</span>
