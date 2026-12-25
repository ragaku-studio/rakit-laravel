<?php

namespace Tests\Feature;

use App\Filament\Pages\CrmSuite\Inbox;
use App\Filament\Pages\CrmSuite\Pipeline;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CrmPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->actingAs(User::factory()->create());
    }

    public function test_opening_a_conversation_marks_it_read_and_replies_are_appended(): void
    {
        Livewire::test(Inbox::class)
            ->assertSet('conversations.2.unread', 1)
            ->call('open', 2)
            ->assertSet('conversations.2.unread', 0)
            ->set('draft', '   ')
            ->call('send')
            ->assertCount('conversations.2.messages', 2)
            ->set('draft', '<b>Bisa Kak</b>')
            ->call('send')
            ->assertCount('conversations.2.messages', 3)
            ->assertDontSee('<b>Bisa Kak</b>', escape: false)
            ->assertSet('draft', '');
    }

    public function test_deals_move_between_stages_and_ignore_unknown_targets(): void
    {
        Livewire::test(Pipeline::class)
            ->call('moveDeal', 4, 'deal', 0)
            ->assertSet('board.deal.0.id', 4)
            ->assertCount('board.penawaran', 1)
            ->call('moveDeal', 4, 'gudang')
            ->call('moveDeal', 999, 'batal')
            ->assertCount('board.deal', 2)
            ->assertCount('board.batal', 0);
    }
}
