<!-- resources/views/productos/index.blade.php -->
@extends('layouts.app')

@section('content')
<h1>Lista de Productos</h1>
<a href="{{ route('productos.create') }}">Crear Producto</a>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Categoría</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($productos as $producto)
        <tr>
            <td>{{ $producto->id }}</td>
            <td>{{ $producto->nombre }}</td>
            <td>{{ $producto->precio }}</td>
            <td>{{ $producto->stock }}</td>
            <td>{{ $producto->categoria }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
