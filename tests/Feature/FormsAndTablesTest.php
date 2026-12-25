<?php

namespace Tests\Feature;

use App\Filament\Pages\Forms\FormElements;
use App\Filament\Pages\Forms\FormLayout;
use App\Filament\Pages\Tables\DataTables;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FormsAndTablesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->actingAs(User::factory()->create());
    }

    public function test_the_elements_form_validates_its_fields(): void
    {
        Livewire::test(FormElements::class)
            ->call('submit')
            ->assertHasFormErrors(['name' => 'required', 'agree' => 'accepted'])
            ->fillForm(['name' => 'Andi', 'agree' => true])
            ->call('submit')
            ->assertHasNoFormErrors()
            ->assertNotified('Form valid');
    }

    public function test_the_layout_form_renders(): void
    {
        Livewire::test(FormLayout::class)->assertSee('Dua Kolom')->assertSee('Termin');
    }

    public function test_the_data_table_searches_filters_and_sorts(): void
    {
        Livewire::test(DataTables::class)
            ->assertSee('INV-0001')
            ->searchTable('INV-0048')
            ->assertSee('INV-0048')
            ->assertDontSee('INV-0001')
            ->searchTable('')
            ->filterTable('status', 'Batal')
            ->assertSee('INV-0007')
            ->assertDontSee('INV-0001')
            ->resetTableFilters()
            ->sortTable('number', 'desc')
            ->assertSee('INV-0048')
            ->assertDontSee('INV-0001');
    }
}
