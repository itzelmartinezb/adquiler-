<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Renta</title>

<style>
body{
font-family:Arial;
background:#f4f4f4;
padding:30px;
}

.contenedor{
background:white;
padding:25px;
border-radius:8px;
width:500px;
margin:auto;
box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

h2{
margin-bottom:20px;
text-align:center;
}

label{
display:block;
margin-top:10px;
}

input{
width:100%;
padding:8px;
margin-top:5px;
border:1px solid #ccc;
border-radius:4px;
}

button{
margin-top:15px;
padding:10px;
width:100%;
background:#f39c12;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
}

a{
display:block;
text-align:center;
margin-top:10px;
text-decoration:none;
color:#333;
}
</style>

</head>

<body>

<div class="contenedor">

<h2>Editar Renta</h2>

<form action="/rentas/{{ $renta->id }}" method="POST">
@csrf
@method('PUT')

<label>Cliente</label>
<input type="text" name="cliente" value="{{ $renta->cliente }}" required>

<label>Correo</label>
<input type="email" name="correo" value="{{ $renta->correo }}">

<label>Teléfono</label>
<input type="text" name="telefono" value="{{ $renta->telefono }}">

<label>Dirección</label>
<input type="text" name="direccion" value="{{ $renta->direccion }}">

<label>Fecha renta</label>
<input type="date" name="fecha_renta" value="{{ $renta->fecha_renta }}">

<label>Fecha entrega</label>
<input type="date" name="fecha_entrega" value="{{ $renta->fecha_entrega }}">

<label>Total</label>
<input type="number" step="0.01" name="total" value="{{ $renta->total }}">

<button type="submit">Actualizar</button>

</form>

<a href="/rentas">Volver</a>

</div>

</body>
</html>