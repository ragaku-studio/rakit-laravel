<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
        @foreach ($stats as [$label, $value, $delta])
            <x-rk.stat class="xl:col-span-3" :$label :$value :$delta />
        @endforeach

        <x-rk.card class="xl:col-span-12" title="Analytics" subtitle="Visitor analytics" x-data="{ tab: '30d' }">
            <x-slot:actions>
                <x-rk.tabs :options="array_map(fn (array $range): string => $range['label'], $ranges)" />
            </x-slot:actions>
            @foreach ($ranges as $key => $range)
                <div x-show="tab === '{{ $key }}'" @if ($key !== '30d') x-cloak @endif>
                    <x-rk.area-chart :labels="$range['x']" :max="20000" height="h-60" :series="[['name' => 'Visitors', 'values' => $range['y'], 'class' => 'text-primary-600 dark:text-primary-400']]" />
                </div>
            @endforeach
        </x-rk.card>

        @foreach ([['Top Channels', 'Visitors', $channels], ['Top Pages', 'Pageviews', $pages]] as [$heading, $unit, $items])
            <x-rk.card class="xl:col-span-4" :title="$heading">
                <div class="flex justify-between text-xs text-gray-500"><span>Source</span><span>{{ $unit }}</span></div>
                <ul class="mt-2 divide-y divide-gray-200 text-sm text-gray-700 dark:divide-white/10 dark:text-gray-300">
                    @foreach ($items as $source => $count)
                        <li class="flex justify-between py-3"><span>{{ $source }}</span><span>{{ $count }}</span></li>
                    @endforeach
                </ul>
            </x-rk.card>
        @endforeach

        <x-rk.card class="xl:col-span-4" title="Active Users">
            <p class="mb-4 flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400"><span class="h-3 w-3 rounded-full bg-rose-500"></span><strong class="text-lg text-gray-900 dark:text-white">359</strong> Live visitors</p>
            <x-rk.sparkline :values="$live" class="!h-28 !w-full text-primary-600 dark:text-primary-400" />
            <div class="mt-4 grid grid-cols-3 divide-x divide-gray-200 text-center dark:divide-white/10">
                @foreach (['Avg, Daily' => '224', 'Avg, Weekly' => '1.4K', 'Avg, Monthly' => '22.1K'] as $label => $value)
                    <div><p class="font-bold text-gray-900 dark:text-white">{{ $value }}</p><p class="text-xs text-gray-500">{{ $label }}</p></div>
                @endforeach
            </div>
        </x-rk.card>

        <x-rk.card class="xl:col-span-7" title="Acquisition Channels">
            <x-rk.legend class="mb-4" :items="array_column($acquisition, 'class', 'name')" />
            <x-rk.bar-chart :labels="array_slice(['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'], 0)" :series="$acquisition" />
        </x-rk.card>

        <x-rk.card class="xl:col-span-5" title="Sessions By Device">
            <x-rk.donut :segments="$devices" :total="array_sum(array_column($devices, 'value'))" />
            <x-rk.legend class="mt-4 justify-center" :items="['Desktop' => 'bg-primary-800', 'Mobile' => 'bg-primary-400', 'Tablet' => 'bg-primary-200']" />
        </x-rk.card>

        <x-rk.card class="xl:col-span-5" title="Customers Demographic" subtitle="Number of customers by country">
            <x-rk.world-map />
            <ul class="mt-5 space-y-4">
                @foreach ($countries as [$country, $customers, $share])
                    <li class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $country }}</p>
                            <p class="text-xs text-gray-500">{{ number_format($customers) }} Customers</p>
                        </div>
                        <x-rk.progress :value="$share" />
                    </li>
                @endforeach
            </ul>
        </x-rk.card>

        <x-rk.table-card class="xl:col-span-7" title="Recent Orders" :columns="['Product', 'Category', 'Country', 'Value']" :rows="$orders" />
    </div>
</x-filament-panels::page>
