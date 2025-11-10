<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Cliente;
use App\Models\Servicio;

class ImportClientesFromJson extends Command
{
    protected $signature = 'import:clientes';
    protected $description = 'Importar clientes y servicios desde JSON preprocesado';

    public function handle()
    {
        $path = storage_path('app/data/clientes.json');

        if (!file_exists($path)) {
            $this->error("El archivo no existe en: {$path}");
            return 1;
        }

        $json = json_decode(file_get_contents($path), true);

        if (!$json) {
            $this->error("El JSON está vacío o es inválido.");
            return 1;
        }

        foreach ($json as $item) {
            // ✅ Generar ID inteligente
            $idFinal = !empty($item['cedula']) ? $item['cedula'] : (!empty($item['id']) ? $item['id'] : Str::uuid());

            // ✅ Preprocesar datos del cliente
            $cliente = Cliente::updateOrCreate(
                ['codigo_cliente' => $idFinal], // usamos una columna extra para el ID externo
                [
                    'nombre' => trim($item['nombre'] ?? ''),
                    'apellido' => trim($item['apellido'] ?? ''),
                    'correo_electronico' => $item['correo_electronico'] ?: null,
                    'telefono' => $item['telefono'] ?: null,
                    'torre' => $item['direccion']['Torre'] ?? '',
                    'apartamento' => $item['direccion']['Apartamento'] ?? '',
                    'fecha_de_afiliacion' => !empty($item['fecha_de_afiliacion']) ? $item['fecha_de_afiliacion'] : now()->toDateString(),
                    'direccion' => "calle 70 2W - 02",
                    'barrio' => "Balcones de los Hayuelos",
                ]
            );

            if (!$cliente || !$cliente->id) {
                $this->error("No se pudo crear el cliente: {$item['nombre']} {$item['apellido']}");
                continue;
            }


            // ✅ Procesar servicios
            foreach ($item['servicios'] as $srv) {
                $servicio = Servicio::firstOrCreate(
                    ['nombre' => $srv['nombre']],
                    [
                        'precio' => $srv['precio'] ?? 0,
                        'descripcion' => $srv['descripcion'] ?? 'Internet fibra optica convenio 1'
                    ]
                );

                // Relacionar cliente con servicio (tabla pivote)
                $cliente->servicios()->syncWithoutDetaching([$servicio->id]);
            }
        }

        $this->info("Importación completada con éxito.");
        return 0;
    }
}
