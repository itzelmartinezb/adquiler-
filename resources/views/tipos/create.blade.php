<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Nuevo Artículo</title>
</head>

<body>

<h2>Crear Artículo</h2>

<form action="{{ route('tipos.store') }}" method="POST">

@csrf

<label>Nombre del artículo</label>

<input type="text" name="nombre_tipo">

<button type="submit">
Guardar
</button>

</form>

</body>
</html>
