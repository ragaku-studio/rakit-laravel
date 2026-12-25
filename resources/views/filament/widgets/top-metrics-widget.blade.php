<x-filament-widgets::widget class="h-full">
    <div class="flex h-full flex-col gap-5">
        {{-- Top 2 KPI Cards --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            @foreach ($stats as $stat)
                <div class="rk-card flex flex-col justify-between p-5 sm:p-6">
                    <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-[#f4f6fb] text-primary-800 dark:bg-white/5 dark:text-primary-300">
                        @if ($stat['icon'] === 'users')
                            <x-filament::icon icon="heroicon-o-users" class="h-6 w-6" />
                        @else
                            <x-filament::icon icon="heroicon-o-cube" class="h-6 w-6" />
                        @endif
                    </div>

                    <div class="flex items-end justify-between gap-3">
                        <div>
                            <p class="text-sm font-medium text-[#6f7d91] dark:text-slate-400">
                                {{ $stat['label'] }}
                            </p>
                            <h3 class="mt-1.5 font-[Outfit] text-[1.875rem] leading-none font-bold tracking-tight text-[#2f353f] dark:text-white">
                                <x-rk.count :value="$stat['value']" />
                            </h3>
                        </div>

                        <span @class([
                            'inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-semibold',
                            'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-400' => $stat['positive'],
                            'bg-rose-50 text-rose-600 dark:bg-rose-500/15 dark:text-rose-400' => ! $stat['positive'],
                        ])>
                            @if ($stat['positive'])
                                <svg class="h-3 w-3" viewBox="0 0 12 12" fill="none"><path d="M6 9.5V2.5M6 2.5L2.5 6M6 2.5L9.5 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            @else
                                <svg class="h-3 w-3" viewBox="0 0 12 12" fill="none"><path d="M6 2.5V9.5M6 9.5L2.5 6M6 9.5L9.5 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            @endif
                            {{ $stat['delta'] }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Monthly Sales Bar Chart --}}
        <div class="rk-card flex flex-1 flex-col p-5 sm:p-6">
            <div class="mb-5 flex items-center justify-between">
                <h3 class="font-[Outfit] text-lg font-semibold text-[#2f353f] dark:text-white">
                    Monthly Orders
                </h3>
            </div>

            <x-rk.bar-chart :labels="array_column($sales, 'month')" :series="[['name' => 'Orders', 'class' => 'bg-primary-500', 'values' => array_column($sales, 'orders')]]" show-values />
        </div>
    </div>
</x-filament-widgets::widget>
