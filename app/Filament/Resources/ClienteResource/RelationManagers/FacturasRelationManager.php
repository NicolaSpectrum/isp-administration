<?php
namespace App\Filament\Resources\ClienteResource\RelationManagers;

use Filament\Forms;
use Filament\Tables;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;

class FacturasRelationManager extends RelationManager
{
    protected static string $relationship = 'facturas'; // Nombre de la relación en el modelo Cliente

    public function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('numero_factura')->disabled(),
            Forms\Components\TextInput::make('total')->prefix('$')->disabled(),
            Forms\Components\Select::make('estado')
                ->options([
                    'pendiente' => 'Pendiente',
                    'parcial' => 'Parcial',
                    'pagada' => 'Pagada',
                ]),
        ]);
    }

    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('numero_factura')->label('Factura'),
                TextColumn::make('periodo')->label('Periodo'),
                TextColumn::make('total')->money('COP')->label('Total'),
                TextColumn::make('estado')->badge(),
            ])
            ->filters([]);
    }
}
