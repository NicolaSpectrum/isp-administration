<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ClienteResource\Pages;
use App\Filament\Resources\ClienteResource\RelationManagers;
use App\Models\Cliente;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;

class ClienteResource extends Resource
{
    protected static ?string $model = Cliente::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('codigo_cliente')
                    ->label('Documento')
                    ->required(),

                TextInput::make('nombre')
                    ->label('Nombre')
                    ->required(),

                TextInput::make('apellido')
                    ->label('Apellidos')
                    ->required(),

                TextInput::make('correo_electronico')
                    ->label('Correo Electrónico')
                    ->email(),

                TextInput::make('telefono')
                    ->label('Teléfono'),

                TextInput::make('direccion')
                    ->label('Dirección'),

                TextInput::make('barrio')
                    ->label('Barrio'),

                TextInput::make('torre')
                    ->label('Torre'),

                TextInput::make('apartamento')
                    ->label('Apartamento'),

                DatePicker::make('fecha_de_afiliacion')
                    ->label('Fecha de afiliación')
                    ->required()
                    ->default(now()), // ✅ Fecha actual por defecto
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('codigo_cliente')
                    ->label('Cédula')
                    ->searchable(),

                Tables\Columns\TextColumn::make('nombre')
                    ->label('Nombre')
                    ->searchable(),

                Tables\Columns\TextColumn::make('apellido')
                    ->label('Apellido')
                    ->searchable(),

                Tables\Columns\TextColumn::make('correo_electronico')
                    ->label('Correo')
                    ->searchable(),

                Tables\Columns\TextColumn::make('telefono')
                    ->label('Teléfono'),

                Tables\Columns\TextColumn::make('torre'),

                Tables\Columns\TextColumn::make('apartamento'),

                Tables\Columns\TextColumn::make('fecha_de_afiliacion')
                    ->label('Afiliación')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Actualizado')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                //Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),
                //]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\FacturasRelationManager::class,  
            RelationManagers\ServiciosRelationManager::class, 
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClientes::route('/'),
            'create' => Pages\CreateCliente::route('/create'),
            'edit' => Pages\EditCliente::route('/{record}/edit'),
        ];
    }

}
