<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Adquiler</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.navbar-custom{
background:#222;
}

.navbar-custom a{
color:white !important;
margin-right:15px;
}

.navbar-custom a:hover{
color:#28a745 !important;
}
</style>

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom">
<div class="container">

<a class="navbar-brand text-white fw-bold" href="/">ALDIMAR</a>

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">
<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="/">Inicio</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/rentas/create">Registrar renta</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/rentas">Ver rentas</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#">Contacto</a>
</li>

</ul>
</div>

</div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>