<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\StatsOverview;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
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
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(null) // Menggunakan login portal kampus bawaan aplikasi
            ->brandName('Lost & Found Campus UIN SSC')
            ->font('Plus Jakarta Sans', provider: \Filament\FontProviders\LocalFontProvider::class)
            ->renderHook(
                'panels::head.end',
                fn (): string => '<style>select.fi-select-input { background-image: none !important; padding-inline-end: 2rem !important; }</style>',
            )
            ->colors([
                'primary' => [
                    50 => '#E6F2EC',
                    100 => '#cce5d9',
                    200 => '#99cbb3',
                    300 => '#66b28c',
                    400 => '#339866',
                    500 => '#0B5D3B',
                    600 => '#0a5435',
                    700 => '#08432C',
                    800 => '#063221',
                    900 => '#042116',
                    950 => '#02110b',
                ],
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->widgets([
                StatsOverview::class,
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
