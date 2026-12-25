<?php

namespace App\Filament\Pages\Ui;

class Paginations extends UiPage
{
    protected static ?int $navigationSort = 14;

    protected static ?string $slug = 'ui/pagination';

    protected static ?string $title = 'Pagination';

    protected string $view = 'filament.pages.ui.pagination';
}
