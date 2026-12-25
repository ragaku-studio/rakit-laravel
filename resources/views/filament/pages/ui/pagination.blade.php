<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        @foreach (['Default Pagination' => [false, false], 'Outlined Pagination' => [true, false], 'With Text' => [true, true]] as $heading => [$outlined, $text])
            <x-rk.card class="xl:col-span-2" :title="$heading">
                <nav aria-label="{{ $heading }}" x-data="{ page: 1, last: 10, get pages() { const near = [1, this.page - 1, this.page, this.page + 1, this.last].filter((n) => n >= 1 && n <= this.last); return [...new Set(near)].sort((a, b) => a - b).flatMap((n, i, all) => i && n - all[i - 1] > 1 ? ['…' + n, n] : [n]) } }" class="flex flex-wrap items-center justify-center gap-1.5 text-sm">
                    <button type="button" x-on:click="page--" x-bind:disabled="page === 1" aria-label="Halaman sebelumnya" class="flex h-9 items-center rounded-lg px-3 text-gray-600 disabled:opacity-40 dark:text-gray-300 {{ $outlined ? 'border border-gray-200 dark:border-white/10' : '' }}">{{ $text ? 'Previous' : '‹' }}</button>
                    <template x-for="item in pages" :key="item">
                        <button type="button" x-text="typeof item === 'number' ? item : '…'" x-bind:disabled="typeof item !== 'number'" x-on:click="page = item" x-bind:aria-current="page === item ? 'page' : null" x-bind:class="page === item ? 'bg-primary-600 text-white' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-white/5'" class="h-9 min-w-9 rounded-lg px-2 transition {{ $outlined ? 'border border-gray-200 dark:border-white/10' : '' }}"></button>
                    </template>
                    <button type="button" x-on:click="page++" x-bind:disabled="page === last" aria-label="Halaman berikutnya" class="flex h-9 items-center rounded-lg px-3 text-gray-600 disabled:opacity-40 dark:text-gray-300 {{ $outlined ? 'border border-gray-200 dark:border-white/10' : '' }}">{{ $text ? 'Next' : '›' }}</button>
                </nav>
            </x-rk.card>
        @endforeach
    </div>
</x-filament-panels::page>
