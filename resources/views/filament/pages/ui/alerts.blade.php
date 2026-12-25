<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        @foreach (['Default' => ['border-gray-200 bg-white dark:border-white/10 dark:bg-white/5', 'text-gray-500', 'heroicon-o-information-circle'], 'Success' => ['border-emerald-300 bg-emerald-50 dark:border-emerald-500/30 dark:bg-emerald-500/10', 'text-emerald-600', 'heroicon-o-check-circle'], 'Warning' => ['border-warning-300 bg-warning-50 dark:border-warning-500/30 dark:bg-warning-500/10', 'text-warning-700', 'heroicon-o-exclamation-triangle'], 'Error' => ['border-rose-300 bg-rose-50 dark:border-rose-500/30 dark:bg-rose-500/10', 'text-rose-600', 'heroicon-o-x-circle'], 'Info' => ['border-sky-300 bg-sky-50 dark:border-sky-500/30 dark:bg-sky-500/10', 'text-sky-600', 'heroicon-o-information-circle']] as $type => [$box, $color, $icon])
            <x-rk.card :title="$type.' Alert'">
                <div class="space-y-3">
                    @foreach ([true, false] as $withLink)
                        <div role="alert" x-data="{ open: true }" x-show="open" x-transition class="flex gap-3 rounded-xl border p-4 {{ $box }}">
                            <x-filament::icon :icon="$icon" class="h-5 w-5 shrink-0 {{ $color }}" />
                            <div class="min-w-0 flex-1 text-sm">
                                <p class="font-semibold text-gray-900 dark:text-white">{{ $type }} Message</p>
                                <p class="text-gray-600 dark:text-gray-400">Be cautious when performing this action.</p>
                                @if ($withLink)
                                    <a href="#" x-on:click.prevent class="mt-2 inline-block text-xs underline">Learn more</a>
                                @endif
                            </div>
                            <button type="button" x-on:click="open = false" aria-label="Tutup alert" class="self-start text-gray-400"><x-filament::icon icon="heroicon-o-x-mark" class="h-4 w-4" /></button>
                        </div>
                    @endforeach
                </div>
            </x-rk.card>
        @endforeach
    </div>
</x-filament-panels::page>
