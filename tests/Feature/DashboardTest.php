<?php

namespace Tests\Feature;

use App\Filament\Widgets\RecentOrdersWidget;
use App\Filament\Widgets\StatisticsOverviewWidget;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_listed_admin_sees_the_dashboard(): void
    {
        $this->withoutVite();
        config(['admin.emails' => ['admin@example.com']]);
        $user = User::factory()->create(['email' => 'Admin@example.com']);

        $this->actingAs($user)->get('/admin')
            ->assertOk()
            ->assertSeeText('Monthly Target')
            ->assertSeeText('Recent Orders');
    }

    public function test_unlisted_user_is_forbidden_outside_local(): void
    {
        config(['admin.emails' => ['admin@example.com']]);

        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public function test_recent_orders_can_be_filtered_by_status(): void
    {
        Livewire::test(RecentOrdersWidget::class)
            ->call('setStatusFilter', 'pending')
            ->assertSee('Apple Watch Ultra')
            ->assertDontSee('MacBook Pro')
            ->call('setStatusFilter', 'unknown')
            ->assertSet('statusFilter', 'pending');
    }

    public function test_statistics_tab_only_accepts_known_tabs(): void
    {
        Livewire::test(StatisticsOverviewWidget::class)
            ->call('setTab', 'revenue')
            ->assertSet('activeTab', 'revenue')
            ->call('setTab', 'unknown')
            ->assertSet('activeTab', 'revenue');
    }
}
