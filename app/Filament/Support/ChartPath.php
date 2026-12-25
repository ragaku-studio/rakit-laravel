<?php

namespace App\Filament\Support;

class ChartPath
{
    /**
     * Build an SVG path through every value; smooth curves never overshoot a value.
     *
     * @param  array<int, int|float>  $values
     * @return array{line: string, area: string}
     */
    public static function make(array $values, float $max, int $width = 1000, int $height = 200, int $padding = 4, bool $smooth = true): array
    {
        $values = array_values($values);
        $step = count($values) > 1 ? $width / (count($values) - 1) : 0;
        $points = [];

        foreach ($values as $index => $value) {
            $points[] = [
                round($index * $step, 2),
                round($height - $padding - ($value / max($max, 1)) * ($height - 2 * $padding), 2),
            ];
        }

        $line = "M {$points[0][0]} {$points[0][1]}";

        for ($i = 1; $i < count($points); $i++) {
            [$fromX, $fromY] = $points[$i - 1];
            [$toX, $toY] = $points[$i];
            $middle = round(($fromX + $toX) / 2, 2);
            $line .= $smooth ? " C {$middle} {$fromY}, {$middle} {$toY}, {$toX} {$toY}" : " L {$toX} {$toY}";
        }

        $lastX = $points[count($points) - 1][0];

        return [
            'line' => $line,
            'area' => "{$line} L {$lastX} {$height} L 0 {$height} Z",
        ];
    }
}
