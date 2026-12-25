<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        @foreach (['Default Links' => 'hover:underline', 'Colored Links with Underline' => 'underline underline-offset-4'] as $heading => $style)
            <x-rk.card :title="$heading">
                <ul class="space-y-3 text-sm">
                    @foreach (['Primary' => 'text-primary-700 dark:text-primary-300', 'Success' => 'text-emerald-600', 'Danger' => 'text-rose-600', 'Warning' => 'text-warning-700', 'Info' => 'text-sky-600', 'Light' => 'text-gray-500'] as $label => $color)
                        <li><a href="#" x-on:click.prevent class="{{ $color }} {{ $style }}">{{ $label }} Link</a></li>
                    @endforeach
                </ul>
            </x-rk.card>
        @endforeach
    </div>
</x-filament-panels::page>
