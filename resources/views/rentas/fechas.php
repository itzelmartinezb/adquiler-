<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Calendario de Fechas Ocupadas</title>
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <style>
        body { margin: 40px 10px; font-family: Arial, sans-serif; }
        #calendar { max-width: 900px; margin: 0 auto; }
    </style>
</head>
<body>

<div id="calendar"></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        events: '/fechas',        // tu ruta que devuelve JSON
        eventDisplay: 'background' // solo bloques rojos
    });

    calendar.render();
});
</script>

</body>
</html>