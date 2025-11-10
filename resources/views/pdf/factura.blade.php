<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante #{{ $factura->numero }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #333;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }
        .invoice {
            padding: 20px;
        }
        .header,
        .footer {
            width: 100%;
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #031490ff;
        }
        .company, .client {
            width: 48%;
            display: inline-block;
            vertical-align: top;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        .details-table th,
        .details-table td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        .details-table th {
            background-color: #f2f2f2;
            text-align: left;
        }
        .totals {
            margin-top: 20px;
            text-align: right;
        }
        .qr-codes {
            
            text-align: center;
        }
        .line {
            border-top: 2px solid #031490ff;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="invoice">

        <!-- Encabezado -->
        <div class="header">
            <h1>Amazon Telecomunicaciones</h1>
            <p><strong> Comprobante Número:</strong> {{ $factura->id }}</p>
            
        </div>

        
        <div class="line"></div>


        <p><strong> Periodo {{ $factura->periodo }}</strong><br>
        {{ $factura->inicio_periodo->format('d/m/Y') }} - {{ $factura->fin_periodo->format('d/m/Y') }}<br>
        <strong>Fecha de expedición:</strong> {{ $factura->fecha_emision->format('d/m/Y') }}</p>
        
        <div class="line"></div>

        <!-- Datos proveedor / cliente -->
        <div class="company">
            <h3>Proveedor</h3>
            <p><strong>AMAZON TELECOMUNICACIONES</strong><br>
               NIT: 7704011<br>
               Calle 70 No 2 w - 02, Balcones de los Hayuelos, Neiva, Huila<br>
               amazontelecomunicacionesneiva@gmail.com<br>
               3225596408</p>
        </div>

        <div class="client">
            <h3>Cliente</h3>
            <p><strong>{{ $factura->cliente->nombre }} {{ $factura->cliente->apellido}} </strong><br>
               {{ $factura->cliente->codigo_cliente }} <br>
               {{ $factura->cliente->direccion }} , {{ $factura->cliente->barrio}}, {{ $factura->cliente->torre }}, {{ $factura->cliente->apartamento }} <br>
               {{ $factura->cliente->correo_electronico}}<br>
               {{ $factura->cliente->telefono }}</p>
        </div>

        <!-- Tabla de detalles -->
        <table class="details-table">
            <thead>
                <tr>
                    <th>Servicios</th>
                    <th>Descripción</th>
                    <th>Precio Unitario</th>
                    
                </tr>
            </thead>
            <tbody>
                @foreach($factura->cliente->servicios as $servicio)
                    <tr>
                        <td>{{ $servicio->nombre }}</td>
                        <td>{{ $servicio->descripcion }}</td>
                        <td>${{ number_format($servicio->precio, 2) }}</td>
                    </tr>
                @endforeach
                @if($factura->saldo_anterior > 0)
                    <tr>
                        <td>Saldo Pendiente</td>
                        <td>Saldo Pendiente Facturas Anteriores</td>
                        <td>${{ number_format($factura->saldo_anterior, 2) }}</td>
                    </tr>
                @endif
            </tbody>
        </table>

        <!-- Totales -->
        <div class="totals">
            <h3><strong>Total:</strong> ${{ number_format($factura->total, 2) }}</h3>
        </div>

       <!-- Códigos QR -->
       <div class="qr-codes">
        <h3>Métodos de pago</h3><br>
            <table style="width:100%; text-align:center; border:none; margin-top:10px;">
                <tr>
                    <td style="border:none; width:50%; vertical-align:top;">
                        <img src="{{ public_path('images/qr1.png') }}" alt="QR 1" style="width:150px;">
                        <p>Ahorros Bancolombia: 457-000006-79</p>
                    </td>
                    <td style="border:none; width:50%; vertical-align:top;">
                        <img src="{{ public_path('images/qr2.png') }}" alt="QR 2" style="width:150px;">
                        <p>Nequi / Daviplata: 3225596408</p>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Pie de página -->
        <div class="footer">
            <p>Gracias por su compra</p>
            <p>Sistema desarrollado y soportado por Nicolas Spectrum - Whatsapp: 3164054975</p>
        </div>

    </div>
</body>
</html>
