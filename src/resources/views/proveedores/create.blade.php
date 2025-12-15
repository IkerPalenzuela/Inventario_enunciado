@extends('layout')

@section('content')
    <h2>Crear Proveedor</h2>

    <form action="{{ route('proveedores.store') }}" method="POST">
        @csrf

        <label for="name">Nombre del Proveedor:</label><br>
        <input type="text" name="name" id="name" required><br><br>

        <label for="email">Email de Contacto:</label><br>
        <input type="email" name="email" id="email"><br><br>

        <label for="phone">Teléfono:</label><br>
        <input type="text" name="phone" id="phone"><br><br>

        <label>Selecciona los productos que suministra:</label><br>
        
        <div style="border: 1px solid #ccc; padding: 10px; max-height: 150px; overflow-y: scroll;">
            @foreach($productos as $producto)
                <input type="checkbox" name="productos[]" value="{{ $producto->id }}">
                {{ $producto->name }} ({{ $producto->price }}€) <br>
            @endforeach
        </div>
        <br><br>

        <button type="submit">Guardar Proveedor</button>
    </form>

    <br>
    <a href="{{ route('proveedores.index') }}">Volver al listado</a>
@endsection