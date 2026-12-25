<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
        <div class="flex min-w-0 flex-col gap-5 xl:col-span-8">
            <x-rk.card title="Quick stats">
                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ($stats as [$label, $value, $delta])
                        <x-rk.stat :$label :$value :$delta />
                    @endforeach
                </div>
            </x-rk.card>

            <x-rk.card title="Attendance overview" subtitle="Makin gelap, makin ramai">
                <div class="space-y-1">
                    @foreach ($attendance as $hour => $levels)
                        <div class="grid grid-cols-[4rem_repeat(7,minmax(0,1fr))] items-center gap-1 sm:gap-2">
                            <span class="text-[11px] text-gray-500">{{ $hour }}</span>
                            @foreach ($levels as $level)
                                <span tabindex="0" data-tip="{{ ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'][$loop->index] }} {{ $hour }}: {{ ['Kosong', 'Sepi', 'Agak sepi', 'Sedang', 'Ramai', 'Sangat ramai'][$level] }}" @class(['rk-tip h-8 rounded-md', ['bg-gray-100 dark:bg-white/5', 'bg-primary-100 dark:bg-primary-900', 'bg-primary-200 dark:bg-primary-800', 'bg-primary-300 dark:bg-primary-600', 'bg-primary-500', 'bg-primary-700 dark:bg-primary-300'][$level]])></span>
                            @endforeach
                        </div>
                    @endforeach
                    <div class="grid grid-cols-[4rem_repeat(7,minmax(0,1fr))] gap-1 text-center text-[11px] text-gray-500 sm:gap-2">
                        <span></span>
                        @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $day)
                            <span>{{ $day }}</span>
                        @endforeach
                    </div>
                </div>
            </x-rk.card>

            <x-rk.card title="Employee by Department">
                <p class="mb-4 font-[Outfit] text-3xl font-bold text-gray-900 dark:text-white">1,248 <x-rk.delta value="+3.2%" note="vs last month" /></p>
                <x-rk.segments :segments="$departments" />
                <ul class="mt-4 divide-y divide-gray-200 text-sm text-gray-700 dark:divide-white/10 dark:text-gray-300">
                    @foreach ($departments as $department)
                        <li class="flex justify-between py-2.5"><span class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full {{ $department['class'] }}"></span>{{ $department['label'] }}</span><span><strong>{{ round($department['value'] / 1248 * 100) }}%</strong> ({{ $department['value'] }})</span></li>
                    @endforeach
                </ul>
            </x-rk.card>
        </div>

        <div class="flex min-w-0 flex-col gap-5 xl:col-span-4">
            <x-rk.card title="Interview and Meetings" subtitle="Januari 2027" x-data="{ day: 21 }">
                <div class="grid grid-cols-7 gap-1 text-center">
                    @foreach (array_keys($meetings) as $date)
                        <button type="button" x-on:click="day = {{ $date }}" x-bind:aria-pressed="day === {{ $date }}" x-bind:class="day === {{ $date }} ? 'bg-primary-700 text-white' : 'text-gray-700 dark:text-gray-300'" class="rounded-lg py-2 text-xs">
                            <span class="block opacity-70">{{ ['Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun', 'Mon'][($date - 19) % 7] }}</span><strong class="text-sm">{{ $date }}</strong>
                        </button>
                    @endforeach
                </div>
                @foreach ($meetings as $date => $items)
                    <ul class="mt-4 space-y-3" x-show="day === {{ $date }}" @if ($date !== 21) x-cloak @endif>
                        @forelse ($items as [$event, $time])
                            <li class="rounded-xl bg-gray-50 p-4 dark:bg-white/5"><p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $event }}</p><p class="text-xs text-gray-500">{{ $time }}</p></li>
                        @empty
                            <li class="text-sm text-gray-500">Tidak ada jadwal.</li>
                        @endforelse
                    </ul>
                @endforeach
            </x-rk.card>

            <x-rk.card title="Job Statistics">
                <x-rk.gauge :max="124" :segments="[['value' => 64, 'class' => 'text-primary-700 dark:text-primary-400'], ['value' => 28, 'class' => 'text-primary-300'], ['value' => 32, 'class' => 'text-gray-400']]">
                    <p class="font-[Outfit] text-3xl font-bold text-gray-900 dark:text-white">124</p>
                    <p class="text-xs text-gray-500">Total Job</p>
                </x-rk.gauge>
                <x-rk.legend class="mt-4 justify-center" :items="['64 Active Job' => 'bg-primary-700', '28 Interview' => 'bg-primary-300', '32 Hired' => 'bg-gray-400']" />
            </x-rk.card>

            <x-rk.card title="Employee Growth">
                <x-rk.area-chart :labels="['Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri']" :max="500" :series="[['name' => 'Employees', 'values' => $growth, 'class' => 'text-primary-600 dark:text-primary-400']]" />
            </x-rk.card>
        </div>

        <x-rk.table-card class="xl:col-span-12" title="Employee Directory" :columns="['User', 'Department', 'Role', 'Status', 'Joined']" :rows="$employees" :filter="['Engineering', 'Human Resources', 'Sales']" />
    </div>
</x-filament-panels::page>
