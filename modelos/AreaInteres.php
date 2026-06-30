<?php
require_once __DIR__ . '/../config/Conexion.php';

/**
 * Modelo AreaInteres
 * Representa la tabla `areas_interes` (temas tecnológicos del checkbox).
 */
class AreaInteres
{
    private Conexion $conexion;

    public function __construct()
    {
        $this->conexion = Conexion::obtenerInstancia();
    }

    /** Devuelve todas las áreas de interés disponibles */
    public function obtenerTodas(): array
    {
        return $this->conexion->obtenerTodos(
            'SELECT id, nombre FROM areas_interes ORDER BY id ASC'
        );
    }
}
