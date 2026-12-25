<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        <x-rk.card title="Button Variants">
            <div class="flex flex-wrap items-center gap-3">
                <x-filament::button>Default</x-filament::button>
                <x-filament::button color="danger">Destructive</x-filament::button>
                <x-filament::button color="gray">Secondary</x-filament::button>
                <x-filament::button outlined>Outline</x-filament::button>
                <x-filament::link tag="button">Link</x-filament::link>
            </div>
        </x-rk.card>
        <x-rk.card title="Button Sizes">
            <div class="flex flex-wrap items-center gap-3">
                @foreach (['xs', 'sm', 'md', 'lg', 'xl'] as $size)
                    <x-filament::button :$size>Button {{ strtoupper($size) }}</x-filament::button>
                @endforeach
            </div>
        </x-rk.card>
        <x-rk.card title="Button with Icon">
            <div class="flex flex-wrap items-center gap-3">
                <x-filament::button icon="heroicon-o-cube">Leading</x-filament::button>
                <x-filament::button icon="heroicon-o-cube" icon-position="after" color="gray">Trailing</x-filament::button>
                <x-filament::icon-button icon="heroicon-o-cube" label="Icon only" color="gray" />
            </div>
        </x-rk.card>
        <x-rk.card title="Button Group" x-data="{ count: 1 }">
            <div class="flex flex-wrap items-center gap-4">
                <x-filament::button.group>
                    <x-filament::button color="gray" x-on:click="count = Math.max(0, count - 1)" icon="heroicon-m-minus" aria-label="Kurangi" />
                    <x-filament::button color="gray"><span x-text="count">1</span></x-filament::button>
                    <x-filament::button color="gray" x-on:click="count++" icon="heroicon-m-plus" aria-label="Tambah" />
                </x-filament::button.group>
            </div>
        </x-rk.card>
    </div>
</x-filament-panels::page>
