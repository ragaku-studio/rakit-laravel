@props(['options', 'model' => 'tab'])

<div class="inline-flex flex-wrap items-center rounded-lg bg-gray-100 p-1 dark:bg-white/5">
    @foreach ($options as $key => $label)
        <button
            type="button"
            x-on:click="{{ $model }} = '{{ $key }}'"
            x-bind:aria-pressed="{{ $model }} === '{{ $key }}'"
            x-bind:class="{{ $model }} === '{{ $key }}' ? 'bg-white text-gray-900 shadow-xs dark:bg-gray-800 dark:text-white' : 'text-gray-600 dark:text-gray-400'"
            class="rounded-md px-3 py-1.5 text-xs font-semibold transition"
        >{{ $label }}</button>
    @endforeach
</div>
