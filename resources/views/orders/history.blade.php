@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            
            <div class="card mb-4 bg-primary text-white shadow">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0">Ventas Registradas</h4>
                        <small>Historial completo de SpeedMart</small>
                    </div>
                    <div class="text-right">
                        <span class="d-block">Total Ingresos</span>
                        <h2 class="mb-0 font-weight-bold">Q. {{ number_format($orders->sum('total'), 2) }}</h2>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white">Últimas Transacciones</div>

                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
    <thead class="thead-light">
        <tr>
            <th># Orden</th>
            <th>Fecha / Hora</th>
            <th>Mesa</th>
            <th>Atendido por</th>
            <th>Total</th>
            <th>Estado</th>
            <th>Ver</th> </tr>
    </thead>
    <tbody>
        @forelse($orders as $order)
        <tr>
            <td class="font-weight-bold">#{{ $order->id }}</td>
            <td>
                {{ $order->created_at->format('d/m/Y') }} <br>
                <small class="text-muted">{{ $order->created_at->format('h:i A') }}</small>
            </td>
            <td>
                @if($order->table)
                    {{ $order->table->name }}
                @else
                    <span class="badge badge-warning">Para Llevar</span>
                @endif
            </td>
            <td>{{ $order->user->name }}</td>
            <td class="font-weight-bold text-success">Q. {{ number_format($order->total, 2) }}</td>
            <td>
                <span class="badge badge-success">Pagado</span>
            </td>
            <td>
                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-primary">
                    Ver Detalle
                </a>
            </td>
            <td>
    <div class="btn-group" role="group">
        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-info text-white" title="Ver Ticket">
            👁️
        </a>
        
        <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-sm btn-warning" title="Editar">
            ✏️
        </a>

        <form action="{{ route('orders.destroy', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás SEGURO de eliminar esta venta? Esto afectará el corte de caja.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger" title="Eliminar">
                🗑️
            </button>
        </form>
    </div>
</td>
        </tr>
        @empty
        @endforelse
    </tbody>
</table>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection