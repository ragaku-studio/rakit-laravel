@php use App\Filament\Support\Rupiah; @endphp

<x-filament-panels::page>
    <div role="note" class="text-xs text-gray-500">Data contoh. Belum tersambung ke WhatsApp, pesan nggak beneran terkirim.</div>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-[18rem_minmax(0,1fr)] 2xl:grid-cols-[18rem_minmax(0,1fr)_16rem]" x-data="{ thread: false }">
        <div x-bind:class="thread && 'max-lg:hidden'">
            <x-rk.card class="!p-3">
                <input type="search" wire:model.live.debounce.250ms="search" placeholder="Cari nama atau usaha" aria-label="Cari percakapan" class="w-full rounded-lg border border-gray-200 bg-transparent px-3 py-2 text-sm dark:border-white/10 dark:text-white" />
                <ul class="mt-2 space-y-1">
                    @forelse ($list as $id => $item)
                        <li wire:key="conversation-{{ $id }}">
                            <button type="button" wire:click="open({{ $id }})" x-on:click="thread = true" @class(['flex w-full items-center gap-3 rounded-xl p-2.5 text-left transition hover:bg-gray-100 dark:hover:bg-white/5', 'bg-primary-50 dark:bg-white/10' => $id === $activeId])>
                                <x-rk.avatar :name="$item['name']" class="shrink-0" />
                                <span class="min-w-0 flex-1">
                                    <span class="flex justify-between gap-2"><span class="truncate text-sm font-semibold text-gray-900 dark:text-white">{{ $item['name'] }}</span><span class="shrink-0 text-[11px] text-gray-500">{{ last($item['messages'])['time'] }}</span></span>
                                    <span class="block truncate text-xs text-gray-500">{{ last($item['messages'])['text'] }}</span>
                                </span>
                                @if ($item['unread'])
                                    <span class="flex h-5 min-w-5 items-center justify-center rounded-full bg-primary-600 px-1.5 text-[11px] font-semibold text-white">{{ $item['unread'] }}</span>
                                @endif
                            </button>
                        </li>
                    @empty
                        <li class="p-4 text-center text-sm text-gray-500">Nggak ada percakapan yang cocok.</li>
                    @endforelse
                </ul>
            </x-rk.card>
        </div>

        <div x-bind:class="thread || 'max-lg:hidden'" class="min-w-0">
            <x-rk.card class="!p-0">
                <div class="flex items-center gap-3 border-b border-gray-200 px-4 py-3 dark:border-white/10">
                    <x-filament::icon-button icon="heroicon-o-arrow-left" color="gray" label="Kembali ke daftar" class="lg:!hidden" x-on:click="thread = false" />
                    <x-rk.avatar :name="$active['name']" />
                    <div><p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $active['name'] }}</p><p class="text-xs text-gray-500">{{ $active['business'] }}</p></div>
                </div>

                <div class="flex h-[26rem] flex-col gap-2 overflow-y-auto bg-gray-50 p-4 dark:bg-white/[0.02]" role="log" x-init="$el.scrollTop = $el.scrollHeight" x-on:message-sent.window="$nextTick(() => $el.scrollTop = $el.scrollHeight)" wire:key="thread-{{ $activeId }}">
                    @foreach ($active['messages'] as $message)
                        <div @class(['max-w-[80%] rounded-2xl px-3.5 py-2 text-sm', 'self-end rounded-br-sm bg-primary-600 text-white' => $message['from'] === 'me', 'self-start rounded-bl-sm bg-white text-gray-800 shadow-xs dark:bg-gray-800 dark:text-gray-100' => $message['from'] !== 'me'])>
                            <p class="break-words whitespace-pre-line">{{ $message['text'] }}</p>
                            <p class="mt-0.5 text-right text-[10px] opacity-70">{{ $message['time'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-gray-200 p-3 dark:border-white/10">
                    <div class="mb-2 flex flex-wrap gap-2">
                        @foreach ($templates as $label => $text)
                            <button type="button" x-on:click="$wire.draft = @js($text); $refs.draft.focus()" class="rounded-full border border-gray-200 px-3 py-1 text-xs text-gray-600 hover:bg-gray-100 dark:border-white/10 dark:text-gray-300 dark:hover:bg-white/5">{{ $label }}</button>
                        @endforeach
                    </div>
                    <form wire:submit="send" class="flex items-end gap-2">
                        <textarea x-ref="draft" wire:model="draft" rows="2" maxlength="1000" aria-label="Tulis pesan" placeholder="Tulis pesan, Enter untuk kirim" x-on:keydown.enter="if (! $event.shiftKey && ! $event.isComposing) { $event.preventDefault(); $wire.send() }" class="w-full resize-none rounded-lg border border-gray-200 bg-transparent px-3 py-2 text-sm dark:border-white/10 dark:text-white"></textarea>
                        <x-filament::button type="submit" icon="heroicon-o-paper-airplane">Kirim</x-filament::button>
                    </form>
                </div>
            </x-rk.card>
        </div>

        <div class="max-2xl:hidden">
            <x-rk.card title="Info Kontak">
                <dl class="space-y-3 text-sm">
                    @foreach (['Usaha' => $active['business'], 'Tahap' => $active['stage'], 'Nilai' => Rupiah::format($active['value'])] as $label => $value)
                        <div><dt class="text-xs text-gray-500">{{ $label }}</dt><dd class="font-semibold text-gray-900 dark:text-white">{{ $value }}</dd></div>
                    @endforeach
                </dl>
            </x-rk.card>
        </div>
    </div>
</x-filament-panels::page>
