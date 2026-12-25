{{-- The colours are applied server side, so picking one stores a cookie and reloads. --}}
<div x-data="{ choose(theme) { document.cookie = `rk_theme=${encodeURIComponent(theme)}; path=/; max-age=31536000; samesite=lax`; window.location.reload() } }">
    <x-filament::dropdown placement="bottom-end" width="xs">
        <x-slot name="trigger">
            <button type="button" aria-label="Ganti warna tema" title="Ganti warna tema" class="flex h-9.5 w-9.5 items-center justify-center rounded-lg border border-gray-200 text-gray-500 transition hover:bg-gray-100 dark:border-white/10 dark:text-gray-400 dark:hover:bg-white/5">
                <x-filament::icon icon="heroicon-o-swatch" class="h-5 w-5" />
            </button>
        </x-slot>

        <div class="p-3">
            <p class="mb-2 text-xs font-semibold text-gray-500">Warna tema</p>
            <div class="space-y-1">
                @foreach ($presets as $key => $preset)
                    <button type="button" x-on:click="choose('{{ $key }}')" aria-pressed="{{ $active === $key ? 'true' : 'false' }}" class="flex w-full items-center gap-3 rounded-lg px-2 py-1.5 text-left text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-white/5">
                        <span class="h-4 w-4 rounded-full ring-1 ring-black/10" style="background-color: {{ $preset['swatch'] }}"></span>
                        {{ $preset['label'] }}
                        @if ($active === $key)
                            <x-filament::icon icon="heroicon-m-check" class="ms-auto h-4 w-4" />
                        @endif
                    </button>
                @endforeach
            </div>
            <label class="mt-2 flex cursor-pointer items-center gap-3 border-t border-gray-200 px-2 pt-3 text-sm text-gray-700 dark:border-white/10 dark:text-gray-200">
                <input type="color" value="{{ str_starts_with($active, '#') ? $active : '#f97316' }}" x-on:change="choose($event.target.value)" class="h-6 w-6 cursor-pointer rounded border-0 bg-transparent p-0" />
                Warna klien (bebas)
                @if (str_starts_with($active, '#'))
                    <span class="ms-auto text-xs uppercase">{{ $active }}</span>
                @endif
            </label>
        </div>
    </x-filament::dropdown>
</div>
