<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos de los eventos</title>
</head>

<body>

    <?php

    require_once "EventosDao.class.php";

    echo "<table>";
        echo "<tr>";
            echo "<th>Nombre del evento</th>";
            echo "<th>Fecha</th>";
            echo "<th>Ubicación</th>";
            echo "<th>Número de asistentes</th>";
            echo "<th>Organizadores</th>";
    echo "</tr>";

    foreach (EventosDao::getEventos() as $evento) {
        echo "<tr>";
            echo "<td>";
                echo $evento->getNombre();
            echo "</td>";
            echo "<td>";
                echo $evento->getFecha()->format('d-m-Y');
            echo "</td>";
            echo "<td>";
                echo $evento->getUbicacion();
            echo "</td>";
            echo "<td>";
                echo $evento->getAsistentes();
            echo "</td>";
            echo "<td>";
                echo $evento->getOrganizador()->getNombre();
            echo "</td>";
        echo "</tr>";
    }
    echo "</table>";
    ?>

    <a href="index.php">Volver</a>

</body>

</html>