<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-12">
        <x-rk.card class="xl:col-span-5" title="Total Balance" subtitle="Overview of your current funds">
            <div class="flex items-end justify-between gap-3">
                <div><p class="font-[Outfit] text-3xl font-bold text-gray-900 dark:text-white">$19,857.00</p><x-rk.delta value="+3.2%" note="vs last month" /></div>
                <x-rk.sparkline :values="[4, 4, 5, 7, 5, 5, 4, 5, 9, 12, 10, 13, 12]" class="!h-16 !w-40 text-primary-600 dark:text-primary-400" />
            </div>
            <p class="mt-6 border-t border-dashed border-gray-300 pt-5 text-sm text-gray-600 dark:border-white/10 dark:text-gray-400">Primary Account: <strong class="text-gray-900 dark:text-white">•••• •••• •••• 5332</strong></p>
        </x-rk.card>

        <div class="grid min-w-0 gap-5 sm:grid-cols-2 xl:col-span-7">
            @foreach ($stats as [$label, $value, $delta, $icon])
                <x-rk.card>
                    <div class="flex items-start justify-between gap-3">
                        <div><p class="text-sm text-gray-600 dark:text-gray-400">{{ $label }}</p><p class="mt-1 mb-3 font-[Outfit] text-2xl font-bold text-gray-900 dark:text-white">{{ $value }}</p><x-rk.delta :value="$delta" note="vs last month" /></div>
                        <x-filament::icon :icon="$icon" class="h-6 w-6 text-primary-700 dark:text-primary-300" />
                    </div>
                </x-rk.card>
            @endforeach
        </div>

        <div class="flex min-w-0 flex-col gap-5 xl:col-span-8">
            <x-rk.card title="Cashflow Overview" subtitle="Dalam ribuan dolar">
                <x-rk.legend class="mb-4" :items="['Income' => 'bg-primary-600', 'Expense' => 'bg-primary-200']" />
                <x-rk.bar-chart :labels="$months" :series="$cashflow" />
            </x-rk.card>
            <div class="grid gap-5 lg:grid-cols-2">
                <x-rk.card title="Spending">
                    <p class="text-xs text-gray-500">Total</p>
                    <p class="mb-5 font-[Outfit] text-3xl font-bold text-gray-900 dark:text-white">${{ number_format(array_sum(array_column($spending, 'value'))) }}</p>
                    <x-rk.segments :segments="$spending" />
                    <x-rk.legend class="mt-5" :items="array_column($spending, 'class', 'label')" />
                </x-rk.card>
                <x-rk.card title="Quick Send" x-data="{ amount: '', sent: false }">
                    <form class="space-y-4" x-on:submit.prevent="sent = true">
                        <label class="block text-sm text-gray-700 dark:text-gray-300">Send to
                            <select class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-white/10 dark:bg-gray-900"><option>Andi Wijaya</option><option>Citra Lestari</option></select>
                        </label>
                        <label class="block text-sm text-gray-700 dark:text-gray-300">Amount (USD)
                            <input type="number" min="1" required x-model="amount" x-on:input="sent = false" placeholder="0.00" class="mt-1 w-full rounded-lg border border-gray-300 bg-transparent px-3 py-2 text-sm dark:border-white/10" />
                        </label>
                        <x-filament::button type="submit" class="w-full">Send Money</x-filament::button>
                        <p x-show="sent" x-cloak role="status" class="text-sm text-gray-600 dark:text-gray-400">Demo saja, tidak ada uang yang dikirim.</p>
                    </form>
                </x-rk.card>
            </div>
        </div>

        <x-rk.card class="xl:col-span-4" title="My Cards">
            <div class="rounded-xl bg-gray-950 p-5 text-white">
                <p class="mb-8 inline-block rounded-full bg-emerald-500/20 px-2 py-0.5 text-xs text-emerald-300">Active</p>
                <p class="mb-5">Kartu Demo</p>
                <div class="flex justify-between text-sm"><span>•••• •••• •••• 4983</span><span>09/29</span></div>
            </div>
            <p class="mt-6 mb-3 text-xs text-gray-500">Recent Transactions</p>
            <ul class="space-y-4">
                @foreach ($recent as [$label, $note, $amount, $date])
                    <li class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3"><x-rk.avatar :name="$label" /><div><p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $label }}</p><p class="text-xs text-gray-500">{{ $note }}</p></div></div>
                        <div class="text-right"><p @class(['text-sm font-semibold', 'text-emerald-600' => str_starts_with($amount, '+'), 'text-rose-600' => str_starts_with($amount, '-')])>{{ $amount }}</p><p class="text-xs text-gray-500">{{ $date }}</p></div>
                    </li>
                @endforeach
            </ul>
        </x-rk.card>

        <x-rk.table-card class="xl:col-span-12" title="Recent Transactions" :columns="['Order ID', 'Activity', 'Price', 'Date', 'Status']" :rows="$transactions" :filter="['Completed', 'In Progress']" />
    </div>
</x-filament-panels::page>
