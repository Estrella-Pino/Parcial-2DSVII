<?php
require_once __DIR__ . '/../config/Conexion.php';

/**
 * Modelo Inscriptor
 * Representa la tabla `inscriptores` y su relación N:M con `areas_interes`.
 * Contiene las operaciones CRUD principales (Crear, Leer).
 */
class Inscriptor
{
    private Conexion $conexion;

    public function __construct()
    {
        $this->conexion = Conexion::obtenerInstancia();
    }

    /**
     * Crea un nuevo inscriptor junto con sus áreas de interés.
     * $datos debe incluir: documento_identidad, nombre, apellido, edad, sexo,
     * pais_residencia_id, nacionalidad, correo, celular, observaciones,
     * hash_integridad, firma_digital, areas_interes (arreglo de IDs).
     */
    public function crear(array $datos): int
    {
        $pdo = $this->conexion->obtenerPDO();

        try {
            $this->conexion->iniciarTransaccion();

            $idInscriptor = $this->conexion->insertar(
                'INSERT INTO inscriptores
                    (documento_identidad, nombre, apellido, edad, sexo,
                     pais_residencia_id, nacionalidad, correo, celular,
                     observaciones, hash_integridad, firma_digital)
                 VALUES
                    (:documento_identidad, :nombre, :apellido, :edad, :sexo,
                     :pais_residencia_id, :nacionalidad, :correo, :celular,
                     :observaciones, :hash_integridad, :firma_digital)',
                [
                    'documento_identidad' => $datos['documento_identidad'],
                    'nombre'              => $datos['nombre'],
                    'apellido'            => $datos['apellido'],
                    'edad'                => $datos['edad'],
                    'sexo'                => $datos['sexo'],
                    'pais_residencia_id'  => $datos['pais_residencia_id'],
                    'nacionalidad'        => $datos['nacionalidad'],
                    'correo'              => $datos['correo'],
                    'celular'             => $datos['celular'],
                    'observaciones'       => $datos['observaciones'] ?? null,
                    'hash_integridad'     => $datos['hash_integridad'],
                    'firma_digital'       => $datos['firma_digital'],
                ]
            );

            foreach ($datos['areas_interes'] as $areaId) {
                $this->conexion->ejecutar(
                    'INSERT INTO inscriptor_areas (inscriptor_id, area_id) VALUES (:inscriptor_id, :area_id)',
                    ['inscriptor_id' => $idInscriptor, 'area_id' => $areaId]
                );
            }

            $this->conexion->confirmarTransaccion();
            return $idInscriptor;
        } catch (Exception $e) {
            $this->conexion->revertirTransaccion();
            throw $e;
        }
    }

    /** ¿Ya existe un inscriptor con este documento o correo? */
    public function existeDocumentoOCorreo(string $documento, string $correo): bool
    {
        $fila = $this->conexion->obtenerUno(
            'SELECT id FROM inscriptores WHERE documento_identidad = :doc OR correo = :correo LIMIT 1',
            ['doc' => $documento, 'correo' => $correo]
        );
        return $fila !== false;
    }

    /**
     * Devuelve todos los inscriptores con el nombre de su país y sus
     * áreas de interés concatenadas por comas, para el reporte.
     */
    public function obtenerTodosConDetalle(): array
    {
        $inscriptores = $this->conexion->obtenerTodos(
            'SELECT
                i.id, i.documento_identidad, i.nombre, i.apellido, i.edad, i.sexo,
                i.nacionalidad, i.correo, i.celular, i.observaciones,
                i.hash_integridad, i.firma_digital, i.fecha_registro,
                p.nombre AS pais,
                GROUP_CONCAT(a.nombre ORDER BY a.nombre SEPARATOR \', \') AS areas_interes
             FROM inscriptores i
             INNER JOIN paises p ON p.id = i.pais_residencia_id
             LEFT JOIN inscriptor_areas ia ON ia.inscriptor_id = i.id
             LEFT JOIN areas_interes a ON a.id = ia.area_id
             GROUP BY i.id
             ORDER BY i.fecha_registro DESC'
        );

        return $inscriptores;
    }
}
