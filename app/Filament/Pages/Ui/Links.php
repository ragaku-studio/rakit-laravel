<?php

namespace App\Filament\Pages\Ui;

class Links extends UiPage
{
    protected static ?int $navigationSort = 10;

    protected static ?string $slug = 'ui/links';

    protected static ?string $title = 'Links';

    protected string $view = 'filament.pages.ui.links';
}
