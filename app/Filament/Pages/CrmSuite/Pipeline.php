<?php

namespace App\Filament\Pages\CrmSuite;

use Livewire\Attributes\Locked;

/**
 * Sales pipeline board on demo data; a reload resets it.
 */
class Pipeline extends CrmPage
{
    public const STAGES = ['prospek' => 'Prospek', 'penawaran' => 'Penawaran', 'negosiasi' => 'Negosiasi', 'deal' => 'Deal', 'batal' => 'Batal'];

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'crm/pipeline';

    protected static ?string $title = 'Pipeline';

    protected string $view = 'filament.pages.crm.pipeline';

    /** @var array<string, array<int, array{id: int, client: string, job: string, value: int}>> */
    #[Locked]
    public array $board = [];

    public function mount(): void
    {
        $deal = fn (int $id, string $client, string $job, int $value): array => compact('id', 'client', 'job', 'value');

        $this->board = [
            'prospek' => [$deal(1, 'Bengkel Maju', 'Website booking', 6_000_000), $deal(2, 'Toko Ilham', 'Foto produk', 2_500_000), $deal(3, 'Dapur Kirana', 'Kelola Instagram', 4_500_000)],
            'penawaran' => [$deal(4, 'Kopi Senja', 'Paket branding', 12_500_000), $deal(5, 'Jihan Florist', 'Toko online', 9_000_000)],
            'negosiasi' => [$deal(6, 'Citra Skincare', 'Rebranding + kemasan', 24_000_000)],
            'deal' => [$deal(7, 'Klinik Sehati', 'Sistem antrean', 36_000_000)],
            'batal' => [],
        ];
    }

    /**
     * Move a deal to a stage, at the given position (end of the column by default).
     */
    public function moveDeal(int $id, string $stage, ?int $position = null): void
    {
        if (! isset(self::STAGES[$stage])) {
            return;
        }

        foreach ($this->board as $from => $deals) {
            $index = array_search($id, array_column($deals, 'id'), true);

            if ($index === false) {
                continue;
            }

            [$deal] = array_splice($this->board[$from], $index, 1);
            $position = max(0, min($position ?? count($this->board[$stage]), count($this->board[$stage])));
            array_splice($this->board[$stage], $position, 0, [$deal]);

            return;
        }
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $totals = array_map(fn (array $deals): int => array_sum(array_column($deals, 'value')), $this->board);

        return [
            'stages' => self::STAGES,
            'totals' => $totals,
            'open' => $totals['prospek'] + $totals['penawaran'] + $totals['negosiasi'],
            'won' => $totals['deal'],
            'count' => array_sum(array_map('count', $this->board)),
        ];
    }
}
