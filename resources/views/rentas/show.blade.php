<!DOCTYPE html>
<html>
<head>

<title>Detalle de Renta</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-primary text-white">
<h3>Detalle de Renta #{{ $renta->id }}</h3>
</div>

<div class="card-body">

<p><strong>Cliente:</strong> {{ $renta->user->name ?? 'Sin usuario' }}</p>

<p><strong>Fecha renta:</strong> {{ $renta->fecha_renta }}</p>

<p><strong>Fecha entrega:</strong> {{ $renta->fecha_entrega }}</p>

<p><strong>Dirección evento:</strong> {{ $renta->direccion_evento }}</p>


<h4>Artículos</h4>

<table border="1" width="100%">
<tr>
<th>Artículo</th>
<th>Cantidad</th>
<th>Precio</th>
<th>Subtotal</th>
</tr>

@foreach($renta->detalles as $detalle)

<tr>
<td>{{ $detalle->nombre_articulo }}</td>
<td>{{ $detalle->cantidad }}</td>
<td>$ {{ $detalle->precio_unitario }}</td>
<td>$ {{ $detalle->cantidad * $detalle->precio_unitario }}</td>
</tr>

@endforeach

</table>

</table>

<h4 class="text-end">TOTAL: ${{ number_format($renta->total,2) }}</h4>

<a href="{{ route('rentas.index') }}" class="btn btn-secondary">
Volver
</a>

</div>

</div>

</div>

</body>
</html>