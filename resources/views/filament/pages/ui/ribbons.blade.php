<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        @foreach (['Rounded Ribbon', 'Ribbon with Shape', 'Filled Ribbon', 'Ribbon in Hover'] as $heading)
            <x-rk.card :title="$heading">
                <div class="group relative overflow-hidden rounded-xl border border-gray-200 px-5 pt-14 pb-5 text-sm text-gray-600 dark:border-white/10 dark:text-gray-400">
                    @if ($loop->index === 0) <span class="absolute top-4 left-0 rounded-r-full bg-primary-600 px-4 py-1 text-xs font-medium text-white">Popular</span>
                    @elseif ($loop->index === 1) <span class="absolute top-4 left-0 bg-primary-600 py-1 pr-6 pl-3 text-xs font-medium text-white [clip-path:polygon(0_0,100%_0,85%_50%,100%_100%,0_100%)]">Popular</span>
                    @elseif ($loop->index === 2) <span class="absolute top-3 -left-8 w-28 -rotate-45 bg-primary-600 py-1 text-center text-xs font-medium text-white">New</span>
                    @else <span class="absolute top-4 left-0 flex items-center gap-1 rounded-r-full bg-primary-600 px-3 py-1 text-xs font-medium text-white"><x-filament::icon icon="heroicon-o-bolt" class="h-4 w-4" /><span class="max-w-0 overflow-hidden whitespace-nowrap transition-all duration-300 group-hover:max-w-32">Penawaran baru</span></span>
                    @endif
                    Contoh isi komponen. Ganti dengan teks asli sesuai kebutuhan project.
                </div>
            </x-rk.card>
        @endforeach
    </div>
</x-filament-panels::page>
