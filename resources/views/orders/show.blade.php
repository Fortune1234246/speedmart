@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center no-print">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    Vista Previa
                </div>
                <div class="card-body text-center">
                    <p>Así se ve tu orden. Para imprimir el ticket, presiona el botón.</p>
                    <button onclick="window.print()" class="btn btn-dark btn-lg">
                        🖨️ Imprimir Ticket (58mm)
                    </button>
                    <a href="{{ route('orders.history') }}" class="btn btn-link mt-2">Volver al historial</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="ticket" class="ticket-visible">
    <div class="header">
        <h2>SpeedMart</h2>
        <p>San Juan Ostuncalco</p>
        <p>--------------------------------</p>
        <p class="small">Ticket: #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
        <p class="small">Fecha: {{ $order->created_at->format('d/m/Y H:i') }}</p>
        <p class="small">Atendió: {{ $order->user->name }}</p>
        @if($order->table)
            <p class="small">Mesa: {{ $order->table->name }}</p>
        @else
            <p class="small">Para Llevar</p>
        @endif
    </div>

    <p>--------------------------------</p>

    <table class="items">
        <thead>
            <tr>
                <th class="qty">Cant</th>
                <th class="item">Producto</th>
                <th class="price">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->details as $detail)
            <tr>
                <td class="qty">{{ $detail->quantity }}</td>
                <td class="item">{{ $detail->product->name }}</td>
                <td class="price">Q.{{ number_format($detail->quantity * $detail->price, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <p>--------------------------------</p>

    <div class="total">
        <h3>TOTAL: Q.{{ number_format($order->total, 2) }}</h3>
    </div>

    <div class="footer">
        <p>¡Gracias por su compra!</p>
        <p>Wifi: SpeedMart</p>
        <p>Pass: SanJuan2024</p>
    </div>
</div>

<style>
    /* ESTILOS PARA PANTALLA (OCULTAMOS EL TICKET) */
    #ticket {
        display: none; /* Por defecto no se ve en la web */
        background: white;
        width: 300px; /* Solo para previsualizar si quisieras */
        margin: 0 auto;
        padding: 10px;
    }

    /* ESTILOS ESPECÍFICOS PARA IMPRESIÓN */
    @media print {
        /* Ocultar todo lo que no sea el ticket */
        body * {
            visibility: hidden;
        }
        .no-print, .navbar, footer {
            display: none !important;
        }
        
        /* Mostrar solo el ticket y posicionarlo */
        #ticket, #ticket * {
            visibility: visible;
            display: block;
        }
        
        #ticket {
            position: absolute;
            left: 0;
            top: 0;
            width: 58mm; /* ANCHO DE TU PAPEL */
            font-family: 'Courier New', Courier, monospace; /* Fuente tipo ticket */
            font-size: 12px; /* Letra pequeña */
            line-height: 1.2;
        }

        /* Ajustes de márgenes de la impresora */
        @page {
            size: 58mm auto;
            margin: 0; 
        }

        /* Alineación de textos */
        .header, .footer, .total {
            text-align: center;
        }
        .header h2 { margin: 0; font-size: 16px; font-weight: bold; }
        .header p { margin: 2px 0; }
        
        /* Tabla simple sin bordes de bootstrap */
        table.items {
            width: 100%;
            border-collapse: collapse;
        }
        table.items th { text-align: left; border-bottom: 1px dashed black; }
        table.items td { padding-top: 4px; }
        
        /* Columnas */
        .qty { width: 15%; text-align: center; }
        .item { width: 60%; }
        .price { width: 25%; text-align: right; }
    }
</style>
<script>
    // Si la URL tiene ?print=true, imprime automáticamente
    window.onload = function() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('print')) {
            window.print();
            // Opcional: Cerrar la ventana después de imprimir (descomenta si quieres)
            // window.onafterprint = function() { window.close(); };
        }
    }
</script>
@endsection