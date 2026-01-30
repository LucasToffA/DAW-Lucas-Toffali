<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php

    require_once "Organizador.class.php";
    require_once "EventosDao.class.php";

    ?>

    <h1>INSERTE LOS DATOS DEL EVENTO</h1>

    <form action="EventosGuardar.class.php" method="post">
        <label for="nombre-evento">Nombre del evento:*</label>
        <input type="text" name="nombre-evento" value="">

        <label for="fecha">Fecha:*</label>
        <input type="date" name="fecha">

        <label for="ubicacion">Ubicación:*</label>
        <input type="text" name="ubicacion" value="">

        <label for="numero-asistentes">Número de asistentes:*</label>
        <input type="number" name="numero-asistentes" value="">

        <label for="organizador">Organizador:</label>
        <select name="organizador_id" id="organizador">
            <?php
                foreach (EventosDao::getOrganizadores() as $organizador) {
                    echo "<option value='{$organizador->getId()}'>";
                        echo $organizador->getNombre();
                    echo "</option>";
                }
            ?>
        </select>

        <input type="submit" name="enviar" value="Guardar datos del evento">
        <a href="EventosDatos.class.php">Mostrar los eventos guardados</a>
        <a href="EventosBorrar.class.php">Borrar Eventos</a>
    </form>
</body>

</html>