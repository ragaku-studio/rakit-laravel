<x-filament-widgets::widget class="h-full">
    <div class="rk-card flex h-full flex-col p-5 sm:p-6">
        <div class="mb-5 flex items-start justify-between gap-3">
            <div>
                <h3 class="font-[Outfit] text-lg font-semibold text-[#2f353f] dark:text-white">
                    Customers Demographic
                </h3>
                <p class="mt-0.5 text-sm text-[#8f9db3] dark:text-slate-400">
                    Number of customer based on region
                </p>
            </div>
        </div>

        <x-rk.world-map class="mb-6 flex-1" />

        {{-- Region breakdown list --}}
        <div class="space-y-4">
            @foreach ($regions as $region)
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-50 font-[Outfit] text-xs font-bold text-primary-800 dark:bg-white/10 dark:text-primary-300">
                            {{ $region['code'] }}
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-[#2f353f] dark:text-white">
                                {{ $region['name'] }}
                            </p>
                            <p class="text-xs text-[#8f9db3] dark:text-slate-400">
                                {{ number_format($region['customers']) }} Customers
                            </p>
                        </div>
                    </div>

                    <div class="flex w-32 items-center gap-3">
                        <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-[#e9edf5] dark:bg-white/10">
                            <div
                                class="h-full rounded-full"
                                style="width: {{ $region['pct'] }}%; background-color: {{ $region['color'] }};"
                            ></div>
                        </div>
                        <span class="w-10 text-right text-xs font-semibold text-[#2f353f] dark:text-slate-200">
                            {{ number_format($region['pct'], 1) }}%
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-filament-widgets::widget>
