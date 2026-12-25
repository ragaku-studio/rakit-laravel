<?php

namespace App\Filament\Pages\Ui;

class Notifications extends UiPage
{
    protected static ?int $navigationSort = 13;

    protected static ?string $slug = 'ui/notifications';

    protected static ?string $title = 'Notification';

    protected string $view = 'filament.pages.ui.notifications';
}
