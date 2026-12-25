<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        <x-rk.card title="Pie Chart 1">
            <x-rk.donut total="12.5K" :segments="[['label' => 'Desktop', 'value' => 48, 'class' => 'text-primary-600'], ['label' => 'Mobile', 'value' => 33, 'class' => 'text-primary-400'], ['label' => 'Tablet', 'value' => 19, 'class' => 'text-primary-200']]" />
            <x-rk.legend class="mt-4 justify-center" :items="['Desktop' => 'bg-primary-600', 'Mobile' => 'bg-primary-400', 'Tablet' => 'bg-primary-200']" />
        </x-rk.card>
        <x-rk.card title="Pie Chart 2">
            @php($files = [['label' => 'Media', 'value' => 35, 'class' => 'text-emerald-400', 'dot' => 'bg-emerald-400'], ['label' => 'Downloads', 'value' => 59, 'class' => 'text-violet-400', 'dot' => 'bg-violet-400'], ['label' => 'Apps', 'value' => 37, 'class' => 'text-orange-400', 'dot' => 'bg-orange-400'], ['label' => 'Documents', 'value' => 19, 'class' => 'text-warning-400', 'dot' => 'bg-warning-400']])
            <x-rk.donut total="150 GB" label="Used of 720 GB" :segments="$files" />
            <ul class="mt-4 space-y-2 text-sm text-gray-600 dark:text-gray-300">
                @foreach ($files as $file)
                    <li class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full {{ $file['dot'] }}"></span>{{ $file['label'] }}<span class="ms-auto">{{ $file['value'] }} GB</span></li>
                @endforeach
            </ul>
        </x-rk.card>
        <x-rk.card title="Pie Chart 3">
            <x-rk.donut total="13.5M" label="API tokens used" :segments="[['label' => 'Model A', 'value' => 65, 'class' => 'text-primary-500'], ['label' => 'Model B', 'value' => 20, 'class' => 'text-sky-400'], ['label' => 'Model C', 'value' => 15, 'class' => 'text-violet-400']]" />
            <x-rk.legend class="mt-4 justify-center" :items="['Model A' => 'bg-primary-500', 'Model B' => 'bg-sky-400', 'Model C' => 'bg-violet-400']" />
        </x-rk.card>
        <x-rk.card title="Pie Chart 4" subtitle="Pie penuh">
            <x-rk.donut :thickness="54" :segments="[['label' => 'Image', 'value' => 35, 'class' => 'text-primary-900'], ['label' => 'Video', 'value' => 30, 'class' => 'text-primary-600'], ['label' => 'Audio', 'value' => 25, 'class' => 'text-primary-400'], ['label' => 'Documents', 'value' => 10, 'class' => 'text-primary-200']]" />
            <x-rk.legend class="mt-4 justify-center" :items="['Image' => 'bg-primary-900', 'Video' => 'bg-primary-600', 'Audio' => 'bg-primary-400', 'Documents' => 'bg-primary-200']" />
        </x-rk.card>
        <x-rk.card title="Pie Chart 5" subtitle="Setengah lingkaran">
            <x-rk.gauge :segments="[['value' => 35, 'class' => 'text-slate-500'], ['value' => 25, 'class' => 'text-violet-500'], ['value' => 18, 'class' => 'text-violet-300'], ['value' => 12, 'class' => 'text-sky-200'], ['value' => 10, 'class' => 'text-pink-200']]" />
            <x-rk.legend class="mt-4 justify-center" :items="['Email' => 'bg-slate-500', 'Social Media' => 'bg-violet-500', 'Mobile' => 'bg-violet-300', 'Direct' => 'bg-sky-200', 'Other' => 'bg-pink-200']" />
        </x-rk.card>
    </div>
</x-filament-panels::page>
