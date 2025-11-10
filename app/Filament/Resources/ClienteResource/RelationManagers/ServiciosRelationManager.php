<?php

namespace App\Filament\Resources\ClienteResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Forms;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\AttachAction;
use Filament\Tables\Actions\DetachAction;
use Filament\Tables\Actions\CreateAction;

class ServiciosRelationManager extends RelationManager
{
    protected static string $relationship = 'servicios';
    protected static ?string $recordTitleAttribute = 'nombre';

    // Tabla que muestra los servicios vinculados al cliente
    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('nombre')->label('Servicio'),
                TextColumn::make('precio')->label('Precio')->money('COP'),
                // Si tienes campos en pivot: TextColumn::make('pivot.precio')
            ])
            ->headerActions([
                // Adjuntar servicio existente
                AttachAction::make(),

                // Crear nuevo servicio y adjuntarlo automáticamente al cliente
             //   CreateAction::make()
             //       ->form([
             //           Forms\Components\TextInput::make('nombre')->required(),
             //           Forms\Components\TextInput::make('precio')->numeric()->required(),
             //           Forms\Components\Textarea::make('descripcion'),
             //       ]),
            ])
            ->actions([
                DetachAction::make()->label('Desasignar'),
               // Tables\Actions\EditAction::make()->label('Editar')
               //     ->form([
               //         Forms\Components\TextInput::make('nombre')->required(),
               //         Forms\Components\TextInput::make('precio')->numeric()->required(),
               //         Forms\Components\Textarea::make('descripcion'),
               //     ]),
            ])
            ->filters([]);
    }
}
