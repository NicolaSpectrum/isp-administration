<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Factura extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'numero_factura',
        'periodo',
        'fecha_emision',
        'total',
        'saldo_pendiente',
        'estado',
        'inicio_periodo',
        'fin_periodo',
        'saldo_anterior',
    ];

    protected $casts = [
        'inicio_periodo' => 'date',
        'fin_periodo'    => 'date',
        'created_at'     => 'datetime',
        'updated_at'     => 'datetime',
        'fecha_emision'  => 'date',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function servicios()
    {
        return $this->belongsToMany(Servicio::class, 'factura_servicio')->withPivot('precio')->withTimestamps();
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class);
    }

    public function scopePendientes($query)
    {
    return $query->where('saldo_pendiente', '>', 0);
    }
     
}