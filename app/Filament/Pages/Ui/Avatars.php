<?php

namespace App\Filament\Pages\Ui;

class Avatars extends UiPage
{
    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'ui/avatars';

    protected static ?string $title = 'Avatar';

    protected string $view = 'filament.pages.ui.avatars';
}
