<?php
/**
 * Clase Conexion
 * Maneja la conexión a la base de datos usando PDO (Singleton)
 * y expone funciones genéricas de acceso a datos.
 */
class Conexion
{
    private static ?Conexion $instancia = null;
    private PDO $pdo;

    // ---- Datos de acceso a la base de datos ----
    private string $host = '127.0.0.1';
    private string $puerto = '3306';
    private string $baseDatos = 'inscripciones_eventos_tech';
    private string $usuario = 'root';
    private string $clave = '';

    private function __construct()
    {
        try {
            $dsn = "mysql:host={$this->host};port={$this->puerto};dbname={$this->baseDatos};charset=utf8mb4";
            $this->pdo = new PDO($dsn, $this->usuario, $this->clave, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die('Error de conexión a la base de datos: ' . $e->getMessage());
        }
    }

    public static function obtenerInstancia(): Conexion
    {
        if (self::$instancia === null) {
            self::$instancia = new Conexion();
        }
        return self::$instancia;
    }

    public function obtenerPDO(): PDO
    {
        return $this->pdo;
    }

    /** Ejecuta un INSERT/UPDATE/DELETE y devuelve filas afectadas */
    public function ejecutar(string $sql, array $parametros = []): int
    {
        $sentencia = $this->pdo->prepare($sql);
        $sentencia->execute($parametros);
        return $sentencia->rowCount();
    }

    /** Inserta y devuelve el ID generado */
    public function insertar(string $sql, array $parametros = []): int
    {
        $sentencia = $this->pdo->prepare($sql);
        $sentencia->execute($parametros);
        return (int) $this->pdo->lastInsertId();
    }

    /** Devuelve todas las filas de una consulta SELECT */
    public function obtenerTodos(string $sql, array $parametros = []): array
    {
        $sentencia = $this->pdo->prepare($sql);
        $sentencia->execute($parametros);
        return $sentencia->fetchAll();
    }

    /** Devuelve una sola fila de una consulta SELECT */
    public function obtenerUno(string $sql, array $parametros = []): array|false
    {
        $sentencia = $this->pdo->prepare($sql);
        $sentencia->execute($parametros);
        return $sentencia->fetch();
    }

    /** Inicia una transacción */
    public function iniciarTransaccion(): void
    {
        $this->pdo->beginTransaction();
    }

    public function confirmarTransaccion(): void
    {
        $this->pdo->commit();
    }

    public function revertirTransaccion(): void
    {
        $this->pdo->rollBack();
    }
}
