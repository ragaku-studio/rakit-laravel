@php
    use App\Filament\Support\Rupiah;

    $projects = [
        ['client' => 'Andi Wijaya', 'project' => 'Paket branding', 'team' => ['Citra Lestari', 'Eko Nugroho'], 'status' => 'Aktif', 'progress' => 70, 'budget' => 12_500_000],
        ['client' => 'Fitri Handayani', 'project' => 'Sistem antrean', 'team' => ['Galih Ramadhan', 'Hana Permata', 'Ilham Akbar'], 'status' => 'Selesai', 'progress' => 100, 'budget' => 36_000_000],
        ['client' => 'Jihan Aulia', 'project' => 'Toko online', 'team' => ['Kirana Dewi'], 'status' => 'Pending', 'progress' => 20, 'budget' => 9_000_000],
        ['client' => 'Arif Setiawan', 'project' => 'SEO 6 bulan', 'team' => ['Bella Safitri', 'Wahyu Hidayat'], 'status' => 'Batal', 'progress' => 0, 'budget' => 15_000_000],
    ];
    $colors = ['Aktif' => 'info', 'Selesai' => 'success', 'Pending' => 'warning', 'Batal' => 'danger'];
@endphp

<x-filament-panels::page>
    @foreach (['Tabel Sederhana' => '', 'Tabel Bergaris' => '[&_tbody_tr:nth-child(even)]:bg-gray-50 dark:[&_tbody_tr:nth-child(even)]:bg-white/5', 'Tabel Berbingkai' => 'border border-gray-200 dark:border-white/10 [&_td]:border [&_th]:border [&_td]:border-gray-200 [&_th]:border-gray-200 dark:[&_td]:border-white/10 dark:[&_th]:border-white/10'] as $heading => $style)
        <x-rk.card :title="$heading">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[42rem] text-sm {{ $style }}">
                    <thead class="text-left text-xs text-gray-500">
                        <tr class="border-b border-gray-200 dark:border-white/10">
                            @foreach (['Klien', 'Project', 'Tim', 'Status', 'Progres', 'Nilai'] as $column)
                                <th scope="col" class="px-3 py-3 font-medium">{{ $column }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 dark:text-gray-300">
                        @foreach ($projects as $row)
                            <tr class="border-b border-gray-100 last:border-0 dark:border-white/5">
                                <td class="px-3 py-3"><span class="flex items-center gap-3"><x-rk.avatar :name="$row['client']" /><span class="font-semibold text-gray-900 dark:text-white">{{ $row['client'] }}</span></span></td>
                                <td class="px-3 py-3">{{ $row['project'] }}</td>
                                <td class="px-3 py-3"><span class="flex -space-x-2">@foreach ($row['team'] as $member)<x-rk.avatar :name="$member" class="!h-7 !w-7 border-2 border-white !text-[10px] dark:border-gray-900" title="{{ $member }}" />@endforeach</span></td>
                                <td class="px-3 py-3"><x-filament::badge :color="$colors[$row['status']]">{{ $row['status'] }}</x-filament::badge></td>
                                <td class="px-3 py-3"><x-rk.progress :value="$row['progress']" /></td>
                                <td class="px-3 py-3 font-semibold whitespace-nowrap">{{ Rupiah::format($row['budget']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-rk.card>
    @endforeach
</x-filament-panels::page>
