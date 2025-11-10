<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PagoResource\Pages;
use App\Filament\Resources\PagoResource\RelationManagers;
use App\Models\Pago;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;

class PagoResource extends Resource
{
    protected static ?string $model = Pago::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Facturación';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
            Select::make('factura_id')
                ->label('Factura')
                ->relationship('factura', 'numero_factura')
                ->required()
                ->searchable(),

            TextInput::make('monto')
                ->numeric()
                ->prefix('$')
                ->required()
                 ->rule(function (callable $get) {
                    return function ($attribute, $value, $fail) use ($get) {
                    $facturaId = $get('factura_id');
                        if ($facturaId) {
                             $factura = \App\Models\Factura::find($facturaId);
                             if ($factura && $value > $factura->saldo_pendiente) {
                                 $fail('El monto no puede ser mayor al saldo pendiente.');
                             }
                        }
                    };
                 }),

            DatePicker::make('fecha_pago')
                ->default(now())
                ->required(),

            Select::make('metodo_pago')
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

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('factura.numero_factura')->label('Factura'),
                TextColumn::make('factura.cliente.nombre')->label('Cliente'),
                TextColumn::make('monto')->money('COP')->label('Monto'),
                TextColumn::make('fecha_pago')->date()->label('Fecha de pago'),
                TextColumn::make('metodo_pago')->label('Método'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListPagos::route('/'),
            'create' => Pages\CreatePago::route('/create'),
            'edit' => Pages\EditPago::route('/{record}/edit'),
        ];
    }
}
