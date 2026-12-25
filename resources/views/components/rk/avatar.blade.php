@props(['name'])

<span {{ $attributes->class(['flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary-50 text-xs font-bold uppercase text-primary-800 dark:bg-white/10 dark:text-primary-200']) }} title="{{ $name }}">
    {{ collect(explode(' ', $name))->take(2)->map(fn (string $word): string => mb_substr($word, 0, 1))->implode('') }}
</span>
