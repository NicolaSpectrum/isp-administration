<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Cliente;
use App\Models\Factura;
use Carbon\Carbon;
use Illuminate\Support\Str;

class GenerarFacturas extends Command
{
    protected $signature = 'facturas:generar';
    protected $description = 'Genera facturas diarias para clientes activos, acumulando saldos pendientes';

    public function handle()
    {
        $clientes = Cliente::with(['servicios', 'facturas.pagos'])->get();
        $hoy = Carbon::today();
        $contador = 0;

        foreach ($clientes as $cliente) {
            if ($cliente->servicios->isEmpty()) {
                continue;
            }

            $ultimaFactura = $cliente->facturas()->orderBy('fin_periodo', 'desc')->first();

            if ($ultimaFactura) {
                $fechaProximoPeriodo = Carbon::parse($ultimaFactura->fin_periodo)->addMonth();
                $inicioPeriodo = Carbon::parse($ultimaFactura->fin_periodo);
                $saldoPendienteAnterior = max(0, $ultimaFactura->total - $ultimaFactura->pagos()->sum('monto'));
            } else {
                 $dia = Carbon::parse($cliente->fecha_de_afiliacion)->day;
                 $inicioPeriodo = now()->setDay($dia)->startOfDay();
                 $fechaProximoPeriodo = $inicioPeriodo->copy()->addMonth();
                 $saldoPendienteAnterior = 0;
            }

            //if ($hoy->greaterThanOrEqualTo($fechaProximoPeriodo)) {
                $finPeriodo = $fechaProximoPeriodo;
                $totalServicios = $cliente->servicios->sum('precio');
                $total = $totalServicios + $saldoPendienteAnterior;
                $ultimoNumero = Factura::max('numero_factura') ?? 0;
                $numeroFactura = $ultimoNumero + 1;

                Factura::create([
                    'cliente_id' => $cliente->id,
                    'numero_factura' => str_pad($numeroFactura, 6, '0', STR_PAD_LEFT), // ejemplo: 000001
                    'inicio_periodo' => $inicioPeriodo->format('Y-m-d'),
                    'fin_periodo' => $finPeriodo->format('Y-m-d'),
                    'periodo'=> $finPeriodo->format('Y-m'),
                    'fecha_emision' => $hoy,
                    'total_servicios' => $totalServicios,
                    'saldo_anterior' => $saldoPendienteAnterior,
                    'total' => $total,
                    'saldo_pendiente' => $total,
                    'estado' => 'pendiente',
                ]);

                $contador++;
            
            //}
        }

        $this->info("✅ Se generaron {$contador} facturas.");
    }
}
