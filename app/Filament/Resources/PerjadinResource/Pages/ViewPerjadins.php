<?php

namespace App\Filament\Resources\PerjadinResource\Pages;

use App\Filament\Resources\PerjadinResource;
use App\Models\Perjadin;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Database\Eloquent\Model;
use PrintFilament\Print\Infolists\Components\PrintComponent;
use Torgodly\Html2Media\Actions\Html2MediaAction;

class ViewPerjadins extends ViewRecord
{
    protected static string $resource = PerjadinResource::class;
    protected static ?string $model = Perjadin::class;

    protected static ?string $navigationGroup = 'Lihat Data';

    protected function getHeaderActions(): array
    {
        return [
//            Html2MediaAction::make('print')
//                ->scale(2)
//                ->print() // Enable print option
//                ->preview() // Enable preview option
//                ->filename('perjadin') // Custom file name
//                ->savePdf() // Enable save as PDF option
//                ->requiresConfirmation() // Show confirmation modal
//                ->pagebreak('section', ['css', 'legacy'])
//                ->orientation('portrait') // Portrait orientation
//                ->format('a4', 'mm') // A4 format with mm units
//                ->enableLinks() // Enable links in PDF
//                ->margin([0, 50, 0, 50]) // Set custom margins
//                ->content(fn($record) => view('laporan.perjadin', ['model' => $record])), // Set content,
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
