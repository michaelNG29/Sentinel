<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use App\Filament\Widgets\LiveSosCounter;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->globalSearch(true)
            //->sidebarCollapsibleOnDesktop()
            ->sidebarFullyCollapsibleOnDesktop()
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName('Crovia Sentinel')
            ->brandLogo(fn () => asset('images/brand/crovia-logo-light.svg'))
            ->darkModeBrandLogo(fn () => asset('images/brand/crovia-logo-light.svg'))
            ->brandLogoHeight('3rem')
            ->favicon(fn () => asset('images/brand/favicon.svg'))
            ->login()
            ->colors([
                'primary' => Color::Blue,
                'danger' => Color::Rose,
                'gray' => Color::Slate,
            ])
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn () => view('filament.hooks.operation-alert-beep'),
            )
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
                \App\Filament\Widgets\SentinelChart::class,
                \App\Filament\Widgets\StatsOverview::class,
                \App\Filament\Widgets\LiveSosCounter::class,
                \App\Filament\Widgets\IncidentDistributionChart::class,
                \App\Filament\Widgets\IncidentStatusChart::class,
                \App\Filament\Widgets\RiskRegionsChart::class,
                \App\Filament\Widgets\IncidentMapWidget::class,
                \App\Filament\Widgets\CameroonMapWidget::class,
                \App\Filament\Widgets\RealtimeAlerts::class,
                \App\Filament\Widgets\MedicalEmergencyWidget::class,
                \App\Filament\Widgets\MissingPersonsWidget::class,
                \App\Filament\Widgets\NotificationCenter::class,
                \App\Filament\Widgets\RecentActivitiesWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->plugins([
                FilamentShieldPlugin::make(),
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);

            
    }
}
