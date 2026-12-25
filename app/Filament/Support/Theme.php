<?php

namespace App\Filament\Support;

use Filament\Support\Colors\Color;

class Theme
{
    public const COOKIE = 'rk_theme';

    public const DEFAULT = 'rakit';

    /**
     * @return array<string, array{label: string, swatch: string, palette: array<int, string>}>
     */
    public static function presets(): array
    {
        return [
            // Nisesa — primary RAKIT
            'rakit' => [
                'label' => 'Biru RAKIT',
                'swatch' => '#13487f',
                'palette' => [
                    50 => '#eef4fb',
                    100 => '#dce9f6',
                    200 => '#b9d3ed',
                    300 => '#8fb6e0',
                    400 => '#5f94cf',
                    500 => '#3a73ba',
                    600 => '#245c9e',
                    700 => '#1a4e8a',
                    800 => '#13487f',
                    900 => '#0d3157',
                    950 => '#081f38',
                ],
            ],
            'ragaku' => [
                'label' => 'Lime Ragaku',
                'swatch' => '#a8e63d',
                'palette' => [
                    50 => '#f7fdea',
                    100 => '#ecfacc',
                    200 => '#dbf59f',
                    300 => '#c4ee6b',
                    400 => '#a8e63d',
                    500 => '#84c41f',
                    600 => '#669c13',
                    700 => '#4e7713',
                    800 => '#405e16',
                    900 => '#365016',
                    950 => '#1b2c06',
                ],
            ],
            'emerald' => ['label' => 'Emerald', 'swatch' => '#059669', 'palette' => Color::Emerald],
            'violet' => ['label' => 'Violet', 'swatch' => '#7c3aed', 'palette' => Color::Violet],
            'rose' => ['label' => 'Rose', 'swatch' => '#e11d48', 'palette' => Color::Rose],
        ];
    }

    /**
     * Turn a cookie value into a preset key or a custom hex colour, falling back to the default.
     */
    public static function resolve(mixed $value): string
    {
        if (is_string($value) && (isset(self::presets()[$value]) || preg_match('/^#[0-9a-f]{6}$/i', $value))) {
            return $value;
        }

        return self::DEFAULT;
    }

    /**
     * @return array<int, string>
     */
    public static function palette(string $theme): array
    {
        return self::presets()[$theme]['palette'] ?? Color::hex($theme);
    }
}
