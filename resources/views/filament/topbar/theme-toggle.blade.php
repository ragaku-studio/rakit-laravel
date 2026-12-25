<button
    type="button"
    x-data="{}"
    x-on:click="$dispatch('theme-changed', document.documentElement.classList.contains('dark') ? 'light' : 'dark')"
    class="rounded-lg border border-gray-200 p-2 text-gray-600 dark:border-white/10 dark:text-gray-300"
    aria-label="Toggle dark mode"
>
    <x-filament::icon icon="heroicon-o-moon" class="h-5 w-5 dark:hidden" />
    <x-filament::icon icon="heroicon-o-sun" class="hidden h-5 w-5 dark:block" />
</button>
