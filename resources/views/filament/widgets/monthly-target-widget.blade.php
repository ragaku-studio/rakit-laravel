<x-filament-widgets::widget class="h-full">
    <div class="rk-card flex h-full flex-col overflow-hidden">
        <div class="flex flex-1 flex-col p-5 sm:p-6">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="font-[Outfit] text-lg font-semibold text-[#2f353f] dark:text-white">
                        Monthly Target
                    </h3>
                    <p class="mt-0.5 text-sm text-[#8f9db3] dark:text-slate-400">
                        Target you've set for each month
                    </p>
                </div>
            </div>

            <div class="mt-auto pt-8">
                <x-rk.gauge :segments="[['value' => min($percentage, 100), 'class' => 'text-primary-500']]">
                    <x-rk.count :value="number_format($percentage, 2).'%'" class="block font-[Outfit] text-[2.25rem] leading-none font-bold tracking-tight text-gray-900 tabular-nums dark:text-white" />
                    <span class="mt-2.5 inline-flex rounded-full bg-emerald-50 px-3 py-0.5 text-xs font-semibold text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-400">{{ $delta }}</span>
                </x-rk.gauge>
            </div>

            <p class="mx-auto mt-7 mb-auto max-w-[300px] text-center text-sm leading-relaxed text-[#6f7d91] dark:text-slate-400">
                {{ $message }}
            </p>
        </div>

        {{-- Bottom 3-column summary strip --}}
        <div class="grid grid-cols-3 divide-x divide-[#e9edf5] border-t border-[#e9edf5] bg-[#f4f6fb] px-4 py-5 dark:divide-white/10 dark:border-white/10 dark:bg-white/[0.03]">
            @foreach ($summary as $item)
                <div class="flex flex-col items-center gap-1 px-2 text-center">
                    <span class="text-xs font-medium text-[#8f9db3] dark:text-slate-400">
                        {{ $item['label'] }}
                    </span>
                    <div class="flex items-center gap-1">
                        <span class="font-[Outfit] text-base font-bold text-[#2f353f] sm:text-lg dark:text-white">
                            {{ $item['value'] }}
                        </span>
                        @if ($item['trendingUp'])
                            <svg class="h-3.5 w-3.5 text-emerald-500" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M6 9.5V2.5M6 2.5L2.5 6M6 2.5L9.5 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-filament-widgets::widget>
