<?php
require_once __DIR__ . '/../modelos/Inscriptor.php';
require_once __DIR__ . '/../ayudantes/Firmador.php';

/**
 * Controlador ReporteControlador
 * Genera el reporte de inscritos con el indicador visual de integridad
 * (verde = íntegro, rojo = corrompido/alterado) y permite exportar a Excel.
 */
class ReporteControlador
{
    private Inscriptor $modeloInscriptor;

    public function __construct()
    {
        $this->modeloInscriptor = new Inscriptor();
    }

    /** Devuelve los inscritos ya enriquecidos con su estado de integridad */
    private function obtenerInscritosConIntegridad(): array
    {
        $inscritos = $this->modeloInscriptor->obtenerTodosConDetalle();

        foreach ($inscritos as &$fila) {
            $fila['integro'] = Firmador::esIntegro($fila);
        }
        unset($fila);

        return $inscritos;
    }

    /** Muestra la vista de reporte en pantalla */
    public function mostrarReporte(): void
    {
        $inscritos = $this->obtenerInscritosConIntegridad();
        require __DIR__ . '/../vistas/reporte.php';
    }

    /** Exporta el reporte a un archivo Excel (.xls) */
    public function exportarExcel(): void
    {
        $inscritos = $this->obtenerInscritosConIntegridad();

        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="reporte_inscritos_' . date('Y-m-d') . '.xls"');
        header('Pragma: no-cache');
        header('Expires: 0');

        echo "\xEF\xBB\xBF"; // BOM para acentos correctos en Excel
        ?>
        <table border="1">
            <thead>
                <tr style="background-color:#0E7C7B; color:#ffffff; font-weight:bold;">
                    <th>ID</th>
                    <th>Documento</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Edad</th>
                    <th>Sexo</th>
                    <th>País</th>
                    <th>Nacionalidad</th>
                    <th>Correo</th>
                    <th>Celular</th>
                    <th>Temas de Interés</th>
                    <th>Observaciones</th>
                    <th>Fecha de Registro</th>
                    <th>Integridad</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($inscritos as $fila): ?>
                <tr>
                    <td><?= htmlspecialchars((string) $fila['id']) ?></td>
                    <td><?= htmlspecialchars($fila['documento_identidad']) ?></td>
                    <td><?= htmlspecialchars($fila['nombre']) ?></td>
                    <td><?= htmlspecialchars($fila['apellido']) ?></td>
                    <td><?= htmlspecialchars((string) $fila['edad']) ?></td>
                    <td><?= htmlspecialchars($fila['sexo']) ?></td>
                    <td><?= htmlspecialchars($fila['pais']) ?></td>
                    <td><?= htmlspecialchars($fila['nacionalidad']) ?></td>
                    <td><?= htmlspecialchars($fila['correo']) ?></td>
                    <td><?= htmlspecialchars($fila['celular']) ?></td>
                    <td><?= htmlspecialchars($fila['areas_interes'] ?? '') ?></td>
                    <td><?= htmlspecialchars($fila['observaciones'] ?? '') ?></td>
                    <td><?= htmlspecialchars($fila['fecha_registro']) ?></td>
                    <td><?= $fila['integro'] ? 'Válido' : 'Corrompido' ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php
        exit;
    }
}
