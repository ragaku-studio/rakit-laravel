<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        @foreach (['Default Modal' => ['demo-default', 'md', false, 'primary'], 'Centered Modal' => ['demo-center', 'sm', true, 'primary'], 'Large Modal' => ['demo-large', '3xl', false, 'primary'], 'Danger Modal' => ['demo-danger', 'sm', true, 'danger']] as $heading => [$id, $width, $center, $color])
            <x-rk.card :title="$heading">
                <x-filament::modal :id="$id" :width="$width" :alignment="$center ? 'center' : 'start'" :icon="$center ? 'heroicon-o-information-circle' : null" :icon-color="$color">
                    <x-slot name="trigger"><x-filament::button :color="$color">Buka {{ $heading }}</x-filament::button></x-slot>
                    <x-slot name="heading">{{ $heading }}</x-slot>
                    <x-slot name="description">Contoh isi komponen. Ganti dengan teks asli sesuai kebutuhan project.</x-slot>
                    <x-slot name="footerActions">
                        <x-filament::button :color="$color" x-on:click="close">Oke</x-filament::button>
                        <x-filament::button color="gray" x-on:click="close">Batal</x-filament::button>
                    </x-slot>
                </x-filament::modal>
            </x-rk.card>
        @endforeach
    </div>
</x-filament-panels::page>
