<?php

namespace App\Filament\Pages\Ui;

class Cards extends UiPage
{
    protected static ?int $navigationSort = 6;

    protected static ?string $slug = 'ui/cards';

    protected static ?string $title = 'Cards';

    protected string $view = 'filament.pages.ui.cards';
}
