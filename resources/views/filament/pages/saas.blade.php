<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
        <x-rk.card class="xl:col-span-12" title="Overview" x-data="{ tab: 'weekly' }">
            <x-slot:actions>
                <x-rk.tabs :options="['weekly' => 'Weekly', 'monthly' => 'Monthly', 'yearly' => 'Yearly']" />
            </x-slot:actions>
            @foreach ($overview as $key => $items)
                <div class="grid gap-px overflow-hidden rounded-xl border border-gray-200 bg-gray-200 sm:grid-cols-2 xl:grid-cols-4 dark:border-white/10 dark:bg-white/10" x-show="tab === '{{ $key }}'" @if ($key !== 'weekly') x-cloak @endif>
                    @foreach ($items as [$label, $value, $delta])
                        <div class="bg-white p-5 dark:bg-[#0f172a]">
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $label }}</p>
                            <p class="mt-2 mb-1 font-[Outfit] text-2xl font-bold text-gray-900 dark:text-white"><x-rk.count :value="$value" /></p>
                            <x-rk.delta :value="$delta" />
                        </div>
                    @endforeach
                </div>
            @endforeach
        </x-rk.card>

        <div class="flex min-w-0 flex-col gap-5 xl:col-span-8">
            <div class="grid gap-5 sm:grid-cols-2">
                @foreach ([['Churn Rate', 'Downgrade to Free plan', '4.26%', '-0.31%', [9, 8, 4, 3, 5, 7, 3], 'text-rose-500'], ['User Growth', 'New signups website + mobile', '3,768', '+3.85%', [2, 3, 3, 5, 7, 8, 8], 'text-emerald-500']] as [$heading, $note, $value, $delta, $points, $color])
                    <x-rk.card :title="$heading" :subtitle="$note">
                        <div class="flex items-end justify-between gap-3">
                            <div><p class="font-[Outfit] text-2xl font-bold text-gray-900 dark:text-white">{{ $value }}</p><x-rk.delta :value="$delta" note="vs last week" /></div>
                            <x-rk.sparkline :values="$points" :class="$color" />
                        </div>
                    </x-rk.card>
                @endforeach
            </div>
            <x-rk.card title="Conversion Funnel">
                <x-rk.legend class="mb-4" :items="array_column($funnel, 'class', 'name')" />
                <x-rk.bar-chart :labels="['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul']" :series="$funnel" />
            </x-rk.card>
            <x-rk.table-card title="Recent Invoices" :columns="['Serial No', 'Close Date', 'User', 'Amount', 'Status']" :rows="$invoices" />
        </div>

        <div class="flex min-w-0 flex-col gap-5 xl:col-span-4">
            <x-rk.card title="Product Performance" x-data="{ tab: 'sales' }">
                <x-rk.tabs :options="array_map(fn (array $item): string => $item['label'], $performance)" />
                @foreach ($performance as $key => $item)
                    <div class="mt-5" x-show="tab === '{{ $key }}'" @if ($key !== 'sales') x-cloak @endif>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Average {{ $item['label'] }}</p>
                        <p class="mb-4 font-[Outfit] text-3xl font-bold text-gray-900 dark:text-white">{{ $item['total'] }}</p>
                        <x-rk.bar-chart :labels="['Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri']" :series="[['name' => $item['label'], 'class' => 'bg-primary-600', 'values' => $item['values']]]" />
                    </div>
                @endforeach
            </x-rk.card>
            <x-rk.card title="Activities">
                <ul class="space-y-5">
                    @foreach ($activities as [$name, $action, $time])
                        <li class="flex gap-3">
                            <x-rk.avatar :name="$name" />
                            <div class="text-sm text-gray-600 dark:text-gray-400"><p><strong class="text-gray-900 dark:text-white">{{ $name }}</strong> {{ $action }}</p><p class="text-xs text-gray-500">{{ $time }}</p></div>
                        </li>
                    @endforeach
                </ul>
            </x-rk.card>
        </div>
    </div>
</x-filament-panels::page>
