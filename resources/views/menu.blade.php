<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<title>ALDIMAR</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
font-family:Arial;
margin:0;
background-image:url('https://www.eventosgrandia.com.mx/wp-content/uploads/2019/06/7IgVJL9F_img1.jpeg');
background-size:cover;
background-position:center;
background-attachment:fixed;
}

.navbar{
background:#222;
padding:15px;
}

.navbar-brand{
color:white;
font-weight:bold;
font-size:22px;
}

.navbar a{
color:white;
margin-right:15px;
text-decoration:none;
font-weight:500;
}

.navbar a:hover{
color:#ffc107;
}

.contenedor{
margin-top:40px;
}

.card{
background:white;
border-radius:10px;
}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg">

<div class="container">

<span class="navbar-brand">ALDIMAR</span>

<div>

<a href="{{ route('inicio') }}">Inicio</a>

<a href="{{ route('rentas.create') }}">Registrar renta</a>

<a href="{{ route('rentas.index') }}">Ver rentas</a>

<a href="{{ route('fechas') }}">Fechas</a>

<a href="#">Contacto</a>

</div>

</div>

</nav>

</body>
</html>