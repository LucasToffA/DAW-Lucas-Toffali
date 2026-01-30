<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php

require_once "EventosDao.class.php";
require_once "Organizador.class.php";
require_once "Evento.class.php";

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['enviar'])) { //Comprueba que la petición sea de tipo post y que se haya pulsado el botón con name='enviar'
    $nombre = $_POST['nombre-evento'] ?? ''; // Si no existe se crea una cadena vacía para evitar errores
    $fecha = $_POST['fecha'] ?? '';
    $ubicacion = $_POST['ubicacion'] ?? '';
    $asistentes = filter_input(INPUT_POST, 'numero-asistentes', FILTER_VALIDATE_INT);
    $organizador_id = filter_input(INPUT_POST, 'organizador_id', FILTER_VALIDATE_INT);

    if(!empty($nombre) && !empty($fecha) && !empty($ubicacion) && $asistentes > 0 && $organizador_id > 0) {
        if(EventosDao::insertarEvento($nombre, $fecha, $ubicacion, $asistentes, $organizador_id)) {
            echo "<p>Datos guardados correctamente</p>";
        } else {
            echo "<p>No se pudieron guardar los datos</p>";
        }
    } else {
        echo "<p>Hay campos obligatorios que faltan o son incorrectos</p>";
    }
} else {
    echo "< <p>No se recibieron datos del formulario</p>";
}

?>
    
</body>
</html>

