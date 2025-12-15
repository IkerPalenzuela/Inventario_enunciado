@extends('layout')

@section('content')
    <h2>Listado de Proveedores</h2>
    
    <a href="{{ route('proveedores.create') }}">Crear Nuevo Proveedor</a>
    
    <br><br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Proveedor</th>
                <th>Contacto (Email / Tlf)</th>
                <th>Productos que suministra</th> <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($proveedores as $proveedor)
            <tr>
                <td>{{ $proveedor->id }}</td>
                <td>
                    <strong>{{ $proveedor->name }}</strong>
                </td>
                <td>
                    {{ $proveedor->email ?? 'Sin Email' }} <br>
                    <small>{{ $proveedor->phone ?? 'Sin Teléfono' }}</small>
                </td>
                
                <td>
                    @if($proveedor->productos->isEmpty())
                        <span style="color: red;">Sin productos asignados</span>
                    @else
                        <ul>
                            @foreach($proveedor->productos as $producto)
                                <li>
                                    {{ $producto->name }} 
                                    (Stock: {{ $producto->stock }})
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </td>

                <td>
                    <a href="{{ route('proveedores.edit', $proveedor) }}">Editar</a>
                    
                    <form action="{{ route('proveedores.destroy', $proveedor) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('¿Seguro que quieres borrar este proveedor?')">Borrar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center;">No hay proveedores registrados aún.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
@endsection