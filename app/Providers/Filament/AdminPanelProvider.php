<?php

namespace App\Providers\Filament;

use App\Models\Setting;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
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
    // Usamos un try-catch o verificamos si la tabla existe para evitar errores
    // en migraciones o instalaciones nuevas
    $settings = null;
    try {
        $settings = \App\Models\Setting::first();
    } catch (\Exception $e) {
        // Si no hay base de datos o tabla, no pasa nada, se queda en null
    }

    return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName($settings?->app_name ?? 'Filament Default')
            ->font($settings?->font_family ?? 'Inter')
            ->colors([
                'primary' => $settings?->primary_color ?? Color::Amber,
                'secondary' => $settings?->secondary_color ?? Color::Gray,
                'success' => $settings?->success_color ?? Color::Emerald,
                'warning' => $settings?->warning_color ?? Color::Orange,
                'danger' => $settings?->danger_color ?? Color::Rose,
                'info' => $settings?->info_color ?? Color::Sky,
            ])
            ->brandLogo($settings?->logo_path ? asset('storage/' . $settings->logo_path) : null)
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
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
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
