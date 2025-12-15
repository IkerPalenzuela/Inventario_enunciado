@extends('layout')

@section('content')
    <h2>Editar Proveedor</h2>

    <form action="{{ route('proveedores.update', $proveedor) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Nombre del Proveedor:</label><br>
        <input type="text" name="name" id="name" value="{{ $proveedor->name }}" required><br><br>

        <label for="email">Email de Contacto:</label><br>
        <input type="email" name="email" id="email" value="{{ $proveedor->email }}"><br><br>

        <label for="phone">Teléfono:</label><br>
        <input type="text" name="phone" id="phone" value="{{ $proveedor->phone }}"><br><br>

        <button type="submit">Actualizar Proveedor</button>
    </form>

    <br>
    <a href="{{ route('proveedores.index') }}">Volver al listado</a>
@endsection