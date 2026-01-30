<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>

<?php

require_once "Conexion.class.php";
require_once "Organizador.class.php";
require_once "Evento.class.php";

class EventosDao
{

    public static function getOrganizadores(): array
    {
        $conexion = Conexion::getInstancia()->getConexion();
        $consulta = "SELECT * FROM organizadores";
        $sentencia = $conexion->query($consulta);
        $organizadores = [];

        while ($fila = $sentencia->fetch(PDO::FETCH_OBJ)) {
            $organizador = new Organizador(
                $fila->id,
                $fila->dni,
                $fila->nombre,
                $fila->contacto,
            );
            $organizadores[] = $organizador;
        }
        return $organizadores;
    }

    public static function getEventos(): array {
        $conexion = Conexion::getInstancia()->getConexion();
        $consulta = "SELECT e.*, o.id as id_organizador, o.dni as organizador_dni, o.nombre as organizador_nombre, o.contacto as organizador_contacto FROM eventos e INNER JOIN organizadores o on e.organizador_id = o.id";
        $sentencia = $conexion->query($consulta);
        $eventos = [];

        while($fila = $sentencia->fetch(PDO::FETCH_OBJ)) {
            $organizador = new Organizador(
                $fila->id_organizador,
                $fila->organizador_dni,
                $fila->organizador_nombre,
                $fila->organizador_contacto
            );

            $evento = new Evento(
                $fila->id,
                $fila->nombre,
                new DateTime($fila->fecha),
                $fila->ubicacion,
                $fila->asistentes,
                $organizador
            );

            
            $eventos[] = $evento;
        }

        return $eventos;
    }

    public static function insertarEvento(string $nombre, string $fecha, string $ubicacion, int $asistentes, int $organizador_id) {
        $conexion = Conexion::getInstancia()->getConexion();
        $consulta = "INSERT INTO eventos (nombre, fecha, ubicacion, asistentes, organizador_id) VALUES (:nombre, :fecha, :ubicacion, :asistentes, :organizador_id);";
        try {
            $sentencia = $conexion->prepare($consulta);

            $sentencia->bindParam(":nombre", $nombre);
            $sentencia->bindParam(":fecha", $fecha);
            $sentencia->bindParam(":ubicacion", $ubicacion);
            $sentencia->bindParam(":asistentes", $asistentes, PDO::PARAM_INT);
            $sentencia->bindParam("organizador_id", $organizador_id, PDO::PARAM_INT); // Se le indica que se le pasa un int y no un string, que es lo que pasa el bindParam por defecto

            return $sentencia->execute();
        } catch(PDOException $e) {
            return false;
        }
    
    }

    public static function borrarEvento(int $id_evento): bool {
            $conexion = Conexion::getInstancia()->getConexion();
            $consulta = "DELETE FROM eventos WHERE id = :id;";
        try {
            $sentencia = $conexion->prepare($consulta);
            $sentencia->bindParam(":id", $id_evento, PDO::PARAM_INT);

            return $sentencia->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
}
