<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
        @foreach ($stats as [$label, $value, $delta])
            <x-rk.stat class="xl:col-span-4" :$label :$value :$delta note="last month" />
        @endforeach

        <x-rk.card class="xl:col-span-8" title="Statistics" subtitle="Target you've set for each month" x-data="{ tab: 'monthly' }">
            <x-slot:actions>
                <x-rk.tabs :options="['monthly' => 'Monthly', 'quarterly' => 'Quarterly', 'annually' => 'Annually']" />
            </x-slot:actions>
            <x-rk.legend class="mb-4" :items="['Revenue' => 'bg-primary-700', 'Profit' => 'bg-primary-300']" />
            @foreach ($periods as $key => $period)
                <div x-show="tab === '{{ $key }}'" @if ($key !== 'monthly') x-cloak @endif>
                    <x-rk.area-chart :labels="$period['x']" :max="250" height="h-60" :series="[['name' => 'Revenue', 'values' => $period['a'], 'class' => 'text-primary-500'], ['name' => 'Profit', 'values' => $period['b'], 'class' => 'text-primary-300 dark:text-primary-200']]" />
                </div>
            @endforeach
        </x-rk.card>

        <x-rk.card class="xl:col-span-4" title="Estimated Revenue" subtitle="Target you've set for each month">
            <x-rk.gauge :segments="[['value' => 79, 'class' => 'text-primary-500']]">
                <p class="text-xs text-gray-500">December Goal: $500K</p>
                <p class="font-[Outfit] text-3xl font-bold text-gray-900 dark:text-white">$396,700</p>
            </x-rk.gauge>
            <ul class="mt-6 space-y-5 border-t border-gray-200 pt-5 dark:border-white/10">
                @foreach ([['Marketing', '$30,569', 85], ['Sales', '$20,486', 55]] as [$label, $value, $share])
                    <li class="flex items-end justify-between gap-3">
                        <div><p class="text-sm text-gray-600 dark:text-gray-400">{{ $label }}</p><p class="font-bold text-gray-900 dark:text-white">{{ $value }}</p></div>
                        <x-rk.progress :value="$share" />
                    </li>
                @endforeach
            </ul>
        </x-rk.card>

        <x-rk.card class="xl:col-span-6" title="Sales Category">
            <div class="flex flex-col items-center gap-6 sm:flex-row sm:justify-around">
                <x-rk.donut :segments="$categories" total="3,952" label="Products" />
                <ul class="space-y-4">
                    @foreach ($categories as $category)
                        <li class="flex gap-3">
                            <span class="mt-1.5 h-2.5 w-2.5 rounded-full {{ $category['dot'] }}"></span>
                            <div><p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $category['label'] }}</p><p class="text-xs text-gray-500">{{ round($category['value'] / array_sum(array_column($categories, 'value')) * 100) }}% · {{ number_format($category['value']) }} Products</p></div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </x-rk.card>

        <x-rk.card class="xl:col-span-6" title="Upcoming Schedule">
            <ul class="space-y-5">
                @foreach ($schedule as [$date, $time, $event, $note])
                    <li x-data="{ done: false }">
                        <label class="flex items-start gap-4">
                            <input type="checkbox" x-model="done" class="mt-1 rounded border-gray-300 text-primary-700 dark:border-white/20 dark:bg-white/5" />
                            <span class="w-20 shrink-0 text-xs text-gray-500">{{ $date }}<strong class="block text-sm text-gray-900 dark:text-white">{{ $time }}</strong></span>
                            <span x-bind:class="done && 'line-through opacity-60'"><strong class="block text-sm text-gray-900 dark:text-white">{{ $event }}</strong><span class="text-xs text-gray-500">{{ $note }}</span></span>
                        </label>
                    </li>
                @endforeach
            </ul>
        </x-rk.card>

        <x-rk.table-card class="xl:col-span-12" title="Recent Deals" :columns="['Deal ID', 'Customer', 'Product', 'Value', 'Close Date', 'Status']" :rows="$deals" :filter="['Complete', 'Pending', 'Cancelled']" />
    </div>
</x-filament-panels::page>
