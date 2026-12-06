<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use CraftForge\FilamentLanguageSwitcher\FilamentLanguageSwitcherPlugin;
use App\Filament\Admin\Widgets\StatsOverview;
use Filament\Navigation\NavigationItem;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('admin')
            ->path('admin')
            ->plugins([
                FilamentLanguageSwitcherPlugin::make()
                    ->locales(['ru', 'en'])
                    ->rememberLocale(),
            ])
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->colors([
                'primary' => '#c8b88a',
                'gray' => Color::Slate,
            ])
            ->profile()
            ->discoverResources(in: app_path('Filament/Admin/Resources'), for: 'App\Filament\Admin\Resources')
            ->discoverPages(in: app_path('Filament/Admin/Pages'), for: 'App\Filament\Admin\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Admin/Widgets'), for: 'App\Filament\Admin\Widgets')
            ->widgets([
                AccountWidget::class,
                StatsOverview::class,
                // FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                \App\Http\Middleware\ApplyLocale::class,
                \App\Http\Middleware\CheckSessionTimer::class,
            ])
            ->navigationItems([
                NavigationItem::make()
                    ->label(fn () => __('filament.to_the_website'))
                    ->url('/')
                    ->icon('heroicon-o-home')
                    ->sort(100), 
            ])
            ->databaseNotificationsPolling('30s')
            ->brandLogo(asset('images/header-logo.webp'))
            ->brandLogoHeight('6rem')
            ->databaseNotifications()
            ->favicon(asset('images/favicon.png'))
            ->authMiddleware([
                Authenticate::class,
                \App\Http\Middleware\CheckAdmin::class,
            ]);

    }
}
