<x-filament-widgets::widget>
    <div class="rk-card p-5 sm:p-6">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="font-[Outfit] text-lg font-semibold text-[#2f353f] dark:text-white">
                    Statistics
                </h3>
                <p class="mt-0.5 text-sm text-[#8f9db3] dark:text-slate-400">
                    Monthly trend for this year
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <div class="inline-flex items-center rounded-lg border border-[#e9edf5] bg-[#f4f6fb] p-1 dark:border-white/10 dark:bg-white/5">
                    @foreach (['overview' => 'Overview', 'sales' => 'Sales', 'revenue' => 'Revenue'] as $key => $label)
                        <button
                            type="button"
                            wire:click="setTab('{{ $key }}')"
                            @class([
                                'rounded-md px-3 py-1.5 text-xs font-semibold transition',
                                'bg-white text-primary-800 shadow-xs dark:bg-slate-800 dark:text-white' => $activeTab === $key,
                                'text-[#6f7d91] hover:text-[#2f353f] dark:text-slate-400 dark:hover:text-white' => $activeTab !== $key,
                            ])
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                <div class="inline-flex items-center gap-2 rounded-lg border border-[#e9edf5] bg-white px-3 py-2 text-xs font-medium text-[#4f5968] dark:border-white/10 dark:bg-slate-800 dark:text-slate-300">
                    <x-filament::icon icon="heroicon-o-calendar" class="h-4 w-4 text-[#8f9db3]" />
                    <span>{{ $dateRange }}</span>
                </div>
            </div>
        </div>

        <div wire:key="statistics-{{ $activeTab }}">
            <x-rk.area-chart :labels="$months" :max="250" height="h-60" :smooth="false" :series="[['name' => 'Primary', 'values' => $primary, 'class' => 'text-primary-500'], ['name' => 'Secondary', 'values' => $secondary, 'class' => 'text-primary-300']]" />
        </div>
    </div>
</x-filament-widgets::widget>
