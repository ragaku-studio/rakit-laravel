@props(['title', 'columns', 'rows', 'filter' => null])

{{-- A cell is a string, ['badge' => status] or ['name' => ..., 'sub' => ...]. --}}
<x-rk.card :title="$title" x-data="{ search: '', filter: '' }" {{ $attributes }}>
    <x-slot:actions>
        <div class="flex w-full flex-wrap gap-2 sm:w-auto">
            <input type="search" x-model="search" placeholder="Search..." aria-label="Search {{ $title }}" class="min-w-0 flex-1 rounded-lg border border-gray-300 bg-transparent px-3 py-2 text-sm sm:w-56 dark:border-white/10" />
            @if ($filter)
                <select x-model="filter" aria-label="Filter {{ $title }}" class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-white/10 dark:bg-gray-900">
                    <option value="">All</option>
                    @foreach ($filter as $option)
                        <option value="{{ strtolower($option) }}">{{ $option }}</option>
                    @endforeach
                </select>
            @endif
        </div>
    </x-slot:actions>

    <div class="overflow-x-auto">
        <table class="rk-table w-full text-left text-sm">
            <thead>
                <tr class="border-y border-gray-200 dark:border-white/10">
                    @foreach ($columns as $column)
                        <th class="px-3 py-3 text-xs font-medium whitespace-nowrap text-gray-500">{{ $column }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-white/10">
                @foreach ($rows as $row)
                    @php($haystack = strtolower(collect($row)->flatten()->implode('|')))
                    <tr x-show="@js($haystack).includes(search.toLowerCase()) && (! filter || @js('|'.$haystack.'|').includes('|' + filter + '|'))">
                        @foreach ($row as $cell)
                            <td data-label="{{ $columns[$loop->index] }}" class="px-3 py-3.5 text-gray-700 dark:text-gray-300">
                                @if (is_array($cell) && isset($cell['badge']))
                                    <x-rk.badge :status="$cell['badge']" />
                                @elseif (is_array($cell))
                                    <div class="flex items-center gap-3">
                                        <x-rk.avatar :name="$cell['name']" />
                                        <div>
                                            <p class="font-semibold text-gray-900 dark:text-white">{{ $cell['name'] }}</p>
                                            <p class="text-xs text-gray-500">{{ $cell['sub'] }}</p>
                                        </div>
                                    </div>
                                @else
                                    {{ $cell }}
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-rk.card>
