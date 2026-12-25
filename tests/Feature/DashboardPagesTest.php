<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DashboardPagesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string, string}>
     */
    public static function dashboards(): array
    {
        return [
            'analytics' => ['analytics', 'Sessions By Device'],
            'marketing' => ['marketing', 'Featured Campaigns'],
            'crm' => ['crm', 'Estimated Revenue'],
            'saas' => ['saas', 'Conversion Funnel'],
            'sales' => ['sales', 'Revenue Breakdown'],
            'finance' => ['finance', 'Cashflow Overview'],
            'hr' => ['hr', 'Employee Directory'],
        ];
    }

    #[DataProvider('dashboards')]
    public function test_admin_can_open_each_dashboard(string $slug, string $heading): void
    {
        $this->withoutVite();
        config(['admin.emails' => ['admin@example.com']]);

        $this->actingAs(User::factory()->create(['email' => 'admin@example.com']))
            ->get("/admin/{$slug}")
            ->assertOk()
            ->assertSeeText($heading);
    }
}
