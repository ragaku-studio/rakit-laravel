<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        @foreach (['Default Popover' => [false, true], 'Popover With Button' => [true, true], 'Popover Without Arrow' => [false, false]] as $heading => [$button, $arrow])
            <x-rk.card class="xl:col-span-2" :title="$heading">
                <div class="flex flex-wrap items-center justify-center gap-4 py-24">
                    @foreach (['Top' => ['bottom-full left-1/2 mb-3 -translate-x-1/2', '-bottom-1.5 left-1/2 -ml-1.5 border-r border-b'], 'Bottom' => ['top-full left-1/2 mt-3 -translate-x-1/2', '-top-1.5 left-1/2 -ml-1.5 border-t border-l'], 'Right' => ['left-full top-1/2 ml-3 -translate-y-1/2', '-left-1.5 top-1/2 -mt-1.5 border-b border-l'], 'Left' => ['right-full top-1/2 mr-3 -translate-y-1/2', '-right-1.5 top-1/2 -mt-1.5 border-t border-r']] as $side => [$position, $pointer])
                        <div class="relative" x-data="{ open: false }" x-on:click.outside="open = false" x-on:keydown.escape="open = false">
                            <x-filament::button x-on:click="open = ! open" x-bind:aria-expanded="open">On {{ $side }}</x-filament::button>
                            <div x-show="open" x-cloak x-transition.opacity class="absolute z-30 w-52 rounded-xl border border-gray-200 bg-white text-sm shadow-lg dark:border-white/10 dark:bg-gray-900 {{ $position }}">
                                <p class="border-b border-gray-200 px-4 py-2 font-semibold text-gray-900 dark:border-white/10 dark:text-white">Popover {{ $side }}</p>
                                <div class="px-4 py-3 text-gray-600 dark:text-gray-400">
                                    Isi popover.
                                    @if ($button)
                                        <x-filament::button size="xs" class="mt-2" x-on:click="open = false">Mengerti</x-filament::button>
                                    @endif
                                </div>
                                @if ($arrow)
                                    <span class="absolute h-3 w-3 rotate-45 border-gray-200 bg-white dark:border-white/10 dark:bg-gray-900 {{ $pointer }}"></span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-rk.card>
        @endforeach
    </div>
</x-filament-panels::page>
