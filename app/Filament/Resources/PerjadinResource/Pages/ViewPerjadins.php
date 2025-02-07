<?php

namespace App\Filament\Resources\PerjadinResource\Pages;

use App\Filament\Resources\PerjadinResource;
use App\Models\Perjadin;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Database\Eloquent\Model;
use TomatoPHP\FilamentDocs\Filament\Actions\DocumentAction;
use TomatoPHP\FilamentDocs\Services\Contracts\DocsVar;
use Torgodly\Html2Media\Actions\Html2MediaAction;

class ViewPerjadins extends ViewRecord
{
    protected static string $resource = PerjadinResource::class;
    protected static ?string $model = Perjadin::class;

    protected static ?string $navigationGroup = 'Lihat Data';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetak')
                ->label('Cetak Rincian Biaya')
                ->color('info')
                ->icon('heroicon-o-arrow-down-tray')
                ->url(fn(Model $record) => route('rincian-biaya', ['id' => $record, 'm' => self::$model]))
                ->form([
                    Section::make()
                        ->schema([
                            TextInput::make('tgl'),
                        ]),
                ])
                ->openUrlInNewTab(),
            Actions\EditAction::make(),
        ];
    }
}
