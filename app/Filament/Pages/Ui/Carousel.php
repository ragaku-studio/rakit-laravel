<?php

namespace App\Filament\Pages\Ui;

class Carousel extends UiPage
{
    protected static ?int $navigationSort = 7;

    protected static ?string $slug = 'ui/carousel';

    protected static ?string $title = 'Carousel';

    protected string $view = 'filament.pages.ui.carousel';
}
