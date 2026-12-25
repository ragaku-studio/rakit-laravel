<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
        @foreach ($stats as [$label, $value, $delta, $color])
            <x-rk.card class="xl:col-span-3">
                <p class="font-semibold text-gray-900 dark:text-white">{{ $label }}</p>
                <x-rk.delta :value="$delta" note="vs last month" />
                <div class="mt-4 flex items-end justify-between gap-3">
                    <p class="font-[Outfit] text-3xl font-bold text-gray-900 tabular-nums dark:text-white"><x-rk.count :value="$value" /></p>
                    <x-rk.sparkline :values="[6, 7, 6, 8, 4, 2, 6, 2, 5, 3, 2, 4, 1]" :class="$color" />
                </div>
            </x-rk.card>
        @endforeach

        <x-rk.card class="xl:col-span-12" title="Revenue Breakdown" subtitle="Revenue insights & performance overview" x-data="{ tab: 'daily' }">
            <x-slot:actions>
                <x-rk.tabs :options="['daily' => 'Daily', 'weekly' => 'Weekly', 'monthly' => 'Monthly']" />
            </x-slot:actions>
            <x-rk.legend class="mb-4" :items="['Online' => 'bg-primary-700', 'Offline' => 'bg-sky-400']" />
            @foreach ($ranges as $key => $range)
                <div x-show="tab === '{{ $key }}'" @if ($key !== 'daily') x-cloak @endif>
                    <x-rk.area-chart :labels="$range['x']" :max="40" suffix="K" height="h-60" :series="[['name' => 'Online', 'values' => $range['a'], 'class' => 'text-primary-700 dark:text-primary-400'], ['name' => 'Offline', 'values' => $range['b'], 'class' => 'text-sky-400']]" />
                </div>
            @endforeach
        </x-rk.card>

        <x-rk.card class="xl:col-span-4" title="User Retention" subtitle="User engagement over time">
            <p class="mb-4 font-[Outfit] text-3xl font-bold text-gray-900 dark:text-white">24% <x-rk.delta value="+3.2%" note="vs last week" /></p>
            <div class="space-y-0.5">
                @foreach (range(12, 1) as $length)
                    @php($cohort = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'][12 - $length])
                    <div class="grid grid-cols-12 gap-0.5">
                        @foreach (range(1, $length) as $week)
                            @php($retained = max(8, (int) round(100 * 0.84 ** ($week - 1)) - ($week > 1 ? (12 - $length) % 5 : 0)))
                            <span
                                @class(['rk-tip h-4 rounded-sm', 'bg-primary-700' => $retained >= 80, 'bg-primary-500' => $retained >= 50 && $retained < 80, 'bg-primary-300' => $retained < 50])
                                tabindex="0"
                                data-tip="{{ $cohort }} · Week {{ $week }}: {{ $retained }}%"
                                aria-label="{{ $cohort }} week {{ $week }}: {{ $retained }}%"
                            ></span>
                        @endforeach
                    </div>
                @endforeach
                <div class="grid grid-cols-12 pt-2 text-center text-[11px] text-gray-500">
                    @foreach (range(1, 12) as $week)
                        <span>{{ $week }}</span>
                    @endforeach
                </div>
            </div>
        </x-rk.card>

        <x-rk.card class="xl:col-span-4" title="Sales by Channel" subtitle="Channel performance overview">
            <p class="mb-4 font-[Outfit] text-3xl font-bold text-gray-900 dark:text-white">119 <x-rk.delta value="+3.2%" note="vs last week" /></p>
            <div class="flex h-8 justify-between">
                @foreach (range(1, 42) as $tick)
                    <span data-tip="{{ $tick <= 12 ? 'Website: 35' : ($tick <= 21 ? 'Email: 25' : 'Social Media: 59') }}" @class(['rk-tip w-1 rounded-full', 'bg-primary-700' => $tick <= 12, 'bg-sky-400' => $tick > 12 && $tick <= 21, 'bg-gray-300 dark:bg-white/20' => $tick > 21])></span>
                @endforeach
            </div>
            <x-rk.legend class="mt-5" :items="['Website' => 'bg-primary-700', 'Email' => 'bg-sky-400', 'Social Media' => 'bg-gray-300']" />
            <ul class="mt-3 divide-y divide-gray-200 text-sm text-gray-700 dark:divide-white/10 dark:text-gray-300">
                @foreach ($channels as [$channel, $metric, $delta])
                    <li class="grid grid-cols-3 items-center py-3"><span>{{ $channel }}</span><span class="text-center">{{ $metric }}</span><span class="text-right"><x-rk.delta :value="$delta" /></span></li>
                @endforeach
            </ul>
        </x-rk.card>

        <x-rk.card class="xl:col-span-4" title="Sales by Country" subtitle="Country-wise sales overview">
            <x-rk.world-map :markers="['id', 'sg', 'my', 'au']" />
            <ul class="mt-4 space-y-3 text-sm text-gray-700 dark:text-gray-300">
                @foreach ($countries as [$country, $amount, $share])
                    <li class="grid grid-cols-3"><span>{{ $country }}</span><span class="text-center">{{ $amount }}</span><span class="text-right">{{ $share }}%</span></li>
                @endforeach
            </ul>
        </x-rk.card>

        <x-rk.table-card class="xl:col-span-12" title="Top Products" :columns="['Product', 'Category', 'Sales', 'Price', 'Stock', 'Status']" :rows="$products" :filter="['In Stock', 'Low Stock']" />
    </div>
</x-filament-panels::page>
