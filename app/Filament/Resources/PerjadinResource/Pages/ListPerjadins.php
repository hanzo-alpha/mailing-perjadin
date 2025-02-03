<?php

namespace App\Filament\Resources\PerjadinResource\Pages;

use App\Filament\Resources\PerjadinResource;
use App\Supports\DateHelper;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Number;
use pxlrbt\FilamentExcel\Actions\Pages\ExportAction;
use pxlrbt\FilamentExcel\Columns\Column;
use pxlrbt\FilamentExcel\Exports\ExcelExport;

class ListPerjadins extends ListRecords
{
    protected static string $resource = PerjadinResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportAction::make('export')
                ->color('success')
                ->exports([
                    ExcelExport::make()
                        ->fromTable()
                        ->except(['created_at', 'updated_at', 'deleted_at'])
                        ->withColumns([
                            Column::make('no_kuitansi')->heading('NO. KWITANSI'),
                            Column::make('no_surat_tugas')
                                ->heading('NOMOR / TANGGAL SURAT TUGAS')
                                ->formatStateUsing(function ($state, $record) {
                                    return $state . " TAHUN {$record->tgl_surat_tugas->year}" . ' TANGGAL ' .
                                        DateHelper::tanggal($record->tgl_surat_tugas->toString());
                                }),
                            Column::make('start_dinas')->heading('TUJUAN DINAS')
                                ->formatStateUsing(function ($state, $record) {
                                    return "{$state->day} - {$record->end_dinas->format('d M Y')} / {$record->kab->name}";
                                }),
                            Column::make('pegawai.nama_pegawai')->heading('NAMA PEGAWAI'),
                            Column::make('pegawai.nip_pegawai')->heading('NIP PEGAWAI')
                            ->formatStateUsing(fn($state) => "Nip. " . $state),
                            Column::make('pegawai.nama_bank')->heading('NAMA BANK'),
                            Column::make('pegawai.norek')->heading('NO.REKENING'),
                            Column::make('tgl_pergi')->heading('BOARDING PASS PERGI'),
                            Column::make('tgl_pulang')->heading('BOARDING PASS PULANG'),
                            Column::make('biaya_transportasi')->heading('BIAYA TRANSPORTASI'),
                            Column::make('biaya_tiket')->heading('BIAYA TIKET'),
                            Column::make('biaya_penginapan')->heading('BIAYA PENGINAPAN'),
                            Column::make('jumlah_hari')->heading('HR')->width(8),
                            Column::make('jumlah_hari')->heading('1')
                                ->width(8)
                                ->formatStateUsing(fn ($state) => "hr"),
                            Column::make('jumlah_hari')->heading('2')
                                ->width(8)
                                ->formatStateUsing(fn($state) => 'x')->width(8),
                            Column::make('biaya_harian_perjadian_id')
                                ->heading('NILAI')
                                ->formatStateUsing(function ($state, $record) {
                                    return $record->biayaHarianPerjadin->{$record->kategori_biaya};
                                }),
                            Column::make('jumlah')->heading('JUMLAH')
                                ->formatStateUsing(fn($state, $record) => Number::format($state, 0)),
                            Column::make('total')->heading('TOTAL'),
                            Column::make('terbilang')->heading('TERBILANG'),
                        ]),
                ]),
            Actions\CreateAction::make()
                ->icon('heroicon-o-plus'),
        ];
    }
}
