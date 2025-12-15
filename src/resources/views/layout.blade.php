<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario Laravel</title>
</head>
<body>
    <header>
        <h1>Gestión de Inventario</h1>
        <nav>
            <ul>
                <li><a href="{{ route('categories.index') }}">Gestionar Categorías</a></li>
                <li><a href="{{ route('products.index') }}">Gestionar Productos</a></li>
                <li><a href="{{ route('almacenes.index') }}">Gestionar Almacén</a></li>
                <li><a href="{{ route('proveedores.index') }}">Gestionar Proveedores</a></li>
                @if($usuario = App\Models\Usuario::first())
                    <li><a href="{{ route('perfiles.vista', $usuario->id) }}">{{ $usuario->name }}</a></li>
                @endif
            </ul>
        </nav>
        <hr>
    </header>
    <main>
        @yield('content')
    </main>

    <footer>
        <hr>
        <p>Proyecto CRUD Laravel Sin Estilos</p>
    </footer>
</body>
</html>