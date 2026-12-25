@php
    use App\Filament\Support\Rupiah;

    $levels = ['fill-primary-100', 'fill-primary-200', 'fill-primary-400', 'fill-primary-600', 'fill-primary-800'];
    $details = collect($provinces)->map(fn (array $province): array => [...$province, 'revenue' => Rupiah::format($province['revenue'])]);
@endphp

<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
        <x-rk.stat label="Total Order" :value="number_format($totalOrders, 0, ',', '.')" />
        <x-rk.stat label="Total Omzet" :value="Rupiah::short($totalRevenue)" />
        <x-rk.stat label="Provinsi Terjangkau" :value="count($provinces)" />
    </div>

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-3" x-data="{ provinces: @js($details), selected: 'ID-JK', hovered: null }">
        <x-rk.card class="xl:col-span-2" title="Sebaran Penjualan" subtitle="Klik provinsi buat lihat detail. Data contoh, batas 33 provinsi (belum pemekaran terbaru).">
            <svg viewBox="0 0 1000 377" class="w-full" role="group" aria-label="Peta penjualan per provinsi">
                @foreach ($provinces as $code => $province)
                    <use
                        href="{{ asset('images/indonesia-map.svg') }}#{{ $code }}"
                        class="{{ $levels[$province['level']] }} cursor-pointer stroke-white outline-hidden transition hover:brightness-110 dark:stroke-gray-900"
                        x-bind:class="selected === '{{ $code }}' && '!fill-warning-500'"
                        stroke-width="0.8"
                        tabindex="0"
                        role="button"
                        aria-label="{{ $province['name'] }}: {{ $province['orders'] }} order"
                        x-on:click="selected = '{{ $code }}'"
                        x-on:keydown.enter="selected = '{{ $code }}'"
                        x-on:pointerenter="hovered = '{{ $code }}'"
                        x-on:pointerleave="hovered = null"
                    />
                @endforeach
            </svg>
            <div class="mt-4 flex flex-wrap items-center justify-between gap-3 text-xs text-gray-500">
                <p class="h-4 font-semibold text-gray-900 dark:text-white" x-text="hovered ? `${provinces[hovered].name}: ${provinces[hovered].orders.toLocaleString('id-ID')} order` : ''"></p>
                <div class="flex items-center gap-1.5">
                    <span>Sedikit</span>
                    @foreach (['bg-primary-100', 'bg-primary-200', 'bg-primary-400', 'bg-primary-600', 'bg-primary-800'] as $color)
                        <span class="h-3 w-5 rounded-sm {{ $color }}"></span>
                    @endforeach
                    <span>Banyak</span>
                </div>
            </div>
        </x-rk.card>

        <x-rk.card title="Detail Provinsi">
            <p class="font-[Outfit] text-xl font-bold text-gray-900 dark:text-white" x-text="provinces[selected].name">DKI Jakarta</p>
            <p class="text-sm text-gray-500">Peringkat <span x-text="provinces[selected].rank"></span> dari {{ count($provinces) }}</p>
            <dl class="mt-4 divide-y divide-gray-200 text-sm dark:divide-white/10">
                @foreach (['Order' => "provinces[selected].orders.toLocaleString('id-ID')", 'Omzet' => 'provinces[selected].revenue', 'Porsi nasional' => "provinces[selected].share.toLocaleString('id-ID') + '%'"] as $label => $expression)
                    <div class="flex justify-between py-2.5"><dt class="text-gray-500">{{ $label }}</dt><dd class="font-semibold text-gray-900 dark:text-white" x-text="{{ $expression }}"></dd></div>
                @endforeach
            </dl>

            <h3 class="mt-5 mb-2 text-sm font-semibold text-gray-900 dark:text-white">5 Teratas</h3>
            <ol class="space-y-1">
                @foreach (array_slice($provinces, 0, 5) as $code => $province)
                    <li>
                        <button type="button" x-on:click="selected = '{{ $province['code'] }}'" x-bind:class="selected === '{{ $province['code'] }}' && 'bg-gray-100 dark:bg-white/5'" class="flex w-full items-center gap-3 rounded-lg px-2 py-1.5 text-left text-sm hover:bg-gray-100 dark:hover:bg-white/5">
                            <span class="w-4 text-gray-500">{{ $province['rank'] }}</span>
                            <span class="min-w-0 flex-1 truncate text-gray-700 dark:text-gray-200">{{ $province['name'] }}</span>
                            <span class="font-semibold text-gray-900 dark:text-white">{{ Rupiah::short($province['revenue']) }}</span>
                        </button>
                    </li>
                @endforeach
            </ol>
        </x-rk.card>
    </div>
</x-filament-panels::page>
