@php use App\Filament\Support\Rupiah; @endphp

<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
        <x-rk.card><p class="text-sm text-gray-500">Peluang berjalan</p><p class="mt-1 font-[Outfit] text-2xl font-bold text-gray-900 dark:text-white">{{ Rupiah::format($open) }}</p></x-rk.card>
        <x-rk.card><p class="text-sm text-gray-500">Sudah deal</p><p class="mt-1 font-[Outfit] text-2xl font-bold text-gray-900 dark:text-white">{{ Rupiah::format($won) }}</p></x-rk.card>
        <x-rk.card><p class="text-sm text-gray-500">Jumlah peluang</p><p class="mt-1 font-[Outfit] text-2xl font-bold text-gray-900 dark:text-white">{{ $count }}</p></x-rk.card>
    </div>

    <p class="text-xs text-gray-500">Geser kartu antar kolom, atau pakai pilihan tahap di kartunya. Data contoh, reload balik ke awal.</p>

    <div class="flex gap-4 overflow-x-auto pb-3">
        @foreach ($stages as $key => $label)
            <section class="flex w-72 shrink-0 flex-col rounded-2xl bg-gray-200/60 p-3 dark:bg-white/5" wire:key="stage-{{ $key }}" aria-label="{{ $label }}">
                <header class="mb-3 flex items-center justify-between gap-2 px-1">
                    <h2 class="text-sm font-semibold text-gray-900 dark:text-white">{{ $label }} <span class="ms-1 text-gray-500">{{ count($board[$key]) }}</span></h2>
                    <span class="text-xs text-gray-500">{{ Rupiah::short($totals[$key]) }}</span>
                </header>

                <ul class="min-h-32 flex-1 space-y-2" data-stage="{{ $key }}" x-sortable x-sortable-group="pipeline" x-on:end.stop="$wire.moveDeal(Number($event.item.getAttribute('x-sortable-item')), $event.to.dataset.stage, $event.newDraggableIndex)">
                    @foreach ($board[$key] as $deal)
                        <li wire:key="deal-{{ $deal['id'] }}-{{ $key }}" x-sortable-item="{{ $deal['id'] }}" x-sortable-handle class="cursor-grab rounded-xl border border-gray-200 bg-white p-3 shadow-xs active:cursor-grabbing dark:border-white/10 dark:bg-gray-900">
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $deal['client'] }}</p>
                            <p class="text-xs text-gray-500">{{ $deal['job'] }}</p>
                            <div class="mt-3 flex items-center justify-between gap-2">
                                <span class="text-sm font-semibold text-primary-700 dark:text-primary-300">{{ Rupiah::short($deal['value']) }}</span>
                                <select aria-label="Tahap {{ $deal['client'] }}" x-on:change="$wire.moveDeal({{ $deal['id'] }}, $event.target.value)" class="rounded-md border border-gray-200 bg-transparent py-0.5 ps-2 pe-7 text-xs text-gray-600 dark:border-white/10 dark:text-gray-300">
                                    @foreach ($stages as $value => $name)
                                        <option value="{{ $value }}" @selected($value === $key) class="dark:bg-gray-900">{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </div>
</x-filament-panels::page>
