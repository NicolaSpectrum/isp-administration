<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    use HasFactory;

    protected $fillable = [
        'factura_id',
        'monto',
        'fecha_pago',
        'metodo_pago',
    ];

    public function factura()
    {
        return $this->belongsTo(Factura::class);
    }

    protected static function booted(): void
    {
        static::created(function (Pago $pago) {
            // Descontar el monto del saldo pendiente
            $factura = $pago->factura;

            if ($factura) {
                // Evitar saldo negativo
                $nuevoSaldo = max(0, $factura->saldo_pendiente - $pago->monto);
                $factura->update(['saldo_pendiente' => $nuevoSaldo , 'estado' => 'parcial']);
                if($factura->saldo_pendiente==0){
                    $factura->update(['estado' => 'pagada']);
                }
            }
        });

        static::deleted(function (Pago $pago) {
            
            $factura = $pago->factura;

            if ($pago->factura) {
                $nuevoSaldo = $pago->factura->saldo_pendiente + $pago->monto;
                $pago->factura->update(['saldo_pendiente' => $nuevoSaldo]);
            }
            if($factura->saldo_pendiente==$factura->total){
                    $factura->update(['estado' => 'pendiente']);
                }
        });

        static::updating(function (Pago $pago) {
            // monto original antes de guardarse el nuevo
            $factura = $pago->factura;
            $montoOriginal = $pago->getOriginal('monto');

            if ($factura && $montoOriginal !== $pago->monto) {
                // si aumentó, hay que restar menos (es decir, sumar la diferencia)
                // si disminuyó, hay que restar más (restar la diferencia negativa)
                $diferencia = $montoOriginal - $pago->monto;

                $nuevoSaldo = $factura->saldo_pendiente + $diferencia;

                // nunca negativo
                $factura->update([
                    'saldo_pendiente' => max(0, $nuevoSaldo),
                    'estado' => 'parcial',
                ]);
            }
            if($factura->saldo_pendiente==$factura->total){
                    $factura->update(['estado' => 'pendiente']);
            }

            if($factura->saldo_pendiente==0){
                    $factura->update(['estado' => 'pagada']);
            }


        });
    }
}

