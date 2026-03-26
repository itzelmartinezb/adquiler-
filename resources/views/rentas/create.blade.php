@extends('layouts.app')

@section('content')

<style>
body{
background-image:url('https://www.eventosgrandia.com.mx/wp-content/uploads/2019/06/7IgVJL9F_img1.jpeg');
background-size:cover;
background-position:center;
background-attachment:fixed;
}

.contenedor{
width:900px;
margin:40px auto;
background:rgba(230,230,230,0.95);
padding:25px;
border-radius:15px;
}

input, select{
padding:6px;
margin:5px;
}

button{
padding:6px 12px;
border:none;
border-radius:5px;
cursor:pointer;
}

.btn-agregar{
background:#28a745;
color:white;
}

.btn-guardar{
background:#28a745;
color:white;
margin-top:10px;
}

table{
width:100%;
margin-top:10px;
border-collapse:collapse;
}

th,td{
border:1px solid #999;
padding:8px;
text-align:center;
}
</style>

<div class="contenedor">

<h2>LOGISTICA PARA EVENTOS SOCIALES</h2>
<h3>Registrar nuevo cliente</h3>

<form action="{{ route('rentas.store') }}" method="POST">
@csrf

Nombre
<input type="text" name="cliente" required>

Correo
<input type="email" name="correo" required>

Teléfono
<input type="text" name="telefono" required>

<hr>

Fecha renta
<input type="date" name="fecha_renta" required>

Fecha entrega
<input type="date" name="fecha_entrega" required>

<br>

Dirección evento
<input type="text" name="direccion" required>

<hr>

<h3>Agregar artículos</h3>

<select id="articulo" onchange="cambiarTipo()">
<option value="Mesa">Mesa</option>
<option value="Silla">Silla</option>
<option value="Carpa">Carpa</option>
<option value="Vajilla">Vajilla</option>
</select>

<span id="labelCantidad">Cantidad</span>
<input type="number" id="cantidad" value="1">

<button type="button" class="btn-agregar" onclick="agregar()">Agregar</button>

<table id="tabla">
<thead>
<tr>
<th>Artículo</th>
<th>Cantidad/Metros</th>
<th>Precio</th>
<th>Subtotal</th>
<th>Acciones</th>
</tr>
</thead>
<tbody></tbody>
</table>

<h4 id="total">Total: $0</h4>

<input type="hidden" name="total" id="inputTotal">
<input type="hidden" name="detalles" id="inputDetalles">

<button class="btn-guardar">Guardar Renta</button>

</form>

</div>

<script>

let total = 0;
let detalles = [];

const precios = {
Mesa: 50,
Silla: 20,
Carpa: 100,
Vajilla: 30
};

function cambiarTipo(){
let articulo = document.getElementById("articulo").value;
let label = document.getElementById("labelCantidad");

label.innerText = (articulo === "Carpa") ? "Metros" : "Cantidad";
}

function agregar(){

let articulo = document.getElementById("articulo").value;
let cantidad = parseFloat(document.getElementById("cantidad").value);

if(cantidad <= 0) return;

let precio = precios[articulo];
let subtotal = precio * cantidad;

total += subtotal;

detalles.push({
articulo,
cantidad,
precio,
subtotal
});

let tipo = (articulo === "Carpa") ? "metros" : "pzas";

let fila = `
<tr>
<td>${articulo}</td>
<td>${cantidad} ${tipo}</td>
<td>$${precio}</td>
<td>$${subtotal}</td>
<td><button onclick="eliminar(this, ${subtotal}, ${detalles.length-1})">X</button></td>
</tr>
`;

document.querySelector("#tabla tbody").innerHTML += fila;

document.getElementById("total").innerText = "Total: $" + total;

}

function eliminar(btn, subtotal, index){
btn.parentNode.parentNode.remove();
total -= subtotal;
detalles.splice(index,1);
document.getElementById("total").innerText = "Total: $" + total;
}

document.querySelector("form").addEventListener("submit", function(){
document.getElementById("inputTotal").value = total;
document.getElementById("inputDetalles").value = JSON.stringify(detalles);
});

</script>

@endsection