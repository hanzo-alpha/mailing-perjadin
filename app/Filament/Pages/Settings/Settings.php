<?php

namespace App\Filament\Pages\Settings;

use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\TextInput;
use Outerweb\FilamentSettings\Filament\Pages\Settings as BaseSettings;

class Settings extends BaseSettings
{
    protected static ?string $navigationGroup = 'Pengaturan';

    public static function getNavigationLabel(): string
    {
        return 'General';
    }


    public function getTitle(): string
    {
        return 'Pengaturan Umum';
    }

    public function schema(): array|\Closure
    {
        return [
            Tabs::make('Pengaturan')
                ->schema([
                    Tabs\Tab::make('Umum')
                        ->schema([
                            TextInput::make('umum.brand_name')
                                ->required(),
                        ]),
                    Tabs\Tab::make('Administrasi')
                        ->schema([
                            TextInput::make('adm.nama_bendahara')
                                ->required(),
                            TextInput::make('adm.jabatan_bendahara')
                                ->required(),
                            TextInput::make('adm.nip_bendahara')
                                ->required(),
                        ])->columns(2),
                ]),
        ];
    }
}
