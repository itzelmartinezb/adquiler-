<!DOCTYPE html>
<html>
<head>
<title>Agregar Artículo</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-primary text-white">
<h3>Agregar Artículo a Renta #{{ $renta->id }}</h3>
</div>

<div class="card-body">

<form action="{{ route('detalle_rentas.store') }}" method="POST">
@csrf

<input type="hidden" name="renta_id" value="{{ $renta->id }}">

<div class="mb-3">
<label>Artículo</label>

<select name="articulo_id" class="form-control">

@foreach($articulos as $articulo)

<option value="{{ $articulo->id }}">
{{ $articulo->nombre }} - ${{ $articulo->precio }}
</option>

@endforeach

</select>

</div>

<div class="mb-3">
<label>Cantidad</label>

<input type="number" name="cantidad" class="form-control">
</div>

<button class="btn btn-success">
Guardar
</button>

<a href="{{ route('rentas.show',$renta->id) }}" class="btn btn-secondary">
Volver
</a>

</form>

</div>

</div>

</div>

</body>
</html>