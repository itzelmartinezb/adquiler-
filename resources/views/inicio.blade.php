<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Alquiler de Mesas y Sillas</title>

<style>

body{
font-family:Arial;
margin:0;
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
background:rgba(0,0,0,0.6);
z-index:-1;
}

/* MENU */

.menu{
background:#222;
color:white;
display:flex;
justify-content:space-between;
align-items:center;
padding:10px 40px;
}

.menu h2{
margin:0;
}

.menu ul{
list-style:none;
display:flex;
gap:20px;
margin:0;
padding:0;
}

.menu a{
color:white;
text-decoration:none;
font-weight:bold;
}

.menu a:hover{
color:#f39c12;
}

/* CONTENIDO */

.contenedor{
width:900px;
margin:40px auto;
background:white;
padding:30px;
border-radius:10px;
text-align:center;
box-shadow:0px 10px 25px rgba(0,0,0,0.3);
}

.servicios{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:20px;
margin-top:20px;
}

.servicio{
background:#f2f2f2;
padding:15px;
border-radius:8px;
text-align:center;
transition:0.3s;
}

.servicio:hover{
transform:scale(1.05);
box-shadow:0px 5px 15px rgba(0,0,0,0.2);
}

.servicio img{
width:100%;
height:150px;
object-fit:cover;
border-radius:6px;
margin-bottom:10px;
}

.botones{
margin-top:30px;
}

.btn{
padding:10px 20px;
margin:5px;
border:none;
border-radius:5px;
cursor:pointer;
color:white;
text-decoration:none;
font-size:15px;
}

.renta{
background:#28a745;
}

.lista{
background:#3498db;
}

.articulos{
background:#f39c12;
}

</style>

</head>

<body>

<!-- MENU SUPERIOR -->

<nav class="menu">

<h2>ALDIMAR</h2>

<ul>

<li><a href="/">Inicio</a></li>

<li><a href="/rentas/create">Registrar renta</a></li>

<li><a href="/rentas">Ver rentas</a></li>

<li><a href="#contacto">Contacto</a></li>

</ul>

</nav>

<!-- CONTENIDO -->

<div class="contenedor">

<h1>Alquiler de Mesas y Sillas</h1>
<h2>ALDIMAR</h2>

<p>
Ofrecemos mobiliario para todo tipo de eventos: bodas, fiestas, reuniones y celebraciones.
</p>

<h2>Servicios</h2>

<div class="servicios">

<div class="servicio">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRAzVnJVpPP9AdQkL4KvSmpx3WQt64RPEJqng&s">
<p>Mesas para eventos</p>
</div>

<div class="servicio">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSQg8i7nmvgHb-Z5sh4lf2WI0fBJRuaOyFYug&s">
<p>Sillas para invitados</p>
</div>

<div class="servicio">
<img src="https://www.vendedorescalificadosmexico.com/wp-content/uploads/2020/03/1443090577_6x1220charlottenlund.png">
<p>Carpas para exteriores</p>
</div>

<div class="servicio">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSIZZ6TlSiTqtfUlCc018cFIqQRcoHPyAm_ww&s">
<p>Vajilla y cristalería</p>
</div>

<div class="servicio">
<img src="https://vallartaindependiente.com/wp-content/uploads/2020/07/c987b7a73bf5a985efa2f0aebc8f3265.jpg">
<p>Salón para eventos</p>
</div>

</div>

<h2 id="contacto">Ubicación</h2>

<p>
📍 Calle Cuauhtémoc 116, San Mateo Atenco, Estado de México <br>
    tel:7221527187
</p>

<div class="botones">

<a href="/rentas/create" class="btn renta">
Registrar Renta
</a>

<a href="/rentas" class="btn lista">
Ver Rentas
</a>
</a>

</div>

</div>

</body>
</html>