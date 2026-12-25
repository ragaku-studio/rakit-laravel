<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ShowcasePagesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string}>
     */
    public static function pages(): array
    {
        $slugs = [];

        foreach (['charts', 'ui', 'indonesia', 'crm', 'tables'] as $section) {
            foreach (glob(__DIR__."/../../resources/views/filament/pages/{$section}/*.blade.php") as $view) {
                $slug = $section.'/'.basename($view, '.blade.php');
                $slugs[$slug] = [$slug];
            }
        }

        return $slugs;
    }

    #[DataProvider('pages')]
    public function test_admin_can_open_each_showcase_page(string $slug): void
    {
        $this->withoutVite();
        config(['admin.emails' => ['admin@example.com']]);

        $this->actingAs(User::factory()->create(['email' => 'admin@example.com']))
            ->get("/admin/{$slug}")
            ->assertOk()
            ->assertSee('fi-page', escape: false);
    }
}
