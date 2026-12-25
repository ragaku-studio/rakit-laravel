<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        <x-rk.card title="Default Progress Bar">
            <div class="space-y-4">
                @foreach ([50, 75, 40] as $value)
                    <div class="h-2 rounded-full bg-gray-200 dark:bg-white/10" role="progressbar" aria-label="Progress" aria-valuenow="{{ $value }}"><div class="rk-grow-x h-full rounded-full bg-linear-to-r from-primary-400 to-primary-600" style="width: {{ $value }}%"></div></div>
                @endforeach
            </div>
        </x-rk.card>
        <x-rk.card title="With Label">
            <div class="space-y-4">
                @foreach ([40, 70, 30] as $value)
                    <x-rk.progress :$value class="!w-full" />
                @endforeach
            </div>
        </x-rk.card>
        <x-rk.card title="With Label Inside">
            <div class="space-y-4">
                @foreach ([40, 70] as $value)
                    <div class="h-4 rounded-full bg-gray-200 dark:bg-white/10"><div class="rk-grow-x flex h-full items-center justify-center rounded-full bg-linear-to-r from-primary-400 to-primary-700 text-[10px] font-semibold text-white" style="width: {{ $value }}%">{{ $value }}%</div></div>
                @endforeach
            </div>
        </x-rk.card>
        <x-rk.card title="Multiple Sizes">
            <div class="space-y-4">
                @foreach (['h-1', 'h-2', 'h-3', 'h-4'] as $size)
                    <div class="rounded-full bg-gray-200 dark:bg-white/10 {{ $size }}"><div class="rk-grow-x h-full rounded-full bg-linear-to-r from-primary-400 to-primary-600" style="width: 50%"></div></div>
                @endforeach
            </div>
        </x-rk.card>
    </div>
</x-filament-panels::page>
