<?php

require_once "Organizador.class.php";

class Evento {

    private int $id;
    private string $nombre;
    private DateTime $fecha;
    private string $ubicacion;
    private int $asistentes;
    private Organizador $organizador;

    public function __construct(int $id, string $nombre, DateTime $fecha, string $ubicacion, int $asistentes, Organizador $organizador)
    {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->fecha = $fecha;
        $this->ubicacion = $ubicacion;
        $this->asistentes = $asistentes;
        $this->organizador = $organizador;
    }

    public function getId() {
        return $this->id;
    }

    public function setId(int $id) {
        $this->id = $id;
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function setNombre(int $nombre) {
        $this->nombre = $nombre;
    }

    public function getFecha() {
        return $this->fecha;
    }

    public function setFecha(DateTime $fecha) {
        $this->fecha = $fecha;
    }

    public function getUbicacion() {
        return $this->ubicacion;
    }

    public function setUbicacion(string $ubicacion) {
        $this->ubicacion = $ubicacion;
    }

    public function getAsistentes() {
        return $this->asistentes;
    }

    public function setAsistentes(int $asistentes) {
        $this->asistentes = $asistentes;
    }

    public function getOrganizador() {
        return $this->organizador;
    }

    public function setOrganizador(Organizador $organizador) {
        $this->organizador = $organizador;
    }

}

?>