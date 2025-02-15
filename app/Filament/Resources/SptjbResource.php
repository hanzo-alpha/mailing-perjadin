<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SptjbResource\Pages;
use App\Filament\Resources\SptjbResource\RelationManagers;
use App\Models\Sptjb;
use Awcodes\TableRepeater\Components\TableRepeater;
use Awcodes\TableRepeater\Header;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\MaxWidth;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class SptjbResource extends Resource
{
    protected static ?string $model = Sptjb::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $label = 'SPTJB';
    protected static ?string $navigationLabel = 'Surat SPTJB';
    protected static ?string $modelLabel = 'Surat SPTJB';
    protected static ?string $pluralLabel = 'Surat SPTJB';
    protected static ?string $pluralModelLabel = 'Surat SPTJB';
    protected static ?string $activeNavigationIcon = 'heroicon-s-envelope';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->inlineLabel()
                    ->schema([
                        Forms\Components\TextInput::make('nomor_sptjb')
                            ->label('Nomor SPTJB')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('kode_satker')
                            ->label('Kode Satuan Kerja')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('nama_satker')
                            ->label('Nama Satuan Kerja')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\DatePicker::make('tanggal_dipa')
                            ->label('Tanggal Dipa')
                            ->required(),
                        Forms\Components\TextInput::make('nomor_dipa')
                            ->label('Nomor Dipa')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Select::make('akun_belanja_perjadin_id')
                            ->label('Klasifikasi Anggaran')
                            ->relationship('akunBelanjaPerjadin', 'kode_akun')
                            ->searchable()
                            ->native(false)
                            ->preload()
                            ->optionsLimit(30)
                            ->required(),
                    ])
                    ->columns(1),

                Forms\Components\Section::make('Detail SPTJB')
                    ->schema([
                        TableRepeater::make('detail')
                            ->relationship('detail')
                            ->label(false)
                            ->streamlined()
                            ->headers([
                                Header::make('Kode Akun')
                                    ->align(Alignment::Center)
                                    ->markAsRequired()
                                    ->width('80px'),
                                Header::make('Penerima')
                                    ->align(Alignment::Center)
                                    ->markAsRequired()
                                    ->width('150px'),
                                Header::make('Uraian')
                                    ->align(Alignment::Center)
                                    ->markAsRequired()
                                    ->width('150px'),
                                Header::make('Jumlah')
                                    ->align(Alignment::Center)
                                    ->markAsRequired()
                                    ->width('60px'),
                                Header::make('PPN')
                                    ->align(Alignment::Center)
                                    ->markAsRequired()
                                    ->width('60px'),
                                Header::make('PPH')
                                    ->align(Alignment::Center)
                                    ->markAsRequired()
                                    ->width('60px'),
                                Header::make('Total')
                                    ->align(Alignment::Center)
                                    ->markAsRequired()
                                    ->width('60px'),
                            ])
                            ->renderHeader(true)
                            ->showLabels(false)
                            ->schema([
                                TextInput::make('kode_akun'),
                                TextInput::make('penerima'),
                                Forms\Components\Textarea::make('uraian'),
                                TextInput::make('jumlah'),
                                TextInput::make('ppn'),
                                TextInput::make('pph'),
                                TextInput::make('total'),
                            ])
                            ->columnSpan('full')
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nomor_sptjb')
                    ->label('Nomor SPTJB')
                    ->searchable(),
                Tables\Columns\TextColumn::make('kode_satker')
                    ->label('Kode Satuan Kerja')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('nama_satker')
                    ->label('Nama Satuan Kerja')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tanggal_dipa')
                    ->label('Tanggal Dipa')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('nomor_dipa')
                    ->label('Nomor Dipa')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('akunBelanjaPerjadin.kode_akun')
                    ->label('Klasifikasi Anggaran')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diubah Pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('cetak_sptjb')
                    ->label('Cetak SPTJB')
                    ->icon('heroicon-o-printer')
                    ->url(fn(Model $record) => route('cetak-sptjb',
                        ['id' => $record, 'm' => self::$model])
                    )
                    ->openUrlInNewTab(),
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make()
                        ->modalHeading('Lihat SPTJB')
                        ->modalWidth(MaxWidth::ScreenExtraLarge)
                        ->modalFooterActions([
                            Action::make('Cetak')
                                ->label('Cetak SPTJB')
                                ->icon('heroicon-o-arrow-down-tray')
                                ->url(fn(Model $record) => route('cetak-sptjb',
                                    ['id' => $record, 'm' => self::$model]))
                                ->openUrlInNewTab(),
                        ])
                        ->modalFooterActionsAlignment(Alignment::End)
                        ->closeModalByClickingAway(false)
                        ->closeModalByEscaping(false),
                    Tables\Actions\EditAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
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
            'index' => Pages\ListSptjbs::route('/'),
            'create' => Pages\CreateSptjb::route('/create'),
            'edit' => Pages\EditSptjb::route('/{record}/edit'),
        ];
    }
}
