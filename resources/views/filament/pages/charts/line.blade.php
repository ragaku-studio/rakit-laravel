<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        <x-rk.card class="xl:col-span-2" title="Line Chart 1" subtitle="Garis halus">
            <x-rk.area-chart :labels="['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']" :max="20000" height="h-64" :series="[['name' => 'Visitors', 'values' => [8000, 13000, 7000, 6500, 3500, 7500, 6000, 18500, 12000, 4000, 9500, 7500], 'class' => 'text-primary-500']]" />
        </x-rk.card>
        <x-rk.card class="xl:col-span-2" title="Line Chart 2" subtitle="Garis lurus">
            <x-rk.area-chart :labels="['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']" :max="250" height="h-64" :smooth="false" :series="[['name' => 'Sales', 'values' => [180, 190, 170, 160, 175, 165, 170, 205, 230, 210, 240, 235], 'class' => 'text-primary-500']]" />
        </x-rk.card>
        @php
            $days = collect(range(0, 179));
            $prices = $days->map(fn (int $day): float => round(22 + sin($day / 17) * 7 + sin($day / 4.1) * 3 + sin($day * 1.7) * 1.6 + max(0, $day - 140) / 3, 2))->all();
            $dates = $days->map(fn (int $day): string => \Illuminate\Support\Carbon::create(2026, 6, 1)->addDays($day)->format('d M'))->all();
        @endphp
        <x-rk.card class="xl:col-span-2" title="Line Chart 3" subtitle="Data padat, 180 hari">
            <x-rk.area-chart :labels="$dates" :ticks="['Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov']" :max="44" height="h-64" :smooth="false" :series="[['name' => 'Price', 'values' => $prices, 'class' => 'text-primary-500']]" />
        </x-rk.card>
        <x-rk.card class="xl:col-span-2" title="Line Chart 4" subtitle="Dua seri dengan titik">
            <x-rk.legend class="mb-4" :items="['Desktop' => 'bg-primary-600', 'Mobile' => 'bg-primary-300']" />
            <x-rk.area-chart :labels="['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']" :max="1000" height="h-64" :smooth="false" markers :series="[['name' => 'Desktop', 'values' => [310, 440, 430, 400, 700, 810, 700, 770, 620, 470, 470, 530], 'class' => 'text-primary-600'], ['name' => 'Mobile', 'values' => [540, 630, 570, 700, 820, 500, 370, 480, 750, 810, 650, 760], 'class' => 'text-primary-300']]" />
        </x-rk.card>
    </div>
</x-filament-panels::page>
