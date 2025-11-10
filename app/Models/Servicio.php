<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Servicio extends Model
{
   protected $fillable = ['nombre', 'precio', 'descripcion'];


    public function clientes()
    {
        return $this->belongsToMany(Cliente::class, 'cliente_servicio');
    }
}