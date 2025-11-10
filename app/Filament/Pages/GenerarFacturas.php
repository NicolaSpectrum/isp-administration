<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use App\Models\Factura;
use App\Models\Cliente;
use Carbon\Carbon;

class GenerarFacturas extends Page implements Tables\Contracts\HasTable
{
    use Tables\Concerns\InteractsWithTable;

    protected static ?string $navigationIcon  = 'heroicon-o-document-text';
    protected static string $view             = 'filament.pages.generar-facturas';
    protected static ?string $navigationGroup = 'Facturación';

    /**
     * Construye la tabla.
     */
    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => $this->facturasPendientesPorCliente())
            ->columns([
                Tables\Columns\TextColumn::make('nombre')
                    ->label('Nombre')
                    ->searchable(),

                Tables\Columns\TextColumn::make('apellido')
                    ->label('Apellido')
                    ->searchable(),

                Tables\Columns\TextColumn::make('ultimo_periodo')
                    ->label('Última Factura')
                    ->date(),

                Tables\Columns\TextColumn::make('saldo_total')
                    ->label('Saldo Pendiente')
                    ->money('COP', true),
            ])
            ->bulkActions([
                Tables\Actions\BulkAction::make('generar')
                    ->label('Generar nuevas facturas')
                    ->color('success')
                    ->icon('heroicon-o-plus-circle')
                    ->action(fn (Collection $records) => $this->generarFacturas($records))
                    ->requiresConfirmation(),
            ])
            ->selectable();
    }

    /**
     * Consulta: clientes que necesitan nueva factura.
     *
     * 1. Agrupa las facturas por cliente.
     * 2. Calcula saldo pendiente total.
     * 3. Filtra clientes cuya última factura terminó hace ≥1 mes
     *    O que no tengan ninguna factura.
     */
    protected function facturasPendientesPorCliente()
    {
        $hoy = Carbon::today();

        // Subconsulta: última fecha de fin_periodo por cliente + saldo acumulado
        $sub = Factura::select(
                'cliente_id',
                DB::raw('MAX(fin_periodo) as ultimo_periodo'),
                DB::raw('SUM(CASE WHEN saldo_pendiente > 0 THEN saldo_pendiente ELSE 0 END) as saldo_total')
            )
            ->groupBy('cliente_id');

        return Cliente::query()
            ->leftJoinSub($sub, 'fact_data', 'clientes.id', '=', 'fact_data.cliente_id')
            ->where(function ($q) use ($hoy) {
                // 👉 Clientes sin facturas
                $q->whereNull('fact_data.ultimo_periodo')
                // 👉 O clientes cuya última factura terminó hace ≥ 1 mes
                ->orWhereDate('fact_data.ultimo_periodo', '<=', $hoy->copy()->subMonth());
            })
            ->with('servicios')
            ->select('clientes.*', 'fact_data.ultimo_periodo', 'fact_data.saldo_total');
    }

    /**
     * Genera nuevas facturas para los clientes seleccionados.
     */
    protected function generarFacturas(Collection $clientes)
    {
        $hoy = Carbon::today();

        foreach ($clientes as $cliente) {
            $ultima = $cliente->facturas()->latest('fin_periodo')->first();

            $inicioPeriodo = $ultima
                ? Carbon::parse($ultima->fin_periodo)->addDay()
                : Carbon::parse($cliente->fecha_de_afiliacion);

            $finPeriodo = $inicioPeriodo->copy()->addMonth()->subDay();

            $saldoAnterior  = $cliente->facturas()->sum('saldo_pendiente');
            $totalServicios = $cliente->servicios->sum('precio');
            $total          = $totalServicios + $saldoAnterior;

            Factura::create([
                'cliente_id'      => $cliente->id,
                'inicio_periodo'  => $inicioPeriodo,
                'fin_periodo'     => $finPeriodo,
                'saldo_anterior'  => $saldoAnterior,
                'total_servicios' => $totalServicios,
                'total'           => $total,
                'saldo_anterior'  => $saldoAnterior,
                'saldo_pendiente' => $total,

                'numero_factura'  => str_pad(Factura::max('numero_factura') + 1, 6, '0', STR_PAD_LEFT),
                'periodo'         => $inicioPeriodo->format('Y-m'),
                'fecha_emision'   => $hoy,

            ]);
        }

        Notification::make()
            ->title('Facturas generadas')
            ->body('Se generaron ' . $clientes->count() . ' facturas.')
            ->success()
            ->send();
    }
}
