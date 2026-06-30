<?php
require_once __DIR__ . '/../config/Conexion.php';

/**
 * Modelo Pais
 * Representa la tabla `paises`.
 */
class Pais
{
    private Conexion $conexion;

    public function __construct()
    {
        $this->conexion = Conexion::obtenerInstancia();
    }

    /** Devuelve todos los países ordenados alfabéticamente */
    public function obtenerTodos(): array
    {
        return $this->conexion->obtenerTodos(
            'SELECT id, nombre FROM paises ORDER BY nombre ASC'
        );
    }

    public function obtenerPorId(int $id): array|false
    {
        return $this->conexion->obtenerUno(
            'SELECT id, nombre FROM paises WHERE id = :id',
            ['id' => $id]
        );
    }
}
