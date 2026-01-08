@extends('layouts.app')

@section('content')
<div class="container">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="font-weight-bold text-dark">Panel de Control SpeedMart</h2>
        <span class="text-muted">{{ date('d/m/Y') }}</span>
    </div>

    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card text-white bg-success shadow h-100">
                <div class="col-md-6 mb-3">
            <div class="card text-white bg-success shadow h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Ingresos de Hoy</h6>
                        <h1 class="display-4 font-weight-bold">{{ number_format($ingresosHoy, 2) }}</h1>
                    </div>
                    
                    <div style="opacity: 0.4;">
                        <span style="font-size: 4rem; font-weight: bold; font-family: serif;">Q</span>
                    </div>
                </div>
            </div>
        </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card text-white bg-info shadow h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Ventas Realizadas</h6>
                        <h1 class="display-4 font-weight-bold">{{ $ordenesHoy }}</h1>
                    </div>
                    <div style="opacity: 0.5;">
                        <svg width="64" height="64" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5zM3.102 4l1.313 7h8.17l1.313-7H3.102zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title text-muted mb-3">Accesos Rápidos</h5>
                    <a href="{{ route('orders.create') }}" class="btn btn-primary btn-lg mr-2">
                        🛒 Nueva Venta (POS)
                    </a>
                    <a href="{{ route('orders.history') }}" class="btn btn-secondary btn-lg mr-2">
                        📜 Ver Historial
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-dark btn-lg">
                        🍔 Editar Menú
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white border-bottom-0">
            <h5 class="mb-0">Actividad Reciente</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>Hora</th>
                        <th>Atendió</th>
                        <th>Mesa</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ultimasOrdenes as $order)
                        <tr>
                            <td>{{ $order->created_at->format('h:i A') }}</td>
                            <td>{{ $order->user->name }}</td>
                            <td>{{ $order->table ? $order->table->name : 'Llevar' }}</td>
                            <td class="font-weight-bold">Q. {{ number_format($order->total, 2) }}</td>
                            <td class="text-right">
                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-light">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">No hay movimientos hoy.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection