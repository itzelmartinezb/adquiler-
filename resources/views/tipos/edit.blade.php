<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Artículo</title>
</head>

<body>

<h2>Editar Artículo</h2>

<form action="{{ route('tipos.update',$tipo->id) }}" method="POST">

@csrf
@method('PUT')

<label>Nombre del artículo</label>

<input type="text" name="nombre_tipo" value="{{ $tipo->nombre_tipo }}">

<button type="submit">
Actualizar
</button>

</form>

</body>
</html>