<?php

namespace App\Filament\Pages\Ui;

class Badges extends UiPage
{
    protected static ?int $navigationSort = 3;

    protected static ?string $slug = 'ui/badge';

    protected static ?string $title = 'Badge';

    protected string $view = 'filament.pages.ui.badge';
}
