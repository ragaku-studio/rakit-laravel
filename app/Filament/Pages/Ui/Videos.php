<?php

namespace App\Filament\Pages\Ui;

class Videos extends UiPage
{
    protected static ?int $navigationSort = 21;

    protected static ?string $slug = 'ui/videos';

    protected static ?string $title = 'Videos';

    protected string $view = 'filament.pages.ui.videos';
}
