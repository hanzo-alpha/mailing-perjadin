<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PegawaiResource\Pages;
use App\Filament\Resources\PegawaiResource\RelationManagers;
use App\Models\Pegawai;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PegawaiResource extends Resource
{
    protected static ?string $model = Pegawai::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $label = 'Pegawai';
    protected static ?string $navigationLabel = 'Pegawai';
    protected static ?string $pluralLabel = 'Pegawai';
    protected static ?string $modelLabel = 'Pegawai';
    protected static ?string $navigationGroup = 'Master';

    public static function formPegawai(): array
    {
        return [
            Forms\Components\TextInput::make('nama_pegawai')
                ->label('Nama Pegawai')
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('nip_pegawai')
                ->label('NIP Pegawai')
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('norek')
                ->label('No. Rekening')
                ->required()
                ->maxLength(255),
        ];
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_pegawai')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('nip_pegawai')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('norek')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_pegawai')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nip_pegawai')
                    ->searchable(),
                Tables\Columns\TextColumn::make('norek')
                    ->searchable(),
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
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManagePegawais::route('/'),
        ];
    }
}
