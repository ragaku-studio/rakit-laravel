<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        <x-rk.card title="Semi Circle 1">
            <x-rk.gauge :segments="[['value' => 75.55, 'class' => 'text-primary-500']]">
                <x-rk.count value="75.55%" class="font-[Outfit] text-3xl font-bold text-gray-900 dark:text-white" />
            </x-rk.gauge>
        </x-rk.card>
        <x-rk.card title="Semi Circle 2">
            <x-rk.gauge :max="124" :segments="[['value' => 64, 'class' => 'text-primary-600'], ['value' => 28, 'class' => 'text-primary-300'], ['value' => 32, 'class' => 'text-gray-300']]">
                <p class="font-[Outfit] text-3xl font-bold text-gray-900 dark:text-white">124</p><p class="text-xs text-gray-500">Total Job</p>
            </x-rk.gauge>
            <x-rk.legend class="mt-4 justify-center" :items="['64 Active' => 'bg-primary-600', '28 Interview' => 'bg-primary-300', '32 Hired' => 'bg-gray-300']" />
        </x-rk.card>
        <x-rk.card title="Basic Radial">
            <x-rk.radial label="Total" total="62.25%" :rings="[['label' => 'Total', 'value' => 62.25, 'class' => 'text-primary-500']]" />
        </x-rk.card>
        <x-rk.card title="Salary">
            <x-rk.radial :rings="[['label' => 'Engineering', 'value' => 82, 'class' => 'text-primary-800'], ['label' => 'Marketing', 'value' => 64, 'class' => 'text-orange-300'], ['label' => 'Sales', 'value' => 48, 'class' => 'text-violet-300']]" />
        </x-rk.card>
        <x-rk.card title="Multiple">
            <x-rk.radial label="Total" total="62.25%" :rings="[['label' => 'Direct', 'value' => 78, 'class' => 'text-violet-300'], ['label' => 'Organic', 'value' => 66, 'class' => 'text-violet-500'], ['label' => 'Referral', 'value' => 80, 'class' => 'text-slate-400']]" />
        </x-rk.card>
        <x-rk.card title="Custom Angle Circle">
            <x-rk.radial :rings="[['label' => 'Desktop', 'value' => 86, 'class' => 'text-primary-900'], ['label' => 'Mobile', 'value' => 74, 'class' => 'text-primary-700'], ['label' => 'Tablet', 'value' => 80, 'class' => 'text-primary-500'], ['label' => 'Other', 'value' => 45, 'class' => 'text-primary-300']]" />
        </x-rk.card>
    </div>
</x-filament-panels::page>
