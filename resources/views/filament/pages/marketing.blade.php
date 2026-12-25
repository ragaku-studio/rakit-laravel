<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
        @foreach ($stats as [$label, $value, $delta, $icon])
            <x-rk.stat class="xl:col-span-4" :$label :$value :$delta :$icon />
        @endforeach

        <x-rk.card class="xl:col-span-8" title="Impression & Data Traffic" subtitle="Jan – Dec">
            <x-slot:actions>
                <div class="sm:text-right"><p class="font-[Outfit] text-2xl font-bold text-gray-900 dark:text-white">$9,758.00</p><x-rk.delta value="+7.96%" note="Total Revenue" /></div>
            </x-slot:actions>
            <x-rk.area-chart :labels="$months" :max="20000" height="h-72" :series="[['name' => 'Traffic', 'values' => $traffic, 'class' => 'text-primary-600 dark:text-primary-400']]" />
        </x-rk.card>

        <x-rk.card class="xl:col-span-4" title="Traffic Stats" x-data="{ tab: 'today' }">
            <x-rk.tabs :options="['today' => 'Today', 'week' => 'Week', 'month' => 'Month']" />
            @foreach ($periods as $key => $items)
                <ul class="mt-4 divide-y divide-gray-200 dark:divide-white/10" x-show="tab === '{{ $key }}'" @if ($key !== 'today') x-cloak @endif>
                    @foreach ($items as [$label, $value, $delta, $points])
                        <li class="flex items-center justify-between gap-3 py-4">
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ $label }}</p>
                                <p class="mt-1 font-[Outfit] text-2xl font-bold text-gray-900 dark:text-white">{{ $value }}</p>
                                <x-rk.delta :value="$delta" note="vs previous" />
                            </div>
                            <x-rk.sparkline :values="$points" :class="str_starts_with($delta, '-') ? 'text-rose-500' : 'text-emerald-500'" />
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </x-rk.card>

        <x-rk.table-card class="xl:col-span-8" title="Featured Campaigns" :columns="['Owner', 'Campaign', 'Channel', 'Status']" :rows="$campaigns" />

        <x-rk.card class="xl:col-span-4" title="Top Traffic Source">
            <ul class="divide-y divide-gray-200 dark:divide-white/10">
                @foreach ($sources as $source => $share)
                    <li class="flex items-center justify-between gap-3 py-3">
                        <span class="flex items-center gap-3 text-sm font-medium text-gray-900 dark:text-white"><x-rk.avatar :name="$source" />{{ $source }}</span>
                        <x-rk.progress :value="$share" />
                    </li>
                @endforeach
            </ul>
        </x-rk.card>
    </div>
</x-filament-panels::page>
