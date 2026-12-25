<?php

namespace App\Filament\Pages\Forms;

use Filament\Notifications\Notification;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Concerns\RestrictsFileUploadsToSchemaComponents;
use Filament\Schemas\Contracts\HasSchemas;

/**
 * A page with one demo form: submitting validates the input and saves nothing.
 */
abstract class DemoFormPage extends FormPage implements HasSchemas
{
    use InteractsWithSchemas;
    use RestrictsFileUploadsToSchemaComponents;

    protected string $view = 'filament.pages.forms.demo';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function submit(): void
    {
        $this->form->getState();

        Notification::make()
            ->title('Form valid')
            ->body('Ini demo, datanya nggak disimpan.')
            ->success()
            ->send();
    }
}
