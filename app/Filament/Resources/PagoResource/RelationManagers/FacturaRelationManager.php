<?php

namespace App\Filament\Resources\FacturaResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\RelationManagers\RelationManager;

class PagosRelationManager extends RelationManager
{
    protected static string $relationship = 'pagos';
    protected static ?string $title = 'Pagos de esta factura';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('monto')
                ->numeric()
                ->prefix('$')
                ->required(),

            Forms\Components\DatePicker::make('fecha_pago')
                ->default(now())
                ->required(),

            Forms\Components\Select::make('metodo_pago')
                ->options([
                    'efectivo' => 'Efectivo',
                    'nequi' => 'Nequi',
                    'bancolombia' => 'Bancolombia',
                    'tranferencia' => 'Tranferencia Otros Bancos',

                ])
                ->default('efectivo')
                ->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('monto')->money('COP'),
                Tables\Columns\TextColumn::make('fecha_pago')->date(),
                Tables\Columns\TextColumn::make('metodo_pago'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
