@extends('layout')

@section('content')
    <h2>Editar Categoría y Productos</h2>

    <!-- Formulario para editar la categoría -->
    <form action="{{ route('categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Nombre:</label><br>
        <input type="text" id="name" name="name" value="{{ $category->name }}"><br><br>

        <label for="description">Descripción:</label><br>
        <textarea id="description" name="description">{{ $category->description }}</textarea><br><br>

        <button type="submit">Actualizar Categoría</button>
    </form>

    <br><hr><br>

    <!-- Tabla de productos asociados con acciones CRUD -->
    <h3>Productos de {{ $category->name }}</h3>
    <a href="{{ route('products.create', ['category_id' => $category->id]) }}">Crear Nuevo Producto</a>
    <br><br>

    @if($category->products->isEmpty())
        <p>No hay productos en esta categoría.</p>
    @else
        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($category->products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>${{ number_format($product->price, 2) }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <a href="{{ route('products.edit', $product) }}">Editar</a>

                            <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('¿Borrar producto?')">Borrar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

@endsection
