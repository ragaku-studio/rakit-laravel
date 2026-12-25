<?php

namespace App\Filament\Pages\Forms;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;

class FormLayout extends DemoFormPage
{
    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'forms/layout';

    protected static ?string $title = 'Form Layout';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Dua Kolom')->description('Section dengan grid')->columns(['md' => 2])->schema([
                    TextInput::make('first_name')->label('Nama depan'),
                    TextInput::make('last_name')->label('Nama belakang'),
                    Fieldset::make('Alamat')->columnSpanFull()->columns(['md' => 3])->schema([
                        TextInput::make('city')->label('Kota'),
                        TextInput::make('province')->label('Provinsi'),
                        TextInput::make('postcode')->label('Kode pos')->maxLength(5),
                    ]),
                ]),
                Tabs::make('Profil Usaha')->tabs([
                    Tab::make('Umum')->icon('heroicon-o-building-storefront')->schema([TextInput::make('business')->label('Nama usaha')]),
                    Tab::make('Pajak')->icon('heroicon-o-receipt-percent')->schema([TextInput::make('npwp')->label('NPWP')]),
                    Tab::make('Catatan')->icon('heroicon-o-pencil')->schema([Textarea::make('note')->label('Catatan')]),
                ]),
                Wizard::make([
                    Step::make('Klien')->schema([TextInput::make('client')->label('Nama klien')]),
                    Step::make('Project')->schema([
                        Select::make('package')->label('Paket')->options(['basic' => 'Basic', 'pro' => 'Pro']),
                        DatePicker::make('start')->label('Mulai'),
                    ]),
                    Step::make('Termin')->schema([
                        Repeater::make('terms')->label('Termin pembayaran')->columns(2)->defaultItems(2)->maxItems(6)->schema([
                            TextInput::make('label')->label('Keterangan'),
                            TextInput::make('percent')->label('Persen')->numeric()->suffix('%')->minValue(0)->maxValue(100),
                        ]),
                    ]),
                ]),
            ]);
    }
}
