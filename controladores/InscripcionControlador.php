<?php
require_once __DIR__ . '/../modelos/Inscriptor.php';
require_once __DIR__ . '/../modelos/Pais.php';
require_once __DIR__ . '/../modelos/AreaInteres.php';
require_once __DIR__ . '/../ayudantes/Sanitizador.php';
require_once __DIR__ . '/../ayudantes/Validador.php';
require_once __DIR__ . '/../ayudantes/Firmador.php';

/**
 * Controlador InscripcionControlador
 * Orquesta el flujo: recibir POST -> sanitizar -> validar -> firmar -> guardar.
 */
class InscripcionControlador
{
    private Inscriptor $modeloInscriptor;
    private Pais $modeloPais;
    private AreaInteres $modeloArea;

    public function __construct()
    {
        $this->modeloInscriptor = new Inscriptor();
        $this->modeloPais = new Pais();
        $this->modeloArea = new AreaInteres();
    }

    /** Muestra el formulario (acción index) */
    public function mostrarFormulario(array $errores = [], array $datosPrevios = []): void
    {
        $paises = $this->modeloPais->obtenerTodos();
        $areas = $this->modeloArea->obtenerTodas();
        require __DIR__ . '/../vistas/formulario.php';
    }

    /** Procesa el envío del formulario (acción guardar) */
    public function procesarFormulario(array $entrada): void
    {
        // 1) Sanitización
        $datos = [
            'documento_identidad' => Sanitizador::limpiarDocumento($entrada['documento_identidad'] ?? ''),
            'nombre'              => Sanitizador::aTituloCaso($entrada['nombre'] ?? ''),
            'apellido'            => Sanitizador::aTituloCaso($entrada['apellido'] ?? ''),
            'edad'                => Sanitizador::limpiarEntero($entrada['edad'] ?? ''),
            'sexo'                => Sanitizador::limpiarTexto($entrada['sexo'] ?? ''),
            'pais_residencia_id'  => Sanitizador::limpiarEntero($entrada['pais_residencia_id'] ?? ''),
            'nacionalidad'        => Sanitizador::aTituloCaso($entrada['nacionalidad'] ?? ''),
            'correo'              => Sanitizador::limpiarCorreo($entrada['correo'] ?? ''),
            'celular'             => Sanitizador::limpiarTelefono($entrada['celular'] ?? ''),
            'observaciones'       => Sanitizador::limpiarTextoLargo($entrada['observaciones'] ?? ''),
            'areas_interes'       => Sanitizador::limpiarArregloEnteros($entrada['areas_interes'] ?? []),
        ];

        // 2) Validación
        $errores = Validador::validarInscripcion($datos);

        if (empty($errores) && $this->modeloInscriptor->existeDocumentoOCorreo($datos['documento_identidad'], $datos['correo'])) {
            $errores['documento_identidad'] = 'Ya existe un inscrito con ese documento o correo.';
        }

        if (!empty($errores)) {
            $this->mostrarFormulario($errores, $datos);
            return;
        }

        // 3) Auditoría de integridad: hash + firma digital (OpenSSL)
        $datos['hash_integridad'] = Firmador::generarHash($datos);
        $datos['firma_digital'] = Firmador::firmar($datos['hash_integridad']);

        // 4) Persistencia
        $this->modeloInscriptor->crear($datos);

        header('Location: reporte.php?registrado=1');
        exit;
    }
}
