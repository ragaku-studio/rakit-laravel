<x-filament-widgets::widget class="h-full">
    <div class="rk-card flex h-full flex-col p-5 sm:p-6">
        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h3 class="font-[Outfit] text-lg font-semibold text-[#2f353f] dark:text-white">
                Recent Orders
            </h3>

            <div class="flex flex-wrap items-center gap-2">
                <div class="inline-flex items-center rounded-lg border border-[#e9edf5] bg-[#f4f6fb] p-0.5 dark:border-white/10 dark:bg-white/5">
                    @foreach (['all' => 'All', 'delivered' => 'Delivered', 'pending' => 'Pending', 'canceled' => 'Canceled'] as $key => $label)
                        <button
                            type="button"
                            wire:click="setStatusFilter('{{ $key }}')"
                            @class([
                                'rounded-md px-2.5 py-1 text-xs font-medium transition',
                                'bg-white text-primary-800 shadow-xs dark:bg-slate-800 dark:text-white' => $statusFilter === $key,
                                'text-[#6f7d91] hover:text-[#2f353f] dark:text-slate-400 dark:hover:text-white' => $statusFilter !== $key,
                            ])
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="-mx-5 overflow-x-auto px-5 sm:-mx-6 sm:px-6">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-y border-[#e9edf5] dark:border-white/10">
                        <th class="py-3 text-xs font-medium text-[#8f9db3] dark:text-slate-400">Products</th>
                        <th class="hidden py-3 text-xs font-medium text-[#8f9db3] sm:table-cell dark:text-slate-400">Category</th>
                        <th class="py-3 text-xs font-medium text-[#8f9db3] dark:text-slate-400">Price</th>
                        <th class="py-3 text-right text-xs font-medium text-[#8f9db3] dark:text-slate-400">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e9edf5] dark:divide-white/10">
                    @foreach ($orders as $order)
                        <tr class="transition hover:bg-[#f4f6fb]/70 dark:hover:bg-white/[0.02]">
                            <td class="py-3.5 pr-4">
                                <div class="flex items-center gap-3">
                                    <div class="hidden h-11 w-11 shrink-0 sm:flex items-center justify-center rounded-xl border border-[#e9edf5] bg-[#f4f6fb] font-[Outfit] text-xs font-bold text-primary-800 dark:border-white/10 dark:bg-white/5 dark:text-primary-300">
                                        {{ $order['initials'] }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-[#2f353f] dark:text-white">
                                            {{ $order['product'] }}
                                        </p>
                                        <p class="text-xs text-[#8f9db3] dark:text-slate-400">
                                            {{ $order['variant'] }}
                                            <span class="sm:hidden">· {{ $order['category'] }}</span>
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="hidden py-3.5 pr-4 text-sm text-[#6f7d91] sm:table-cell dark:text-slate-300">
                                {{ $order['category'] }}
                            </td>
                            <td class="py-3.5 pr-3 font-[Outfit] text-sm font-semibold text-[#2f353f] dark:text-white">
                                {{ $order['price'] }}
                            </td>
                            <td class="py-3.5 text-right">
                                <span @class([
                                    'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold',
                                    'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-400' => $order['status'] === 'delivered',
                                    'bg-[#fff8e6] text-[#b88512] dark:bg-[#f3b41b]/15 dark:text-[#f8cf4f]' => $order['status'] === 'pending',
                                    'bg-rose-50 text-rose-600 dark:bg-rose-500/15 dark:text-rose-400' => $order['status'] === 'canceled',
                                ])>
                                    {{ $order['status_label'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-filament-widgets::widget>
