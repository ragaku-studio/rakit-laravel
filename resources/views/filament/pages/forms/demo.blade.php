<x-filament-panels::page>
    <form wire:submit="submit" class="space-y-6">
        {{ $this->form }}

        <x-filament::button type="submit">Simpan (demo)</x-filament::button>
    </form>

    <x-filament-actions::modals />
</x-filament-panels::page>
