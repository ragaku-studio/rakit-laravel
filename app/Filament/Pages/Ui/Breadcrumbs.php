<?php

namespace App\Filament\Pages\Ui;

class Breadcrumbs extends UiPage
{
    protected static ?int $navigationSort = 4;

    protected static ?string $slug = 'ui/breadcrumb';

    protected static ?string $title = 'Breadcrumb';

    protected string $view = 'filament.pages.ui.breadcrumb';
}
