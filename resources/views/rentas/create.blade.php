@extends('layouts.app')

@section('content')

<style>
body {
    background-image: url('https://www.eventosgrandia.com.mx/wp-content/uploads/2019/06/7IgVJL9F_img1.jpeg');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
}
.contenedor {
    width: 900px;
    margin: 40px auto;
    background: rgba(230,230,230,0.95);
    padding: 20px;
    border-radius: 10px;
}
</style>

<div class="contenedor">
    <h2>Crear Nueva Renta</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('rentas.store') }}" method="POST" id="rentaForm">
        @csrf
        <div class="mb-3">
            <label>Cliente</label>
            <input type="text" name="cliente" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Correo</label>
            <input type="email" name="correo" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Teléfono</label>
            <input type="text" name="telefono" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Dirección</label>
            <input type="text" name="direccion" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Fecha de Renta</label>
            <input type="date" name="fecha_renta" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Fecha de Entrega</label>
            <input type="date" name="fecha_entrega" class="form-control" required>
        </div>

        <h4>Artículos</h4>
        <table class="table" id="articulosTable">
            <thead>
                <tr>
                    <th>Artículo</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $precios = [
                        'Mesa' => 30,
                        'Silla' => 20,
                        'Carpa' => 90,
                        'Mantel' => 11,
                        'Vajilla' => 90,
                        'Cristaleria' => 90
                    ];
                @endphp
                @foreach($articulos as $articulo)
                <tr>
                    <td>{{ $articulo->nombre }}</td>
                    <td>${{ $precios[$articulo->nombre] ?? 0 }}</td>
                    <td>
                        <input type="hidden" name="detalles[{{ $loop->index }}][articulo_id]" value="{{ $articulo->id }}">
                        <input type="number" name="detalles[{{ $loop->index }}][cantidad]" class="form-control cantidad" value="0" min="0" data-precio="{{ $precios[$articulo->nombre] ?? 0 }}">
                    </td>
                    <td class="subtotal">$0</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end">Total:</th>
                    <th id="total">$0</th>
                </tr>
            </tfoot>
        </table>

        <button type="submit" class="btn btn-primary">Guardar Renta</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const cantidades = document.querySelectorAll('.cantidad');
    const totalEl = document.getElementById('total');

    function actualizarTotales() {
        let total = 0;
        cantidades.forEach(input => {
            const precio = parseFloat(input.dataset.precio);
            const cantidad = parseInt(input.value) || 0;
            const subtotal = precio * cantidad;
            input.closest('tr').querySelector('.subtotal').innerText = '$' + subtotal;
            total += subtotal;
        });
        totalEl.innerText = '$' + total;
    }

    cantidades.forEach(input => {
        input.addEventListener('input', actualizarTotales);
    });
});
</script>

@endsection