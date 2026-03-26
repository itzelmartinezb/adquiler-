@extends('layouts.app')

@section('titulo', 'Lista de Artículos')

@section('contenido')

<h2>Lista de Artículos</h2>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
        </tr>
    </thead>
    <tbody>
        @foreach($articulos as $articulo)
        <tr>
            <td>{{ $articulo->id_articulo }}</td>
            <td>{{ $articulo->nombre }}</td>
            <td>${{ $articulo->precio }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
