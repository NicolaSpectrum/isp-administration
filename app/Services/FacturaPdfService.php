<?php

namespace App\Services;

use App\Models\Factura;
use Barryvdh\DomPDF\Facade\Pdf;

class FacturaPdfService
{
    public function generarPdf(Factura $factura): string
    {
        // Asegura que las relaciones estén cargadas
        $factura->load(['cliente.servicios', 'pagos']);

        return Pdf::loadView('pdf.factura', [
            'factura' => $factura,
        ])->output(); // devolvemos el contenido binario
    }
}

