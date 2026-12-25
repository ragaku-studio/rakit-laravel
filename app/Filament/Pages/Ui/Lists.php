<?php

namespace App\Filament\Pages\Ui;

class Lists extends UiPage
{
    protected static ?int $navigationSort = 11;

    protected static ?string $slug = 'ui/list';

    protected static ?string $title = 'List';

    protected string $view = 'filament.pages.ui.list';
}
