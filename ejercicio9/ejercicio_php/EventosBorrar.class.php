<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrar Evento</title>
</head>
<body>

    <h1>Borrar eventos</h1>

    <form action="" method="post">
        <label for="nombre-evento">Evento: </label>
        <select name="organizador_id" id="organizador">
            <option value="0">--Selecciona un evento--</option>
            <?php
            require_once "EventosDao.class.php";

            foreach(EventosDao::getEventos() as $evento) {
                echo "<option value='{$evento->getId()}'>";
                    echo $evento->getNombre() . " (".$evento->getOrganizador()->getNombre().")";
                echo "</option>";
            }
            ?>
        </select>
        <input type="submit" name="borrar" value="Borrar">
    </form>

<?php

require_once "EventosDao.class.php";
require_once "Organizador.class.php";
require_once "Evento.class.php";

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['borrar'])) { //Comprueba que la petición sea de tipo post y que se haya pulsado el botón con name='enviar'

$id_evento = filter_input(INPUT_POST, 'organizador_id', FILTER_VALIDATE_INT);

    if($id_evento > 0) {
        if(EventosDao::borrarEvento($id_evento)) {
            echo "<p>Datos borrados correctamente</p>";
        } else {
            echo "<p>No se pudieron borrar los datos</p>";
        }
    } else {
        echo "<p>Hay campos obligatorios que faltan o son incorrectos</p>";
    }
} else {
    echo "< <p>No se recibieron datos del formulario</p>";
}

?>

<a href="index.php">Volver</a>
    
</body>
</html>