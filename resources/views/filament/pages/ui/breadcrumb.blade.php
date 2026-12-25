<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        <x-rk.card title="Default Breadcrumb">
            <x-filament::breadcrumbs :breadcrumbs="['#home' => 'Home', '#ui' => 'UI Kits', 'Alert']" />
        </x-rk.card>
        @foreach (['With Icon' => ['›', true, false], 'With Ellipsis' => ['›', false, true], 'Slash Divider' => ['/', false, false], 'Dot Divider' => ['•', false, false]] as $heading => [$divider, $withIcon, $ellipsis])
            <x-rk.card :title="$heading">
                <nav aria-label="{{ $heading }}">
                    <ol class="flex flex-wrap items-center gap-2 text-sm text-gray-500">
                        <li class="flex items-center gap-1.5">@if ($withIcon)<x-filament::icon icon="heroicon-o-home" class="h-4 w-4" />@endif Home</li>
                        <li aria-hidden="true">{{ $divider }}</li>
                        <li>UI Kits</li>
                        @if ($ellipsis)
                            <li aria-hidden="true">{{ $divider }}</li>
                            <li>…</li>
                        @endif
                        <li aria-hidden="true">{{ $divider }}</li>
                        <li aria-current="page" class="font-medium text-gray-900 dark:text-white">Alert</li>
                    </ol>
                </nav>
            </x-rk.card>
        @endforeach
    </div>
</x-filament-panels::page>
