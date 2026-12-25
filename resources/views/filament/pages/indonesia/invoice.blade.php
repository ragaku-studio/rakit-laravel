@php
    use App\Filament\Support\Rupiah;

    $input = 'w-full rounded-lg border border-gray-200 bg-transparent px-3 py-2 text-sm text-gray-900 dark:border-white/10 dark:text-white print:border-0 print:p-0';
@endphp

<x-filament-panels::page>
    <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">
        <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
            <input type="checkbox" wire:model.live="luxury" class="rounded border-gray-300 text-primary-700" />
            Barang mewah (kena PPnBM)
        </label>
        <x-filament::button icon="heroicon-o-printer" x-on:click="window.print()">Cetak / Simpan PDF</x-filament::button>
    </div>

    <x-rk.card class="rk-print">
        <div class="flex flex-wrap justify-between gap-6 border-b border-gray-200 pb-5 text-sm dark:border-white/10">
            <div>
                <p class="font-[Outfit] text-2xl font-bold text-gray-900 dark:text-white">INVOICE</p>
                <p class="text-gray-500">INV/{{ now()->format('Y/m') }}/001</p>
                <p class="mt-1 text-xs text-gray-500">Contoh. Bukan faktur pajak resmi.</p>
            </div>
            <div class="text-gray-600 dark:text-gray-300">
                <p class="font-semibold text-gray-900 dark:text-white">Nama Usaha Lo</p>
                <p>NPWP 00.000.000.0-000.000</p>
                <p>Jakarta</p>
            </div>
            <div class="text-gray-600 dark:text-gray-300">
                <p class="text-xs text-gray-500">Ditagihkan ke</p>
                <p class="font-semibold text-gray-900 dark:text-white">PT Contoh Pelanggan</p>
                <p>Tanggal {{ now()->locale('id')->translatedFormat('j F Y') }}</p>
                <p>Jatuh tempo {{ now()->addDays(14)->locale('id')->translatedFormat('j F Y') }}</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="mt-4 w-full min-w-[36rem] text-sm">
                <thead class="text-left text-xs text-gray-500">
                    <tr><th class="py-2 font-medium">Deskripsi</th><th class="w-24 px-2 font-medium">Qty</th><th class="w-40 px-2 font-medium">Harga (Rp)</th><th class="w-40 text-right font-medium">Jumlah</th><th class="w-10 print:hidden"></th></tr>
                </thead>
                <tbody>
                    @foreach ($items as $index => $item)
                        <tr wire:key="item-{{ $index }}" class="border-t border-gray-200 dark:border-white/10">
                            <td class="py-2"><input type="text" wire:model.blur="items.{{ $index }}.name" aria-label="Deskripsi baris {{ $index + 1 }}" placeholder="Nama barang atau jasa" class="{{ $input }}" /></td>
                            <td class="px-2"><input type="number" min="0" wire:model.live.debounce.400ms="items.{{ $index }}.qty" aria-label="Qty baris {{ $index + 1 }}" class="{{ $input }}" /></td>
                            <td class="px-2"><input type="number" min="0" step="1000" wire:model.live.debounce.400ms="items.{{ $index }}.price" aria-label="Harga baris {{ $index + 1 }}" class="{{ $input }} print:hidden" /><span class="hidden whitespace-nowrap print:inline">{{ Rupiah::format((int) $item['price']) }}</span></td>
                            <td class="text-right font-semibold whitespace-nowrap text-gray-900 dark:text-white">{{ Rupiah::format($this->lineTotal($index)) }}</td>
                            <td class="text-right print:hidden"><x-filament::icon-button icon="heroicon-o-trash" color="gray" label="Hapus baris {{ $index + 1 }}" wire:click="removeItem({{ $index }})" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <x-filament::button class="mt-3 print:hidden" color="gray" size="sm" icon="heroicon-m-plus" wire:click="addItem">Tambah baris</x-filament::button>

        <dl class="ms-auto mt-6 w-full max-w-sm space-y-2 text-sm text-gray-600 dark:text-gray-300">
            <div class="flex justify-between"><dt>Subtotal</dt><dd>{{ Rupiah::format($subtotal) }}</dd></div>
            <div class="flex justify-between"><dt>DPP {{ $luxury ? '' : '(11/12 × subtotal)' }}</dt><dd>{{ Rupiah::format($dpp) }}</dd></div>
            <div class="flex justify-between"><dt>PPN 12% × DPP</dt><dd>{{ Rupiah::format($ppn) }}</dd></div>
            <div class="flex justify-between border-t border-gray-200 pt-2 font-[Outfit] text-lg font-bold text-gray-900 dark:border-white/10 dark:text-white"><dt>Total</dt><dd>{{ Rupiah::format($total) }}</dd></div>
        </dl>
    </x-rk.card>
</x-filament-panels::page>
