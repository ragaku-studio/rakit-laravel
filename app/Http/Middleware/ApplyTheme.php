<?php

namespace App\Http\Middleware;

use App\Filament\Support\Theme;
use Closure;
use Filament\Support\Facades\FilamentColor;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApplyTheme
{
    /**
     * Swap the panel colours for the theme chosen in this browser.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $theme = Theme::resolve($request->cookie(Theme::COOKIE));

        if ($theme !== Theme::DEFAULT) {
            $palette = Theme::palette($theme);

            FilamentColor::register(['primary' => $palette, 'info' => $palette]);
        }

        return $next($request);
    }
}
