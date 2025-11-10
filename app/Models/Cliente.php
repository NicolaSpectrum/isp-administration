<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Cliente extends Model
{

    protected $fillable = [
    'codigo_cliente',
    'cedula',
    'nombre',
    'apellido',
    'correo_electronico',
    'telefono',
    'torre',
    'apartamento',
    'fecha_de_afiliacion',
    'direccion',
    'barrio',
    ];

    public function servicios()
    {
        return $this->belongsToMany(Servicio::class, 'cliente_servicio');
    }

    public function facturas(): HasMany
    {
        return $this->hasMany(Factura::class);
    }
}
