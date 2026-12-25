<?php

namespace App\Filament\Pages\Tables;

class BasicTables extends TablePage
{
    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'tables/basic';

    protected static ?string $title = 'Basic Tables';

    protected string $view = 'filament.pages.tables.basic';
}
