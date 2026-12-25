<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        @php($tabs = ['overview' => ['Overview', 'heroicon-o-squares-2x2', 8], 'notification' => ['Notification', 'heroicon-o-bell', 10], 'analytics' => ['Analytics', 'heroicon-o-chart-bar', 4], 'customers' => ['Customers', 'heroicon-o-users', 12]])
        @foreach (['Default Tab' => 'pill', 'Line Variant' => 'line', 'Line Variant with Icon' => 'icon', 'Tab with Badge' => 'badge', 'Vertical Tab' => 'vertical'] as $heading => $variant)
            <x-rk.card class="xl:col-span-2" :title="$heading" x-data="{ tab: 'overview' }">
                <div @class(['gap-6', 'flex flex-col sm:flex-row' => $variant === 'vertical'])>
                    <div role="tablist" @class(['flex gap-1', 'w-fit max-w-full overflow-x-auto rounded-lg bg-gray-100 p-1 dark:bg-white/5' => $variant === 'pill', 'overflow-x-auto border-b border-gray-200 dark:border-white/10' => in_array($variant, ['line', 'icon', 'badge']), 'flex-col rounded-lg bg-gray-100 p-1 sm:w-48 dark:bg-white/5' => $variant === 'vertical'])>
                        @foreach ($tabs as $key => [$label, $icon, $count])
                            <button type="button" role="tab" x-on:click="tab = '{{ $key }}'" x-bind:aria-selected="tab === '{{ $key }}'"
                                x-bind:class="tab === '{{ $key }}' ? '{{ in_array($variant, ['line', 'icon', 'badge']) ? 'border-primary-600 text-primary-700 dark:text-primary-300' : 'bg-white text-gray-900 shadow-xs dark:bg-gray-800 dark:text-white' }}' : 'border-transparent text-gray-500'"
                                @class(['flex shrink-0 items-center gap-2 px-3 py-2 text-left text-sm font-medium transition', '-mb-px border-b-2' => in_array($variant, ['line', 'icon', 'badge']), 'rounded-md' => in_array($variant, ['pill', 'vertical'])])>
                                @if ($variant === 'icon') <x-filament::icon :$icon class="h-4 w-4" /> @endif
                                {{ $label }}
                                @if ($variant === 'badge') <span class="rounded-full bg-primary-50 px-2 text-xs text-primary-700 dark:bg-white/10 dark:text-primary-200">{{ $count }}</span> @endif
                            </button>
                        @endforeach
                    </div>
                    @foreach ($tabs as $key => [$label])
                        <div role="tabpanel" class="mt-4 text-sm text-gray-600 dark:text-gray-400" x-show="tab === '{{ $key }}'" x-transition.opacity.duration.300ms @if (! $loop->first) x-cloak @endif>
                            <p class="font-semibold text-gray-900 dark:text-white">{{ $label }}</p>
                            <p>Konten untuk tab {{ $label }}.</p>
                        </div>
                    @endforeach
                </div>
            </x-rk.card>
        @endforeach
    </div>
</x-filament-panels::page>
