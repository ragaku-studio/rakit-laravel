@php
    use App\Filament\Support\Rupiah;

    $options = collect($channels)->map(fn (array $channel): array => [
        ...$channel,
        'feeText' => Rupiah::format($channel['fee']),
        'totalText' => Rupiah::format($amount + $channel['fee']),
    ]);
@endphp

<x-filament-panels::page>
    <div role="note" class="rounded-xl border border-warning-300 bg-warning-50 px-4 py-3 text-sm text-gray-800 dark:border-warning-500/30 dark:bg-warning-500/10 dark:text-gray-200">
        <strong>Simulasi.</strong> Belum tersambung ke Tripay, nomor bayar dan biaya cuma contoh. Jangan transfer apa pun.
    </div>

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-3" x-data="{
        channels: @js($options),
        selected: 'qris',
        status: 'pilih',
        seconds: 0,
        timer: null,
        start() { this.status = 'menunggu'; this.seconds = 86400; clearInterval(this.timer); this.timer = setInterval(() => this.seconds > 0 && this.seconds--, 1000) },
        reset() { this.status = 'pilih'; clearInterval(this.timer) },
        destroy() { clearInterval(this.timer) },
        get countdown() { return [this.seconds / 3600, this.seconds % 3600 / 60, this.seconds % 60].map((part) => String(Math.floor(part)).padStart(2, '0')).join(':') },
    }">
        <x-rk.card class="xl:col-span-2" title="Metode Pembayaran">
            @foreach (collect($channels)->groupBy('group', preserveKeys: true) as $group => $items)
                <p class="mt-4 mb-2 text-xs font-semibold text-gray-500 first:mt-0">{{ $group }}</p>
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach ($items as $key => $channel)
                        <button type="button" x-on:click="selected = '{{ $key }}'; reset()" x-bind:aria-pressed="selected === '{{ $key }}'" x-bind:class="selected === '{{ $key }}' ? 'border-primary-600 ring-1 ring-primary-600' : 'border-gray-200 dark:border-white/10'" class="flex items-center justify-between rounded-xl border p-4 text-left transition hover:border-primary-400">
                            <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ $channel['name'] }}</span>
                            <span class="text-xs text-gray-500">+ {{ Rupiah::format($channel['fee']) }}</span>
                        </button>
                    @endforeach
                </div>
            @endforeach
        </x-rk.card>

        <x-rk.card title="Ringkasan">
            <dl class="space-y-2 text-sm text-gray-600 dark:text-gray-300">
                <div class="flex justify-between"><dt>Tagihan</dt><dd>{{ Rupiah::format($amount) }}</dd></div>
                <div class="flex justify-between"><dt>Biaya layanan</dt><dd x-text="channels[selected].feeText"></dd></div>
                <div class="flex justify-between border-t border-gray-200 pt-2 text-base font-bold text-gray-900 dark:border-white/10 dark:text-white"><dt>Total</dt><dd x-text="channels[selected].totalText"></dd></div>
            </dl>

            <x-filament::button class="mt-4 w-full" x-show="status === 'pilih'" x-on:click="start()">Bayar Sekarang</x-filament::button>

            <div x-show="status === 'menunggu'" x-cloak x-transition class="mt-4 text-center">
                <p class="text-xs text-gray-500">Selesaikan dalam <span class="font-semibold text-gray-900 tabular-nums dark:text-white" x-text="countdown"></span></p>
                <div x-show="selected === 'qris'" class="mx-auto mt-3 flex h-40 w-40 flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-gray-300 text-gray-500 dark:border-white/20">
                    <x-filament::icon icon="heroicon-o-qr-code" class="h-16 w-16" />
                    <span class="text-xs">QR contoh</span>
                </div>
                <div x-show="selected !== 'qris'" class="mt-3 rounded-xl bg-gray-100 p-4 dark:bg-white/5">
                    <p class="text-xs text-gray-500" x-text="channels[selected].name"></p>
                    <p class="mt-1 font-mono text-lg font-semibold text-gray-900 dark:text-white" x-text="channels[selected].number"></p>
                </div>
                <x-filament::button class="mt-4 w-full" color="gray" x-on:click="status = 'lunas'; clearInterval(timer)">Tandai lunas (simulasi)</x-filament::button>
            </div>

            <div x-show="status === 'lunas'" x-cloak x-transition class="mt-4 text-center">
                <x-filament::icon icon="heroicon-o-check-circle" class="mx-auto h-16 w-16 text-emerald-500" />
                <p class="mt-2 font-semibold text-gray-900 dark:text-white">Pembayaran diterima (simulasi)</p>
                <x-filament::link class="mt-2" tag="button" x-on:click="reset()">Ulangi</x-filament::link>
            </div>
        </x-rk.card>
    </div>
</x-filament-panels::page>
