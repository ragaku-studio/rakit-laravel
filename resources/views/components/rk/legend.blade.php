@props(['items'])

<div {{ $attributes->class(['flex flex-wrap items-center gap-4 text-sm text-gray-600 dark:text-gray-300']) }}>
    @foreach ($items as $label => $color)
        <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full {{ $color }}"></span>{{ $label }}</span>
    @endforeach
</div>
