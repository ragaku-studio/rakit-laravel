<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        @php($sizes = ['h-6 w-6 !text-[9px]', 'h-8 w-8', 'h-10 w-10', 'h-12 w-12 !text-sm', 'h-14 w-14 !text-base'])
        <x-rk.card title="Default Avatar">
            <div class="flex flex-wrap items-center justify-center gap-4">
                @foreach ($sizes as $size)
                    <x-rk.avatar name="Andi Wijaya" class="{{ $size }}" />
                @endforeach
            </div>
        </x-rk.card>
        <x-rk.card title="Avatar Group">
            <div class="flex justify-center -space-x-2">
                @foreach (['Andi Wijaya', 'Citra Lestari', 'Eko Nugroho', 'Fitri Handayani', 'Galih Ramadhan'] as $name)
                    <x-rk.avatar :$name class="border-2 border-white transition hover:z-10 hover:-translate-y-1 dark:border-gray-900" />
                @endforeach
                <span class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-white bg-gray-100 text-xs text-gray-600 dark:border-gray-900 dark:bg-gray-800 dark:text-gray-300">+2</span>
            </div>
        </x-rk.card>
        @foreach (['Online' => 'bg-emerald-500', 'Offline' => 'bg-rose-500', 'Busy' => 'bg-warning-500'] as $status => $dot)
            <x-rk.card :title="'Avatar with '.$status.' Indicator'">
                <div class="flex flex-wrap items-center justify-center gap-4">
                    @foreach ($sizes as $size)
                        <span class="relative"><x-rk.avatar name="Citra Lestari" class="{{ $size }}" /><span class="absolute top-0 right-0 h-2.5 w-2.5 rounded-full border-2 border-white dark:border-gray-900 {{ $dot }}" title="{{ $status }}"></span></span>
                    @endforeach
                </div>
            </x-rk.card>
        @endforeach
    </div>
</x-filament-panels::page>
