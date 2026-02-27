@extends('layout')

@section('content')
    <h3>Registrar Nuevo Vehículo</h3>

    @if ($errors->any())
        <div class="alert alert-error">
            <strong>¡Ups!</strong> Hubo problemas con los datos ingresados.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('vehiculos.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label for="marca">Marca:</label>
            <input type="text" name="marca" placeholder="Ej: Nissan" value="{{ old('marca') }}">
        </div>

        <div class="form-group">
            <label for="modelo">Modelo:</label>
            <input type="text" name="modelo" placeholder="Ej: Versa" value="{{ old('modelo') }}">
        </div>

        <div style="display: flex; gap: 20px;">
            <div class="form-group" style="flex: 1;">
                <label for="anio">Año:</label>
                <input type="number" name="anio" placeholder="Ej: 2024" value="{{ old('anio') }}">
            </div>

            <div class="form-group" style="flex: 1;">
                <label for="color">Color:</label>
                <input type="text" name="color" placeholder="Ej: Rojo" value="{{ old('color') }}">
            </div>
        </div>

        <div class="form-group">
            <label for="placa">Placa (Única):</label>
            <input type="text" name="placa" placeholder="Ej: ABC-1234" value="{{ old('placa') }}">
        </div>

        <div class="form-group">
            <label for="precio">Precio:</label>
            <input type="number" step="0.01" name="precio" placeholder="Ej: 250000.00" value="{{ old('precio') }}">
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-crear">Guardar Vehículo</button>
            <a href="{{ route('vehiculos.index') }}" class="btn btn-cancelar">Volver</a>
        </div>
    </form>
@endsection