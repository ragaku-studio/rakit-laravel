<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        <x-rk.card class="xl:col-span-2" title="Bar Chart 1">
            <x-rk.bar-chart :labels="['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']" :series="[['name' => 'Sales', 'class' => 'bg-primary-500', 'values' => [168, 385, 201, 298, 187, 195, 291, 110, 215, 390, 280, 112]]]" show-values />
        </x-rk.card>
        <x-rk.card class="xl:col-span-2" title="Bar Chart 2" subtitle="Bertumpuk">
            <x-rk.legend class="mb-2" :items="['Income' => 'bg-primary-600', 'Expense' => 'bg-primary-200']" />
            <x-rk.bar-chart :labels="['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']" :series="[['name' => 'Income', 'class' => 'bg-primary-600', 'values' => [10, 6, 16, 5, 7, 10, 5, 10, 10, 7, 10, 16]], ['name' => 'Expense', 'class' => 'bg-primary-200', 'values' => [10, 6, 3, 14, 4, 6, 14, 4, 6, 4, 6, 3]]]" />
        </x-rk.card>
        <x-rk.card class="xl:col-span-2" title="Bar Chart 3" subtitle="Berkelompok">
            <x-rk.legend class="mb-4" :items="['Shipment' => 'bg-primary-500', 'In Transit' => 'bg-primary-300', 'Delivery' => 'bg-sky-400']" />
            @php($groups = [[50, 120, 40], [75, 140, 52], [78, 190, 44], [78, 185, 32], [50, 120, 40], [92, 142, 60], [92, 142, 60], [118, 202, 78], [50, 120, 42], [115, 200, 75], [102, 170, 65], [50, 120, 42]])
            <div class="flex h-52 items-stretch gap-1.5 sm:gap-3">
                @foreach (['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'] as $i => $month)
                    <div class="flex min-w-0 flex-1 flex-col items-center gap-2">
                        <div class="flex w-full flex-1 items-end justify-center gap-0.5">
                            @foreach (['Shipment' => 'bg-primary-500', 'In Transit' => 'bg-primary-300', 'Delivery' => 'bg-sky-400'] as $name => $color)
                                <div class="rk-grow flex h-full w-full max-w-2.5 items-end">
                                    <div class="rk-tip w-full rounded-full {{ $color }}" style="height: {{ $groups[$i][$loop->index] / 2.2 }}%" tabindex="0" data-tip="{{ $name }} {{ $month }}: {{ $groups[$i][$loop->index] }}"></div>
                                </div>
                            @endforeach
                        </div>
                        <span class="text-[11px] text-gray-500">{{ $month }}</span>
                    </div>
                @endforeach
            </div>
        </x-rk.card>
        <x-rk.card title="Bar Chart 4" subtitle="Horizontal">
            <ul class="space-y-4">
                @foreach (['Jan' => 605, 'Feb' => 527, 'Mar' => 489, 'Apr' => 464, 'May' => 596] as $month => $value)
                    <li class="flex items-center gap-3 text-xs text-gray-500">
                        <span class="w-8">{{ $month }}</span>
                        <div class="h-3 flex-1"><div class="rk-grow-x h-full"><div class="rk-tip h-full rounded-full bg-linear-to-r from-primary-400 to-primary-600" style="width: {{ $value / 7 }}%" tabindex="0" data-tip="{{ $month }}: {{ $value }}"></div></div></div>
                        <strong class="w-8 text-right text-gray-700 dark:text-gray-200">{{ $value }}</strong>
                    </li>
                @endforeach
            </ul>
        </x-rk.card>
        <x-rk.card title="Bar Chart 5" subtitle="Heatmap">
            <div class="space-y-1">
                @foreach (['12 PM' => [3, 3, 3, 3, 2, 1, 2], '11 AM' => [1, 4, 1, 2, 2, 4, 3], '10 AM' => [3, 2, 0, 4, 2, 4, 5], '09 AM' => [5, 5, 5, 3, 3, 5, 5]] as $hour => $levels)
                    <div class="grid grid-cols-[3rem_repeat(7,minmax(0,1fr))] items-center gap-1">
                        <span class="text-[11px] text-gray-500">{{ $hour }}</span>
                        @foreach ($levels as $level)
                            <span tabindex="0" data-tip="{{ ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'][$loop->index] }} {{ $hour }}: level {{ $level }}" @class(['rk-tip h-9 rounded-md', ['bg-gray-100 dark:bg-white/5', 'bg-primary-100 dark:bg-primary-900', 'bg-primary-200 dark:bg-primary-800', 'bg-primary-300 dark:bg-primary-600', 'bg-primary-500', 'bg-primary-700 dark:bg-primary-300'][$level]])></span>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </x-rk.card>
        <x-rk.card title="Bar Chart 6" subtitle="Segmen tipis">
            <div class="flex h-10 justify-between">
                @foreach (range(1, 48) as $tick)
                    <span data-tip="{{ $tick <= 16 ? 'Website' : ($tick <= 32 ? 'Email' : 'Social Media') }}" @class(['rk-tip w-1 rounded-full', 'bg-primary-700' => $tick <= 16, 'bg-primary-300' => $tick > 16 && $tick <= 32, 'bg-gray-200 dark:bg-white/15' => $tick > 32])></span>
                @endforeach
            </div>
            <x-rk.legend class="mt-5" :items="['Website' => 'bg-primary-700', 'Email' => 'bg-primary-300', 'Social Media' => 'bg-gray-200']" />
        </x-rk.card>
        <x-rk.card title="Bar Chart 7" subtitle="Proporsi">
            @php($parts = [['label' => 'Activity', 'value' => 62, 'class' => 'bg-primary-600'], ['label' => 'Online', 'value' => 9, 'class' => 'bg-sky-400'], ['label' => 'Groceries', 'value' => 6, 'class' => 'bg-violet-400'], ['label' => 'Digital', 'value' => 8, 'class' => 'bg-pink-400'], ['label' => 'Stationery', 'value' => 4, 'class' => 'bg-emerald-400'], ['label' => 'Others', 'value' => 11, 'class' => 'bg-gray-300']])
            <x-rk.segments :segments="$parts" />
            <x-rk.legend class="mt-5" :items="array_column($parts, 'class', 'label')" />
        </x-rk.card>
    </div>
</x-filament-panels::page>
