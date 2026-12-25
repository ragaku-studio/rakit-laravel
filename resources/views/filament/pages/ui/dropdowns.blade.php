<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        @foreach (['Default Dropdown' => [false, 'bottom-start'], 'Dropdown With Icon' => [true, 'bottom-start'], 'Dropdown To Top' => [false, 'top-start']] as $heading => [$icons, $placement])
            <x-rk.card :title="$heading">
                <x-filament::dropdown :$placement>
                    <x-slot name="trigger"><x-filament::button icon="heroicon-m-chevron-down" icon-position="after">Account Menu</x-filament::button></x-slot>
                    <x-filament::dropdown.list>
                        @foreach (['Edit Profile' => 'heroicon-o-user', 'Account Settings' => 'heroicon-o-cog-6-tooth', 'License' => 'heroicon-o-document-text', 'Support' => 'heroicon-o-lifebuoy'] as $label => $icon)
                            <x-filament::dropdown.list.item :icon="$icons ? $icon : null" x-on:click="close">{{ $label }}</x-filament::dropdown.list.item>
                        @endforeach
                    </x-filament::dropdown.list>
                </x-filament::dropdown>
            </x-rk.card>
        @endforeach
        <x-rk.card title="Dropdown With Label and Checkboxes" x-data="{ shown: ['status'] }">
            <x-filament::dropdown placement="bottom-start">
                <x-slot name="trigger"><x-filament::button>Settings</x-filament::button></x-slot>
                <div class="space-y-2 p-3 text-sm text-gray-700 dark:text-gray-200">
                    <p class="text-xs font-semibold text-gray-500">Kolom</p>
                    @foreach (['status' => 'Status', 'date' => 'Tanggal', 'owner' => 'Owner'] as $value => $label)
                        <label class="flex items-center gap-2"><input type="checkbox" value="{{ $value }}" x-model="shown" class="rounded border-gray-300 text-primary-700" />{{ $label }}</label>
                    @endforeach
                </div>
            </x-filament::dropdown>
            <p class="mt-3 text-sm text-gray-500">Aktif: <span x-text="shown.join(', ') || '-'"></span></p>
        </x-rk.card>
    </div>
</x-filament-panels::page>
