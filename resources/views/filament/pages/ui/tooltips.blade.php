<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        <x-rk.card class="xl:col-span-2" title="Tooltip Placement">
            <div class="flex flex-wrap items-center justify-center gap-4 py-10">
                @foreach (['top', 'right', 'bottom', 'left'] as $placement)
                    <x-filament::button x-tooltip="{ content: 'Tooltip {{ $placement }}', placement: '{{ $placement }}', theme: $store.theme }">Tooltip {{ ucfirst($placement) }}</x-filament::button>
                @endforeach
            </div>
        </x-rk.card>
    </div>
</x-filament-panels::page>
