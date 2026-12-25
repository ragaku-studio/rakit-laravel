<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        @php($items = ['Riset kebutuhan klien', 'Susun wireframe', 'Desain UI', 'Development', 'Deploy dan serah terima'])
        @php($box = 'divide-y divide-gray-200 rounded-lg border border-gray-200 text-sm text-gray-700 dark:divide-white/10 dark:border-white/10 dark:text-gray-300')
        @foreach (['Unordered List' => 'bullet', 'Ordered List' => 'number', 'List With Icon' => 'icon', 'List with Checkbox' => 'checkbox', 'List with Radio' => 'radio'] as $heading => $type)
            <x-rk.card :title="$heading">
                <ul class="{{ $box }}">
                    @foreach ($items as $item)
                        <li>
                            <label class="flex items-center gap-3 px-4 py-2.5">
                                @if ($type === 'bullet') <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                                @elseif ($type === 'number') <span>{{ $loop->iteration }}.</span>
                                @elseif ($type === 'icon') <x-filament::icon icon="heroicon-o-check-circle" class="h-4 w-4 text-primary-600" />
                                @else <input type="{{ $type }}" name="demo-{{ $type }}" @checked($loop->first && $type === 'radio') class="border-gray-300 text-primary-700 {{ $type === 'checkbox' ? 'rounded' : '' }}" />
                                @endif
                                {{ $item }}
                            </label>
                        </li>
                    @endforeach
                </ul>
            </x-rk.card>
        @endforeach
        <x-rk.card title="List With Button" x-data="{ active: 'Inbox' }">
            <ul class="{{ $box }} overflow-hidden">
                @foreach (['Inbox' => 'heroicon-o-inbox', 'Sent' => 'heroicon-o-paper-airplane', 'Drafts' => 'heroicon-o-envelope', 'Trash' => 'heroicon-o-trash'] as $label => $icon)
                    <li><button type="button" x-on:click="active = '{{ $label }}'" x-bind:class="active === '{{ $label }}' && 'bg-primary-50 text-primary-800 dark:bg-white/10 dark:text-white'" class="flex w-full items-center gap-3 px-4 py-2.5 text-left transition hover:bg-gray-50 dark:hover:bg-white/5"><x-filament::icon :icon="$icon" class="h-4 w-4" />{{ $label }}</button></li>
                @endforeach
            </ul>
        </x-rk.card>
    </div>
</x-filament-panels::page>
