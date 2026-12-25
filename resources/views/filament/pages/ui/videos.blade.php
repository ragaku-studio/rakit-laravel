<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        @foreach (['16:9' => 'aspect-video', '21:9' => 'aspect-[21/9]', '4:3' => 'aspect-[4/3]', '1:1' => 'aspect-square'] as $ratio => $class)
            <x-rk.card :title="'Video Ratio '.$ratio">
                <x-rk.video src="https://www.youtube-nocookie.com/embed/H66BDTtxeV8" class="{{ $class }}" :label="'Video '.$ratio" />
            </x-rk.card>
        @endforeach
    </div>
</x-filament-panels::page>
