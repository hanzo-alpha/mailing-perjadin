<?php

namespace App\Filament\Resources;

use App\Enums\KategoriBiaya;
use App\Enums\StatusPerjadin;
use App\Filament\Resources\PerjadinResource\Pages;
use App\Filament\Resources\PerjadinResource\RelationManagers;
use App\Models\BiayaHarianPerjadin;
use App\Models\Perjadin;
use App\Supports\DateHelper;
use App\Supports\Helpers;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Number;
use KodePandai\Indonesia\Models\City;
use KodePandai\Indonesia\Models\Province;
use PrintFilament\Print\Infolists\Components\PrintComponent;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use pxlrbt\FilamentExcel\Columns\Column;
use Torgodly\Html2Media\Tables\Actions\Html2MediaAction;

class PerjadinResource extends Resource
{
    protected static ?string $model = Perjadin::class;

    protected static ?string $navigationIcon = 'heroicon-o-paper-airplane';
    protected static ?string $label = 'Perjadin';
    protected static ?string $pluralModelLabel = 'Perjalanan Dinas Dalam Negeri';
    protected static ?string $pluralLabel = 'Perjadin';
    protected static ?string $navigationLabel = 'Hitung Perjadin';
    protected static ?string $slug = 'perjadin';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()->schema([
                    Forms\Components\TextInput::make('uuid_perjadin')
                        ->maxLength(255)
                        ->hidden()
                        ->dehydrated()
                        ->default(\Str::uuid()->toString()),
                    Forms\Components\TextInput::make('no_kuitansi')
                        ->label('No. Kuitansi')
                        ->required()
                        ->default(Helpers::generateKodeBarang())
                        ->disabled()
                        ->dehydrated(),
                    Forms\Components\TextInput::make('no_surat_tugas')
                        ->label('No. Surat Tugas')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\DatePicker::make('tgl_surat_tugas')
                        ->label('Tanggal Surat Tugas')
                        ->required()
                        ->default(now())
                        ->displayFormat('d/m/Y')
                        ->format('Y-m-d'),
                    Forms\Components\TextInput::make('tujuan_dinas')
                        ->label('Uraian Kegiatan')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\Select::make('pegawai_id')
                        ->relationship('pegawai', 'nama_pegawai')
                        ->searchable()
                        ->preload()
                        ->optionsLimit(25)
                        ->createOptionForm(PegawaiResource::formPegawai()),
                    Forms\Components\DatePicker::make('start_dinas')
                        ->label('Mulai Dinas')
                        ->required()
                        ->displayFormat('d/m/Y')
                        ->format('Y-m-d')
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn(callable $set, $state) => $set('tgl_pergi', $state)),
                    Forms\Components\DatePicker::make('end_dinas')
                        ->label('Selesai Dinas')
                        ->required()
                        ->displayFormat('d/m/Y')
                        ->format('Y-m-d')
                        ->live(onBlur: true)
                        ->afterStateUpdated(function ($state, callable $set, callable $get) {
                            $date1 = Carbon::parse($state);
                            $date2 = Carbon::parse($get('start_dinas'));
                            $selisih = DateHelper::hitungSelisihHari($date1, $date2);
                            $set('jumlah_hari', $selisih);
                            $set('tgl_pulang', $state);
                        }),
                    Forms\Components\Select::make('provinsi')
                        ->required()
                        ->searchable()
                        ->live(onBlur: true)
                        ->native(false)
                        ->options(Province::pluck('name', 'code'))
                        ->afterStateUpdated(fn($state, callable $set) => $set('kabupaten', null)),
                    Forms\Components\Select::make('kabupaten')
                        ->required()
                        ->searchable()
                        ->live()
                        ->native(false)
                        ->options(function (callable $get) {
                            $kab = City::query()
                                ->where(
                                    'province_code', $get('provinsi'),
                                );

                            return $kab->clone()->pluck('name', 'code');
                        }),
                    Forms\Components\DatePicker::make('tgl_pergi')
                        ->label('Boarding Pass Pergi')
                        ->required()
                        ->format('Y-m-d')
                        ->displayFormat('d/m/Y'),
                    Forms\Components\DatePicker::make('tgl_pulang')
                        ->label('Boarding Pass Pulang')
                        ->required()
                        ->format('Y-m-d')
                        ->displayFormat('d/m/Y'),
                    Forms\Components\TextInput::make('biaya_transportasi')
                        ->numeric()
                        ->default(0),
                    Forms\Components\TextInput::make('biaya_tiket')
                        ->numeric()
                        ->default(0),
                    Forms\Components\TextInput::make('biaya_penginapan')
                        ->numeric()
                        ->live(onBlur: true)
                        ->default(0)
                        ->afterStateUpdated(function ($state, callable $set, callable $get) {
                            $biayaTransportasi = $get('biaya_transportasi');
                            $biayaTiket = $get('biaya_tiket');
                            $biayaPenginapan = $state;

                            $totalBiaya = $biayaTransportasi + $biayaTiket + $biayaPenginapan;

                            $set('jumlah', $totalBiaya);
                        }),
                    Forms\Components\TextInput::make('jumlah_hari')
                        ->numeric()
                        ->default(0)
                        ->disabled()
                        ->dehydrated(),
                    Forms\Components\Select::make('kategori_biaya')
                        ->searchable()
                        ->options(KategoriBiaya::class)
                        ->live(onBlur: true)
                        ->required()
                        ->afterStateUpdated(function ($state, callable $set, callable $get) {
                            $provinsi = (null !== $get('provinsi')) ? $get('provinsi') : null;
                            $kabupaten = (null !== $get('kabupaten')) ? $get('kabupaten') : null;
                            $jumlahBiaya = $get('jumlah');
                            $jumHari = $get('jumlah_hari');
                            $biayaId = BiayaHarianPerjadin::where('provinsi', $provinsi)->first();

                            $harga = match ($state) {
                                'dalam_kota' => $biayaId->dalam_kota,
                                'luar_kota' => $biayaId->luar_kota,
                                'diklat' => $biayaId->diklat
                            };

                            $totalHarga = ($jumHari * $harga) + $jumlahBiaya;

                            $set('total', $totalHarga);


                        }),
                    Forms\Components\TextInput::make('jumlah')
                        ->numeric()
                        ->default(0)
                        ->disabled()
                        ->dehydrated(),
                    Forms\Components\TextInput::make('total')
                        ->numeric()
                        ->default(0)
                        ->disabled()
                        ->dehydrated(),
                    Forms\Components\Select::make('status_perjadin')
                        ->options(StatusPerjadin::class)
                        ->enum(StatusPerjadin::class),
                    Forms\Components\Placeholder::make('terbilang')
                        ->columnSpanFull()
                        ->content(fn(callable $get) => terbilang($get('total'))),
                ])->columns(2)
            ]);
    }

//    public static function infolist(Infolist $infolist): Infolist
//    {
//        return $infolist->schema([
//            \Filament\Infolists\Components\Section::make()
//                ->schema([
//                    TextEntry::make('no_kuitansi')
//                        ->label(false)
//                        ->alignRight()
//                        ->size(TextEntry\TextEntrySize::Large)
//                        ->weight(FontWeight::SemiBold)
//                        ->formatStateUsing(fn(string $state): string => 'NO. ' . $state)
//                        ->columnSpanFull(),
//                    TextEntry::make('no_kuitansi')
//                        ->label(false)
//                        ->alignCenter()
//                        ->size(TextEntry\TextEntrySize::Large)
//                        ->weight(FontWeight::SemiBold)
//                        ->formatStateUsing(fn(string $state): string => 'RINCIAN BIAYA PERJADIN')
//                        ->columnSpanFull(),
//                    TextEntry::make('no_surat_tugas')
//                        ->label('LAMPIRAN SPPD :')
//                        ->alignLeft()
//                        ->size(TextEntry\TextEntrySize::Large)
//                        ->weight(FontWeight::SemiBold)
//                        ->columnSpanFull()
//                        ->formatStateUsing(function (string $state, Model $record): string {
//                            return $state . ' TAHUN ' . $record->tgl_surat_tugas->year . ' ' .
//                                DateHelper::tanggal($record->tgl_surat_tugas->toString());
//                        }),
//                    Grid::make()
//                        ->schema([
//                            TextEntry::make('biaya_transportasi'),
//                            TextEntry::make('biayaHarianPerjadin.dalam_kota'),
//                            TextEntry::make('biaya_tiket'),
//                            TextEntry::make('biaya_penginapan'),
//                        ])
//                        ->columns(3),
//
//                ])->columns(2),
//        ]);
//    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('uuid_perjadin')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('no_kuitansi')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('no_surat_tugas')
                    ->searchable()
                    ->formatStateUsing(function ($record) {
                        return $record->no_surat_tugas.' TAHUN '.$record->tgl_surat_tugas->year.' '.
                            $record->tgl_surat_tugas->format('d M Y');
                    })
                    ->toggleable(isToggledHiddenByDefault: false),
                Tables\Columns\TextColumn::make('tgl_surat_tugas')
                    ->searchable()
                    ->date('d/m/Y')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('start_dinas')
                    ->label('Jadwal Dinas')
                    ->date('d/m/Y')
                    ->sortable()
                    ->alignCenter()
                    ->formatStateUsing(function ($record) {
                        return $record->start_dinas->day.' - '.$record->end_dinas->day.' '.
                            $record->end_dinas->monthName.' '.$record->end_dinas->year.' | '.
                            $record->kab->name;
                    })
                    ->toggleable(isToggledHiddenByDefault: false),
                Tables\Columns\TextColumn::make('tujuan_dinas')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('end_dinas')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('prov.name')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('kab.name')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('pegawai.nama_pegawai')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                Tables\Columns\TextColumn::make('tgl_pergi')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('tgl_pulang')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('biaya_transportasi')
                    ->label('Biaya Transportasi')
                    ->money(currency: 'IDR',locale: 'id')
                    ->sortable()
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('biaya_tiket')
                    ->label('Biaya Tiket')
                    ->money(currency: 'IDR', locale: 'id')
                    ->sortable()
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('biaya_penginapan')
                    ->label('Biaya Penginapan')
                    ->money(currency: 'IDR', locale: 'id')
                    ->sortable()
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('jumlah_hari')
                    ->numeric()
                    ->sortable()
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: false),
                Tables\Columns\TextColumn::make('jumlah')
                    ->label('Jumlah Biaya')
                    ->money(currency: 'IDR',locale: 'id')
                    ->sortable()
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: false),
                Tables\Columns\TextColumn::make('total')
                    ->money(currency: 'IDR', locale: 'id')
                    ->sortable()
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: false),
                Tables\Columns\TextColumn::make('terbilang')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('status_perjadin')
                    ->label('Status')
                    ->alignCenter()
                    ->searchable()
                    ->badge(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status_perjadin')
                    ->options(StatusPerjadin::class)
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\Action::make('cetak')
                    ->label('Cetak Rincian Biaya')
                    ->color('info')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn(Model $record) => route('rincian-biaya', ['id' => $record, 'm' => self::$model]))
                    ->openUrlInNewTab(),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    ExportBulkAction::make('export'),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPerjadins::route('/'),
            'create' => Pages\CreatePerjadin::route('/create'),
            'edit' => Pages\EditPerjadin::route('/{record}/edit'),
            'view' => Pages\ViewPerjadins::route('/{record}/view'),
        ];
    }
}
