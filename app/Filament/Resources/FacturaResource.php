<?php

namespace App\Filament\Resources;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use App\Filament\Resources\FacturaResource\Pages;
use App\Filament\Resources\FacturaResource\RelationManagers;
use App\Models\Factura;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use App\Services\FacturaPdfService;
use ZipArchive;


class FacturaResource extends Resource
{
    protected static ?string $model = Factura::class;
    protected static ?string $navigationGroup = 'Facturación';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
            Select::make('cliente_id')
                ->label('Cliente')
                ->relationship('cliente', 'apellido')
                ->required()
                ->searchable(),

            TextInput::make('numero_factura')
                ->label('Número de factura')
                ->default(function () {
                    $ultimo = \App\Models\Factura::max('numero_factura');
                    return $ultimo ? $ultimo + 1 : 1;
                })
                ->disabled() 
                ->dehydrated()
                ->required(),

            TextInput::make('periodo')
                ->label('Periodo')
                ->default(now()->format('Y-m'))
                ->required(),
            
            DatePicker::make('fecha_emision')
                ->label('Fecha de emisión')
                ->default(now())
                ->required(),
            DatePicker::make('inicio_periodo')
                ->label('Fecha inicio periodo')
                ->default(now())
                ->required(),
            DatePicker::make('fin_periodo')
                ->label('Fecha fin del periodo')
                ->default(now())
                ->required(),

            TextInput::make('total')
                ->numeric()
                ->prefix('$')
                ->required(),

            TextInput::make('saldo_pendiente')
                ->numeric()
                ->prefix('$')
                ->required(),
            TextInput::make('saldo_anterior')
                ->numeric()
                ->prefix('$')
                ->required(),
            

            Select::make('estado')
                ->options([
                    'pendiente' => 'Pendiente',
                    'parcial' => 'Parcial',
                    'pagada' => 'Pagada',
                ])
                ->default('pendiente')
                ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
            TextColumn::make('numero_factura')->label('Factura'),
            TextColumn::make('cliente.nombre')->label('Cliente')->searchable(),
            TextColumn::make('periodo')->label('Periodo'),
            TextColumn::make('fecha_emision')->date()->label('Fecha')->sortable(),
            TextColumn::make('total')->money('COP')->label('Total'),
            TextColumn::make('saldo_pendiente')->money('COP')->label('Saldo'),
            BadgeColumn::make('estado')
                ->colors([
                    'warning' => 'pendiente',
                    'success' => 'pagada',
                    'danger' => 'parcial',
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Filter::make('pendientes')->query(fn($q) => $q->where('estado', 'pendiente')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                //Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),
                //]),

                Tables\Actions\BulkAction::make('descargar_pdfs')
                ->label('Descargar PDFs')
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
                ->action(function (Collection $records) {
                    $service = app(\App\Services\FacturaPdfService::class);
                    $zipName = 'Comprobantes_' . now()->timestamp . '.zip';
                    $zipPath = storage_path('app/' . $zipName);

                    $zip = new \ZipArchive;
                    if ($zip->open($zipPath, \ZipArchive::CREATE) === TRUE) {
                        foreach ($records as $factura) {
                            // ahora $factura es modelo y generarPdf lo acepta
                            $pdfContent = $service->generarPdf($factura);
                            $zip->addFromString(
                                $factura->cliente->nombre . '_' . $factura->numero_factura . '.pdf',
                                $pdfContent
                            );
                        }
                        $zip->close();
                    }

                    return response()->download($zipPath)->deleteFileAfterSend(true);
                })
                ->requiresConfirmation()
                ->deselectRecordsAfterCompletion(),

            ]);
    }

    public static function getRelations(): array
    {
        return [
             RelationManagers\PagosRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFacturas::route('/'),
            'create' => Pages\CreateFactura::route('/create'),
            'edit' => Pages\EditFactura::route('/{record}/edit'),
        ];
    }
}
