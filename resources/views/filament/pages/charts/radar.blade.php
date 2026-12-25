<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        <x-rk.card title="Radar Chart 1">
            <x-rk.radar-chart :axes="['Indonesia', 'Singapore', 'Malaysia', 'Australia', 'Japan', 'India']" :max="10" :series="[['name' => 'Orders', 'values' => [9, 6, 5, 3, 4, 7], 'class' => 'text-primary-500']]" />
        </x-rk.card>
        <x-rk.card title="Radar Chart 2">
            <x-rk.radar-chart :axes="['January', 'February', 'March', 'April', 'May', 'June', 'July']" :max="90" :series="[['name' => 'Desktop', 'values' => [62, 85, 75, 40, 30, 78, 70], 'class' => 'text-primary-500'], ['name' => 'Mobile', 'values' => [78, 60, 40, 22, 68, 45, 55], 'class' => 'text-pink-500']]" />
            <x-rk.legend class="mt-4 justify-center" :items="['Desktop' => 'bg-primary-500', 'Mobile' => 'bg-pink-500']" />
        </x-rk.card>
        <x-rk.card title="Radar Chart 3">
            <x-rk.radar-chart :axes="['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday']" :max="140" :series="[['name' => 'Tickets', 'values' => [20, 100, 40, 30, 80, 80, 25], 'class' => 'text-primary-500']]" />
        </x-rk.card>
    </div>
</x-filament-panels::page>
