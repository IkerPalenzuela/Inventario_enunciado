@extends('layout')

@section('content')
    <h2>Perfil de {{ $usuario->name }}</h2>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Usuario</th>
                <th>Email</th>
                <th>Teléfono</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $usuario->name }}</td>
                <td>{{ $usuario->perfil->email ?? 'No registrado' }}</td>
                <td>{{ $usuario->perfil->telefono ?? 'No registrado' }}</td>
            </tr>
        </tbody>
    </table>
@endsection
