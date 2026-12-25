<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        <x-rk.card class="xl:col-span-2" title="Card with Image">
            <div class="grid gap-4 md:grid-cols-3">
                @foreach (['tumbuh' => 'primary', 'amanah' => 'warning', 'meaningful' => 'soft'] as $motif => $tone)
                    <article class="rounded-xl border border-gray-200 p-3 transition hover:-translate-y-1 hover:shadow-lg dark:border-white/10">
                        <x-rk.art :$motif :$tone class="h-40 rounded-lg" />
                        <h3 class="mt-4 font-semibold text-gray-900 dark:text-white">{{ ucfirst($motif) }}</h3>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Contoh isi komponen. Ganti dengan teks asli sesuai kebutuhan project.</p>
                        <x-filament::button class="mt-4" size="sm">Read more</x-filament::button>
                    </article>
                @endforeach
            </div>
        </x-rk.card>
        <x-rk.card class="xl:col-span-2" title="Horizontal Card">
            <div class="grid gap-4 lg:grid-cols-2">
                @foreach (['collaboration' => 'soft', 'professional' => 'primary'] as $motif => $tone)
                    <article class="flex flex-col gap-4 rounded-xl border border-gray-200 p-4 sm:flex-row dark:border-white/10">
                        <x-rk.art :$motif :$tone class="h-32 shrink-0 rounded-lg sm:w-40" />
                        <div><h3 class="font-semibold text-gray-900 dark:text-white">{{ ucfirst($motif) }}</h3><p class="mt-1 mb-3 text-sm text-gray-600 dark:text-gray-400">Contoh isi komponen. Ganti dengan teks asli sesuai kebutuhan project.</p><x-filament::link tag="button">Read more</x-filament::link></div>
                    </article>
                @endforeach
            </div>
        </x-rk.card>
        <x-rk.card title="Card with Content">
            <h3 class="font-semibold text-gray-900 dark:text-white">Card title</h3>
            <p class="mt-1 mb-4 text-sm text-gray-600 dark:text-gray-400">Contoh isi komponen. Ganti dengan teks asli sesuai kebutuhan project.</p>
            <x-filament::button size="sm">Read more</x-filament::button>
        </x-rk.card>
        <x-rk.card title="Card with Icon">
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-primary-50 text-primary-700 dark:bg-white/5 dark:text-primary-300"><x-filament::icon icon="heroicon-o-cube" class="h-6 w-6" /></div>
            <h3 class="font-semibold text-gray-900 dark:text-white">Card title</h3>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Contoh isi komponen. Ganti dengan teks asli sesuai kebutuhan project.</p>
        </x-rk.card>
    </div>
</x-filament-panels::page>
