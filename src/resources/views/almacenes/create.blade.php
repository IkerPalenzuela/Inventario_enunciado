@extends('layout')

@section('content')
    <h2>Crear Nueva Categoría</h2>

    <!-- Formulario para crear categoría -->
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <label for="name">Nombre:</label><br>
        <input type="text" id="name" name="name" required><br><br>

        <label for="description">Descripción:</label><br>
        <textarea id="description" name="description"></textarea><br><br>

        <button type="submit">Guardar Categoría</button>
    </form>

    <br><hr><br>

    <!-- Formulario para crear producto asociado -->
    <h3>Crear Producto en Categoría</h3>
    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <label for="category_id">Categoría:</label><br>
        <select id="category_id" name="category_id" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select><br><br>

        <label for="name">Nombre del Producto:</label><br>
        <input type="text" id="name" name="name" required><br><br>

        <label for="price">Precio:</label><br>
        <input type="number" step="0.01" id="price" name="price" required><br><br>

        <label for="stock">Stock:</label><br>
        <input type="number" id="stock" name="stock" required><br><br>

        <button type="submit">Guardar Producto</button>
    </form>

    <br>
    <a href="{{ route('catprod.index') }}">Volver al listado de Categorías y Productos</a>
@endsection
