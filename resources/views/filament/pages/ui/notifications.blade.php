<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        <x-rk.card title="Toast Notification" subtitle="Pakai sistem notifikasi Filament">
            <div class="flex flex-wrap gap-3">
                @foreach (['success' => 'success', 'warning' => 'warning', 'danger' => 'danger', 'info' => 'info'] as $type => $color)
                    <x-filament::button :$color x-on:click="new FilamentNotification().title('Notifikasi {{ $type }}').body('Contoh pesan notifikasi.').{{ $type }}().send()">{{ ucfirst($type) }}</x-filament::button>
                @endforeach
            </div>
        </x-rk.card>
        <x-rk.card title="Update Notification" x-data="{ open: true }">
            <div x-show="open" x-transition class="flex flex-wrap items-center gap-4 rounded-xl border border-gray-200 p-4 dark:border-white/10">
                <x-filament::icon icon="heroicon-o-bolt" class="h-6 w-6 text-primary-600" />
                <div class="min-w-0 flex-1 text-sm"><p class="font-semibold text-gray-900 dark:text-white">New Update Available!</p><p class="text-gray-500">Enjoy improved functionality and enhancements.</p></div>
                <x-filament::button color="gray" size="sm" x-on:click="open = false">Later</x-filament::button>
                <x-filament::button size="sm" x-on:click="open = false; new FilamentNotification().title('Demo: tidak ada yang di-update').send()">Update Now</x-filament::button>
            </div>
            <x-filament::link tag="button" x-show="! open" x-cloak x-on:click="open = true">Tampilkan lagi</x-filament::link>
        </x-rk.card>
        <x-rk.card title="Cookie Consent" x-data="{ choice: null }">
            <div x-show="! choice" x-transition class="rounded-xl border border-gray-200 p-4 text-sm text-gray-600 dark:border-white/10 dark:text-gray-400">
                <p>Dengan klik "Accept All", lo setuju cookie disimpan di perangkat ini.</p>
                <div class="mt-4 flex justify-end gap-2"><x-filament::button color="gray" size="sm" x-on:click="choice = 'ditolak'">Deny All</x-filament::button><x-filament::button size="sm" x-on:click="choice = 'diterima'">Accept All</x-filament::button></div>
            </div>
            <p x-show="choice" x-cloak class="text-sm text-gray-500">Cookie <span x-text="choice"></span> (demo, nggak disimpan). <x-filament::link tag="button" x-on:click="choice = null">Ulangi</x-filament::link></p>
        </x-rk.card>
    </div>
</x-filament-panels::page>
