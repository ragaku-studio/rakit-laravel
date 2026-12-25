@php
    $pages = collect(filament()->getCurrentPanel()->getPages())
        ->map(fn (string $page): array => ['label' => $page::getNavigationLabel(), 'url' => $page::getUrl()])
        ->sortBy('label')
        ->values();
@endphp

<div
    x-data="{ query: '', open: false, pages: @js($pages) }"
    x-on:keydown.window.prevent.cmd.k="$refs.input.focus()"
    x-on:keydown.window.prevent.ctrl.k="$refs.input.focus()"
    x-on:click.outside="open = false"
    x-on:keydown.escape="open = false; $refs.input.blur()"
    class="relative ms-4 hidden w-80 md:block"
>
    <input
        x-ref="input"
        x-model="query"
        x-on:focus="open = true"
        type="search"
        placeholder="Cari halaman...  (Ctrl K)"
        aria-label="Cari halaman"
        class="w-full rounded-lg border border-gray-200 bg-transparent px-3 py-2 text-sm dark:border-white/10"
    />
    <ul x-show="open" x-cloak class="absolute inset-x-0 top-full z-30 mt-2 max-h-80 overflow-y-auto rounded-lg border border-gray-200 bg-white p-1 shadow-lg dark:border-white/10 dark:bg-gray-900">
        <template x-for="page in pages.filter(page => page.label.toLowerCase().includes(query.toLowerCase()))" :key="page.url">
            <li><a :href="page.url" x-text="page.label" class="block rounded-md px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-white/5"></a></li>
        </template>
    </ul>
</div>
