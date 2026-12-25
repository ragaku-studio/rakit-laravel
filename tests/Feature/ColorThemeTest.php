<?php

namespace Tests\Feature;

use App\Filament\Support\Theme;
use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentColor;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ColorThemeTest extends TestCase
{
    /**
     * @return array<string, array{?string, string}>
     */
    public static function cookies(): array
    {
        return [
            'no cookie' => [null, 'rakit'],
            'preset' => ['ragaku', 'ragaku'],
            'custom colour' => ['#f97316', '#f97316'],
            'unknown value' => ['url(evil)', 'rakit'],
        ];
    }

    #[DataProvider('cookies')]
    public function test_cookie_selects_the_panel_colours(?string $cookie, string $theme): void
    {
        $this->withoutVite();

        if ($cookie !== null) {
            $this->withUnencryptedCookie(Theme::COOKIE, $cookie);
        }

        $this->get('/admin/login')->assertOk();

        $this->assertSame(
            Color::convertToOklch(Theme::palette($theme)[600]),
            FilamentColor::getColors()['primary'][600],
        );
    }
}
