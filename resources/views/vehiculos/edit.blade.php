@extends('layout')

@section('content')
    <h3>Editar Vehículo: {{ $vehiculo->marca }} {{ $vehiculo->modelo }}</h3>

    @if ($errors->any())
        <div class="alert alert-error">
            <strong>¡Ups!</strong> Verifica los errores.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('vehiculos.update', $vehiculo->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="marca">Marca:</label>
            <input type="text" name="marca" value="{{ $vehiculo->marca }}">
        </div>

        <div class="form-group">
            <label for="modelo">Modelo:</label>
            <input type="text" name="modelo" value="{{ $vehiculo->modelo }}">
        </div>

        <div style="display: flex; gap: 20px;">
            <div class="form-group" style="flex: 1;">
                <label for="anio">Año:</label>
                <input type="number" name="anio" value="{{ $vehiculo->anio }}">
            </div>

            <div class="form-group" style="flex: 1;">
                <label for="color">Color:</label>
                <input type="text" name="color" value="{{ $vehiculo->color }}">
            </div>
        </div>

        <div class="form-group">
            <label for="placa">Placa:</label>
            <input type="text" name="placa" value="{{ $vehiculo->placa }}">
        </div>

        <div class="form-group">
            <label for="precio">Precio:</label>
            <input type="number" step="0.01" name="precio" value="{{ $vehiculo->precio }}">
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-editar">Actualizar Vehículo</button>
            <a href="{{ route('vehiculos.index') }}" class="btn btn-cancelar">Cancelar</a>
        </div>
    </form>
@endsection