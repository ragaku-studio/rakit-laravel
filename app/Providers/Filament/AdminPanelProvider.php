<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Dashboard;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Enums\Width;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\View\View;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName(config('app.name', 'RAKIT Laravel'))
            ->brandLogo(asset('images/brand/full-logo-colored.svg'))
            ->darkModeBrandLogo(asset('images/brand/full-logo-white.svg'))
            ->brandLogoHeight('2rem')
            ->favicon(asset('images/brand/logo-sm-colored.svg'))
            ->font('DM Sans')
            ->colors([
                // Nisesa — Primary RAKIT (#13487F)
                'primary' => [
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
                // Mening — Neutral/Surface RAKIT
                'gray' => [
                    50 => '#fafbfe',
                    100 => '#f4f6fb',
                    200 => '#e9edf5',
                    300 => '#d8dfec',
                    400 => '#aab6cb',
                    500 => '#8f9db3',
                    600 => '#6f7d91',
                    700 => '#4f5968',
                    800 => '#3b434f',
                    900 => '#2f353f',
                    950 => '#1b2028',
                ],
                // Subawa — Warning / Highlight Accent RAKIT (#F3B41B)
                'warning' => [
                    50 => '#fff8e6',
                    100 => '#fdefc2',
                    200 => '#fbe08a',
                    300 => '#f8cf4f',
                    400 => '#f5c22e',
                    500 => '#f3b41b',
                    600 => '#d99e16',
                    700 => '#b88512',
                    800 => '#93690e',
                    900 => '#6e4e0a',
                    950 => '#453006',
                ],
                'info' => [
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
            ])
            ->navigationGroups([
                NavigationGroup::make('Dashboard')->icon('heroicon-o-squares-2x2'),
                NavigationGroup::make('Charts')->icon('heroicon-o-chart-pie')->collapsed(),
                NavigationGroup::make('UI Elements')->icon('heroicon-o-puzzle-piece')->collapsed(),
            ])
            ->renderHook(
                PanelsRenderHook::TOPBAR_LOGO_AFTER,
                fn (): View => view('filament.topbar.search'),
            )
            ->renderHook(
                PanelsRenderHook::USER_MENU_BEFORE,
                fn (): View => view('filament.topbar.theme-toggle'),
            )
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('16.5rem')
            ->maxContentWidth(Width::Full)
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->spa()
            ->unsavedChangesAlerts()
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString(
                    '<link rel="preconnect" href="https://fonts.bunny.net">'
                    .'<link href="https://fonts.bunny.net/css?family=outfit:500,600,700&display=swap" rel="stylesheet">'
                ),
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
