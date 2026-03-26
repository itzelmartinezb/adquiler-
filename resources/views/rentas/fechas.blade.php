<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<title>Fechas ocupadas</title>

<style>

body{
font-family:Arial;
margin:0;

background-image:url('https://www.eventosgrandia.com.mx/wp-content/uploads/2019/06/7IgVJL9F_img1.jpeg');
background-size:cover;
background-position:center;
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
width:900px;
margin:40px auto;
background:white;
padding:30px;
border-radius:10px;
}

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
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
}

.estado{
padding:5px 10px;
border-radius:4px;
color:white;
}

.ocupado{
background:#e74c3c;
}

</style>

</head>

<body>

@include('menu')

<div class="contenedor">

<h2>Fechas Ocupadas</h2>

<table>

<tr>
<th>Cliente</th>
<th>Fecha inicio</th>
<th>Fecha fin</th>
<th>Estado</th>
</tr>

@foreach($rentas as $renta)

<tr>

<td>{{ $renta->user->name ?? 'Sin cliente' }}</td>

<td>{{ $renta->fecha_renta }}</td>

<td>{{ $renta->fecha_entrega }}</td>

<td>
<span class="estado ocupado">Ocupado</span>
</td>

</tr>

@endforeach

</table>

</div>

</body>
</html>