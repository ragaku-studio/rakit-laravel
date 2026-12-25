<?php

namespace App\Filament\Pages\Forms;

use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FormElements extends DemoFormPage
{
    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'forms/elements';

    protected static ?string $title = 'Form Elements';

    public function form(Schema $schema): Schema
    {
        $services = ['branding' => 'Branding', 'website' => 'Website', 'sosmed' => 'Social media', 'seo' => 'SEO'];

        return $schema
            ->statePath('data')
            ->columns(['lg' => 2])
            ->components([
                Section::make('Input Teks')->schema([
                    TextInput::make('name')->label('Nama')->required()->maxLength(100),
                    TextInput::make('email')->email()->placeholder('nama@contoh.com'),
                    TextInput::make('password')->password()->revealable()->minLength(8),
                    TextInput::make('whatsapp')->label('WhatsApp')->prefix('+62')->tel(),
                    TextInput::make('budget')->prefix('Rp')->numeric()->minValue(0),
                    Textarea::make('notes')->label('Catatan')->rows(3),
                ]),
                Section::make('Pilihan')->schema([
                    Select::make('service')->label('Layanan')->options($services)->searchable(),
                    Select::make('services')->label('Layanan tambahan')->options($services)->multiple(),
                    CheckboxList::make('channels')->label('Channel')->options(['wa' => 'WhatsApp', 'email' => 'Email', 'ig' => 'Instagram'])->columns(3),
                    Radio::make('priority')->label('Prioritas')->options(['low' => 'Santai', 'normal' => 'Normal', 'high' => 'Urgent'])->inline(),
                    ToggleButtons::make('status')->options(['lead' => 'Lead', 'aktif' => 'Aktif', 'selesai' => 'Selesai'])->inline(),
                    Toggle::make('newsletter')->label('Kirim update'),
                    Checkbox::make('agree')->label('Setuju syarat dan ketentuan')->accepted(),
                ]),
                Section::make('Tanggal, Warna, Tag')->schema([
                    DatePicker::make('deadline')->native(false)->displayFormat('j F Y'),
                    ColorPicker::make('brand_color')->label('Warna brand'),
                    TagsInput::make('tags')->placeholder('Tulis lalu Enter'),
                ]),
                Section::make('Upload dan Editor')->schema([
                    FileUpload::make('attachment')->label('Lampiran')->acceptedFileTypes(['image/png', 'image/jpeg', 'application/pdf'])->maxSize(2048)->storeFiles(false),
                    RichEditor::make('brief')->toolbarButtons([['bold', 'italic', 'underline'], ['bulletList', 'orderedList'], ['undo', 'redo']]),
                ]),
            ]);
    }
}
