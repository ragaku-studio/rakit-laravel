<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        @foreach (['Slides Only' => [false, false], 'With Controls' => [true, false], 'With Indicators' => [false, true], 'With Controls and Indicators' => [true, true]] as $heading => [$controls, $indicators])
            <x-rk.card :title="$heading">
                <div x-data="{ slide: 0, total: 3, paused: false }" x-init="setInterval(() => { if (! paused && ! window.matchMedia('(prefers-reduced-motion: reduce)').matches) slide = (slide + 1) % total }, 4000)" x-on:mouseenter="paused = true" x-on:mouseleave="paused = false" x-on:focusin="paused = true" x-on:focusout="paused = false" class="relative overflow-hidden rounded-xl">
                    <div class="flex transition-transform duration-500" x-bind:style="`transform: translateX(-${slide * 100}%)`">
                        @foreach (['tumbuh' => 'primary', 'amanah' => 'warning', 'collaboration' => 'soft'] as $motif => $tone)
                            <x-rk.art :$motif :$tone class="h-60 w-full shrink-0" />
                        @endforeach
                    </div>
                    @if ($controls)
                        @foreach (['Sebelumnya' => ['left-3', 'total - 1', 'heroicon-o-chevron-left'], 'Berikutnya' => ['right-3', '1', 'heroicon-o-chevron-right']] as $label => [$side, $step, $icon])
                            <button type="button" x-on:click="slide = (slide + {{ $step }}) % total" aria-label="{{ $label }}" class="absolute top-1/2 -translate-y-1/2 rounded-full bg-white/90 p-2 text-gray-800 shadow {{ $side }}"><x-filament::icon :icon="$icon" class="h-4 w-4" /></button>
                        @endforeach
                    @endif
                    @if ($indicators)
                        <div class="absolute inset-x-0 bottom-3 flex justify-center gap-1.5">
                            <template x-for="index in total">
                                <button type="button" x-on:click="slide = index - 1" x-bind:aria-label="`Slide ${index}`" x-bind:class="slide === index - 1 ? 'w-6 bg-white' : 'w-2 bg-white/50'" class="h-2 rounded-full transition-all"></button>
                            </template>
                        </div>
                    @endif
                </div>
            </x-rk.card>
        @endforeach
    </div>
</x-filament-panels::page>
