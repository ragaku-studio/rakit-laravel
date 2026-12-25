<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        @php($sizes = ['h-4 w-4', 'h-6 w-6', 'h-8 w-8', 'h-10 w-10', 'h-12 w-12'])
        @foreach (['Ring Spinner' => 'border-2 border-primary-600 border-t-transparent', 'Dotted Spinner' => 'border-4 border-dotted border-primary-600', 'Track Spinner' => 'border-4 border-gray-200 border-t-primary-600 dark:border-white/10 dark:border-t-primary-400'] as $heading => $style)
            <x-rk.card :title="$heading">
                <div class="flex flex-wrap items-center gap-5">
                    @foreach ($sizes as $size)
                        <span role="status" aria-label="Loading" class="animate-spin rounded-full {{ $size }} {{ $style }}"></span>
                    @endforeach
                </div>
            </x-rk.card>
        @endforeach
        <x-rk.card title="Filament Indicator">
            <div class="flex flex-wrap items-center gap-5 text-primary-600">
                @foreach ($sizes as $size)
                    <x-filament::loading-indicator class="{{ $size }}" />
                @endforeach
            </div>
        </x-rk.card>
        <x-rk.card title="Spinner in Button" x-data="{ loading: false }">
            <x-filament::button x-on:click="loading = true; setTimeout(() => loading = false, 1500)" x-bind:disabled="loading">
                <span class="flex items-center gap-2"><x-filament::loading-indicator class="h-4 w-4" x-show="loading" x-cloak /><span x-text="loading ? 'Loading...' : 'Klik gua'">Klik gua</span></span>
            </x-filament::button>
        </x-rk.card>
    </div>
</x-filament-panels::page>
