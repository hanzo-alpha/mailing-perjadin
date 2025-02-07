<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Settings\Settings;
use DiogoGPinto\AuthUIEnhancer\AuthUIEnhancerPlugin;
use Filafly\PhosphorIconReplacement;
use Filament\Actions\Action;
use Filament\Enums\ThemeMode;
use Filament\Forms\Components\FileUpload;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Jeffgreco13\FilamentBreezy\BreezyCore;
use Orion\FilamentGreeter\GreeterPlugin;
use Outerweb\FilamentSettings\Filament\Plugins\FilamentSettingsPlugin;
use TomatoPHP\FilamentDocs\FilamentDocsPlugin;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('')
            ->login()
            ->spa()
            ->databaseTransactions()
            ->databaseNotifications()
            ->defaultThemeMode(ThemeMode::Light)
            ->colors([
                'primary' => Color::Purple,
            ])
            ->navigationGroups([
                'Master',
                'Pengaturan'
            ])
            ->plugins([
                GreeterPlugin::make()
                    ->message('Selamat Datang,')
                    ->name(fn() => 'Inces ' . auth()->user()->name)
                    ->action(
                        Action::make('action')
                            ->label('Buat Laporan')
                            ->icon('heroicon-o-document-plus')
                            ->url('/perjadin')
                    )
                    ->sort(-1)
                    ->columnSpan('full'),
                FilamentSettingsPlugin::make()
                    ->pages([
                        Settings::class
                    ]),
                AuthUIEnhancerPlugin::make()
                    ->showEmptyPanelOnMobile(false)
                    ->formPanelPosition('right')
                    ->formPanelWidth('40%')
                    ->formPanelBackgroundColor(Color::Purple, 100)
                    ->emptyPanelBackgroundImageOpacity('40%')
                    ->emptyPanelBackgroundImageUrl(asset('background/playing_video_games-wallpaper-2560x1440.jpg')),
                BreezyCore::make()
                    ->myProfile(
                        hasAvatars: true,
                        slug: 'profil-saya',
                        navigationGroup: 'Pengaturan'
                    )
                    ->avatarUploadComponent(fn() => FileUpload::make('avatar_url')->disk('foto-profil'))
                    ->enableTwoFactorAuthentication(),
                PhosphorIconReplacement::make()->regular(),
            ])
            ->font('Poppins')
            ->favicon(asset('Logo/monogram-hq-1.png'))
            ->brandLogo(asset('Logo/logo-no-background.png'))
            ->darkModeBrandLogo(asset('Logo/mailing-perjadin-high-resolution-logo-grayscale-transparent-1.png'))
            ->brandLogoHeight('2.3 em')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
//                Widgets\AccountWidget::class,
//                Widgets\FilamentInfoWidget::class,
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
            ])
            ->viteTheme('resources/css/filament/admin/theme.css');
    }
}
