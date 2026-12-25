<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        @foreach (['Light Background' => [null, null], 'With Leading Icon' => ['heroicon-m-plus', 'before'], 'With Trailing Icon' => ['heroicon-m-plus', 'after']] as $heading => [$icon, $position])
            <x-rk.card :title="$heading">
                <div class="flex flex-wrap justify-center gap-3">
                    @foreach (['Primary' => 'primary', 'Success' => 'success', 'Error' => 'danger', 'Warning' => 'warning', 'Info' => 'info', 'Gray' => 'gray'] as $label => $color)
                        <x-filament::badge :$color :$icon :icon-position="$position ?? 'before'">{{ $label }}</x-filament::badge>
                    @endforeach
                </div>
            </x-rk.card>
        @endforeach
        <x-rk.card title="With Solid Background">
            <div class="flex flex-wrap justify-center gap-3">
                @foreach (['Primary' => 'bg-primary-600', 'Success' => 'bg-emerald-600', 'Error' => 'bg-rose-600', 'Warning' => 'bg-warning-600', 'Info' => 'bg-sky-600', 'Gray' => 'bg-gray-700'] as $label => $color)
                    <span class="rounded-full px-2.5 py-0.5 text-xs font-medium text-white {{ $color }}">{{ $label }}</span>
                @endforeach
            </div>
        </x-rk.card>
    </div>
</x-filament-panels::page>
