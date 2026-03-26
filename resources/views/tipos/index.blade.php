<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Artículos</title>

<style>

body{
font-family:Arial;
background:#f2f2f2;
}

.contenedor{
width:700px;
margin:40px auto;
background:white;
padding:20px;
border-radius:6px;
}

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

table th, table td{
border:1px solid #ccc;
padding:8px;
text-align:center;
}

th{
background:#333;
color:white;
}

.btn{
padding:6px 12px;
border:none;
color:white;
border-radius:4px;
text-decoration:none;
cursor:pointer;
}

.crear{background:#28a745;}
.editar{background:#f39c12;}
.eliminar{background:#e74c3c;}

</style>

</head>

<body>

<div class="contenedor">

<h2>Lista de Artículos</h2>

<a href="{{ route('tipos.create') }}" class="btn crear">
Nuevo Artículo
</a>

<table>

<thead>
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Acciones</th>
</tr>
</thead>

<tbody>

@foreach($tipos as $tipo)

<tr>

<td>{{ $tipo->id }}</td>

<td>{{ $tipo->nombre_tipo }}</td>

<td>

<a href="{{ route('tipos.edit',$tipo->id) }}" class="btn editar">
Editar
</a>

<form action="{{ route('tipos.destroy',$tipo->id) }}" method="POST" style="display:inline">

@csrf
@method('DELETE')

<button class="btn eliminar">
Eliminar
</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</body>
</html>