<?php

namespace App\Filament\Pages\Tables;

use App\Filament\Support\Rupiah;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * Filament table fed by an array, so search, sort, filter and paging are done here.
 */
class DataTables extends TablePage implements HasActions, HasSchemas, HasTable
{
    use InteractsWithActions;
    use InteractsWithSchemas;
    use InteractsWithTable;

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'tables/data';

    protected static ?string $title = 'Data Tables';

    protected string $view = 'filament.pages.tables.data';

    private const STATUSES = ['Lunas' => 'success', 'Menunggu' => 'warning', 'Batal' => 'danger'];

    public function table(Table $table): Table
    {
        return $table
            ->records(function (?string $search, ?string $sortColumn, ?string $sortDirection, ?array $filters, int $page, int|string $recordsPerPage): LengthAwarePaginator {
                $records = $this->invoices()
                    ->when(filled($search), fn (Collection $rows) => $rows->filter(fn (array $row): bool => str_contains(mb_strtolower($row['number'].' '.$row['client']), mb_strtolower($search))))
                    ->when(filled($filters['status']['value'] ?? null), fn (Collection $rows) => $rows->where('status', $filters['status']['value']))
                    ->when(filled($sortColumn), fn (Collection $rows) => $rows->sortBy($sortColumn, SORT_NATURAL, $sortDirection === 'desc'));

                $perPage = is_int($recordsPerPage) ? $recordsPerPage : max($records->count(), 1);

                return new LengthAwarePaginator($records->forPage($page, $perPage), $records->count(), $perPage, $page);
            })
            ->columns([
                TextColumn::make('number')->label('Nomor')->searchable()->sortable(),
                TextColumn::make('client')->label('Klien')->searchable()->sortable(),
                TextColumn::make('date')->label('Tanggal')->date('j M Y')->sortable(),
                TextColumn::make('amount')->label('Nilai')->formatStateUsing(fn (int $state): string => Rupiah::format($state))->sortable(),
                TextColumn::make('status')->badge()->color(fn (string $state): string => self::STATUSES[$state]),
            ])
            ->filters([
                SelectFilter::make('status')->options(array_combine(array_keys(self::STATUSES), array_keys(self::STATUSES))),
            ])
            ->recordActions([
                Action::make('detail')
                    ->icon('heroicon-o-eye')
                    ->modalHeading(fn (array $record): string => $record['number'])
                    ->modalDescription(fn (array $record): string => $record['client'].' · '.Rupiah::format($record['amount']).' · '.$record['status'])
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup'),
            ])
            ->paginationPageOptions([10, 25, 50])
            ->defaultPaginationPageOption(10);
    }

    /**
     * @return Collection<string, array{number: string, client: string, date: string, amount: int, status: string}>
     */
    private function invoices(): Collection
    {
        $clients = ['Andi Wijaya', 'Citra Lestari', 'Eko Nugroho', 'Fitri Handayani', 'Galih Ramadhan', 'Hana Permata', 'Ilham Akbar', 'Jihan Aulia', 'Kirana Dewi'];
        $statuses = array_keys(self::STATUSES);

        return collect(range(1, 48))->mapWithKeys(fn (int $i): array => [
            "inv-{$i}" => [
                'number' => sprintf('INV-%04d', $i),
                'client' => $clients[$i % count($clients)],
                'date' => now()->startOfYear()->addDays($i * 7)->toDateString(),
                'amount' => 1_500_000 + ($i * 37 % 40) * 250_000,
                'status' => $statuses[$i % 7 === 0 ? 2 : ($i % 3 === 0 ? 1 : 0)],
            ],
        ]);
    }
}
