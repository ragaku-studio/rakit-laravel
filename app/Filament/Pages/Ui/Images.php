<?php

namespace App\Filament\Pages\Ui;

class Images extends UiPage
{
    protected static ?int $navigationSort = 9;

    protected static ?string $slug = 'ui/images';

    protected static ?string $title = 'Images';

    protected string $view = 'filament.pages.ui.images';
}
