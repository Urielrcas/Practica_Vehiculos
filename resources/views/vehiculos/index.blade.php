@extends('layout')

@section('content')
    <div class="text-right">
        <a class="btn btn-crear" href="{{ route('vehiculos.create') }}">+ Agregar Nuevo Vehículo</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Año</th>
                <th>Placa</th>
                <th>Precio</th>
                <th width="200px">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($vehiculos as $vehiculo)
            <tr>
                <td>{{ $vehiculo->id }}</td>
                <td>{{ $vehiculo->marca }}</td>
                <td>{{ $vehiculo->modelo }}</td>
                <td>{{ $vehiculo->anio }}</td>
                <td>{{ $vehiculo->placa }}</td>
                <td>${{ number_format($vehiculo->precio, 2) }}</td>
                <td class="actions">
                    <a class="btn btn-editar" href="{{ route('vehiculos.edit', $vehiculo->id) }}">Editar</a>
                    
                    <form action="{{ route('vehiculos.destroy', $vehiculo->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-eliminar" onclick="return confirm('¿Estás seguro de borrar este vehículo?')">Borrar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 20px;">No hay vehículos registrados aún.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
@endsection