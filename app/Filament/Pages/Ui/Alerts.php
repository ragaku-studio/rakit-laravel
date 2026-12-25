<?php

namespace App\Filament\Pages\Ui;

class Alerts extends UiPage
{
    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'ui/alerts';

    protected static ?string $title = 'Alerts';

    protected string $view = 'filament.pages.ui.alerts';
}
