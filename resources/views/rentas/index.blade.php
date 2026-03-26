<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Lista de Rentas</title>

<style>

body{
font-family:Arial;
margin:0;

background-image:url('https://www.eventosgrandia.com.mx/wp-content/uploads/2019/06/7IgVJL9F_img1.jpeg');
background-size:cover;
background-position:center;
background-repeat:no-repeat;
background-attachment:fixed;
}

body::before{
content:"";
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.5);
z-index:-1;
}

.contenedor{
width:1100px;
margin:40px auto;
background:white;
padding:25px;
border-radius:8px;
box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

h2{
margin-bottom:15px;
}

.nueva{
background:#28a745;
color:white;
padding:8px 15px;
border-radius:5px;
text-decoration:none;
}

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
table-layout:fixed;
}

th{
background:#343a40;
color:white;
padding:10px;
}

td{
padding:10px;
text-align:center;
border-bottom:1px solid #ddd;
white-space:nowrap;
}

tr:hover{
background:#f9f9f9;
}

.estado{
padding:4px 10px;
border-radius:4px;
color:white;
font-size:13px;
}

.pendiente{
background:#f39c12;
}

.entregado{
background:#27ae60;
}

.acciones{
display:flex;
gap:5px;
justify-content:center;
flex-wrap:wrap;
}

.btn{
padding:5px 10px;
border:none;
border-radius:4px;
color:white;
font-size:13px;
cursor:pointer;
text-decoration:none;
}

.ver{
background:#3498db;
}

.editar{
background:#f39c12;
}

.eliminar{
background:#e74c3c;
}

form{
display:inline;
}

</style>

</head>

<body>

@include('menu')

<div class="contenedor">

<h2>Lista de Rentas</h2>

<a href="/rentas/create" class="nueva">Nueva Renta</a>

<table>

<tr>
<th style="width:5%;">#</th>
<th style="width:20%;">Cliente</th>
<th style="width:15%;">Fecha renta</th>
<th style="width:15%;">Fecha entrega</th>
<th style="width:15%;">Total</th>
<th style="width:10%;">Estado</th>
<th style="width:20%;">Acciones</th>
</tr>

@foreach($rentas as $index => $renta)

<tr>

<td>{{ $index + 1 }}</td>

<!-- 🔥 AQUÍ ESTÁ EL CAMBIO -->
<td>{{ $renta->cliente ?? 'Sin cliente' }}</td>

<td>{{ $renta->fecha_renta }}</td>

<td>{{ $renta->fecha_entrega }}</td>

<td>$ {{ number_format($renta->total,2) }}</td>

<td>
@if($renta->estado == 'pendiente')
<span class="estado pendiente">Pendiente</span>
@else
<span class="estado entregado">Entregado</span>
@endif
</td>

<td class="acciones">

<a href="/rentas/{{ $renta->id }}" class="btn ver">Ver</a>

<a href="/rentas/{{ $renta->id }}/edit" class="btn editar">Editar</a>

<form action="/rentas/{{ $renta->id }}" method="POST">
@csrf
@method('DELETE')
<button class="btn eliminar">Eliminar</button>
</form>

</td>

</tr>

@endforeach

</table>

</div>

</body>
</html>