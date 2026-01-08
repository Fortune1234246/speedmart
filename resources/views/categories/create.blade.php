@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header">Nueva Categoría</div>
                <div class="card-body">
                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Nombre de la Categoría</label>
                            <input type="text" name="name" class="form-control" placeholder="Ej: Postres, Bebidas..." required>
                        </div>
                        <button type="submit" class="btn btn-success mt-3">Guardar</button>
                        <a href="{{ route('categories.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection