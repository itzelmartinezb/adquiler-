<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<title>Registrar Renta</title>

<style>

body{
font-family:Arial;
margin:0;
padding:0;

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
width:750px;
margin:60px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0px 8px 25px rgba(0,0,0,0.3);
}

h2{
margin-top:0;
}

input,select{
padding:6px;
margin:5px;
}

button{
padding:6px 12px;
background:#28a745;
color:white;
border:none;
border-radius:4px;
cursor:pointer;
}

table{
width:100%;
border-collapse:collapse;
margin-top:10px;
}

table th, table td{
border:1px solid #ccc;
padding:6px;
text-align:center;
}

</style>

</head>

<body>

@include('menu')

<div class="contenedor">

<h2>LOGISTICA PARA EVENTOS SOCIALES</h2>

<h3>Registrar nuevo cliente</h3>

<label>Nombre</label>
<input type="text">

<label>Correo</label>
<input type="email">

<hr>

<label>Fecha renta</label>
<input type="date">

<label>Fecha entrega</label>
<input type="date">

<label>Dirección evento</label>
<input type="text">

<hr>

<h3>Agregar artículos</h3>

<select>
<option>Mesa</option>
<option>Silla</option>
<option>Carpa</option>
<option>Vajilla</option>
</select>

<label>Cantidad</label>
<input type="number">

<button>Agregar</button>

<table>

<tr>
<th>Articulo</th>
<th>Cantidad / Metros</th>
<th>Precio</th>
<th>Subtotal</th>
<th>Acciones</th>
</tr>

</table>

<p>Total: $0</p>

<button>Guardar Renta</button>

</div>

</body>
</html>