<?php

namespace Tests\Feature;

use App\Filament\Pages\Indonesia\Invoice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class InvoicePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_totals_follow_the_items_and_ignore_invalid_input(): void
    {
        $this->withoutVite();
        $this->actingAs(User::factory()->create());

        Livewire::test(Invoice::class)
            ->set('items', [['name' => 'Jasa', 'qty' => 2, 'price' => 6_000_000]])
            ->assertSee('Rp13.320.000')
            ->set('luxury', true)
            ->assertSee('Rp13.440.000')
            ->call('addItem')
            ->set('items.1.qty', -3)
            ->set('items.1.price', 1000)
            ->assertSee('Rp13.440.000')
            ->call('removeItem', 0)
            ->assertDontSee('Rp13.440.000');
    }
}
