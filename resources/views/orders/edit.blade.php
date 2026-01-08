@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8"> <div class="card shadow">
                <div class="card-header bg-warning text-dark font-weight-bold">
                    Editar Orden #{{ $order->id }}
                </div>
                <div class="card-body">
                    <form action="{{ route('orders.update', $order->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <h5 class="mb-3 text-muted">Datos Generales</h5>
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label class="font-weight-bold">Mesa</label>
                                <select name="table_id" class="form-control">
                                    <option value="">-- Para Llevar --</option>
                                    @foreach($tables as $table)
                                        <option value="{{ $table->id }}" {{ $order->table_id == $table->id ? 'selected' : '' }}>
                                            {{ $table->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="font-weight-bold">Estado</label>
                                <select name="status" class="form-control">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pendiente</option>
                                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Pagado</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelado</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="font-weight-bold">Pago</label>
                                <select name="payment_type" class="form-control">
                                    <option value="efectivo" {{ $order->payment_type == 'efectivo' ? 'selected' : '' }}>Efectivo</option>
                                    <option value="tarjeta" {{ $order->payment_type == 'tarjeta' ? 'selected' : '' }}>Tarjeta</option>
                                </select>
                            </div>
                        </div>

                        <hr>

                        <h5 class="mb-3 text-muted">Editar Productos</h5>
                        <div class="alert alert-info py-2">
                            <small>💡 Si pones cantidad <strong>0</strong>, el producto se eliminará de la orden.</small>
                        </div>

                        <table class="table table-bordered table-sm">
                            <thead class="thead-light">
                                <tr>
                                    <th>Producto</th>
                                    <th style="width: 120px;">Precio Unit.</th>
                                    <th style="width: 100px;">Cantidad</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->details as $detail)
                                <tr>
                                    <td class="align-middle">
                                        {{ $detail->product->name }}
                                    </td>
                                    <td class="align-middle">
                                        Q. {{ number_format($detail->price, 2) }}
                                    </td>
                                    <td>
                                        <input type="number" min="0" 
                                               name="quantities[{{ $detail->id }}]" 
                                               class="form-control text-center font-weight-bold" 
                                               value="{{ $detail->quantity }}">
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg btn-block">Guardar Cambios y Recalcular Total</button>
                            <a href="{{ route('orders.history') }}" class="btn btn-secondary btn-block mt-2">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection