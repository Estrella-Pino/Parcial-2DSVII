<?php
$tituloPagina = 'iTECH - Reporte de Inscritos';
require __DIR__ . '/parciales/encabezado.php';
?>
<div class="contenedor" style="max-width: 1100px;">
    <div class="tarjeta">
        <div class="barra-acciones">
            <h2 style="margin:0;">Reporte de Inscritos</h2>
            <div>
                <a href="exportar_excel.php" class="boton-secundario">Exportar a Excel</a>
                <a href="index.php" class="boton-secundario">Nueva inscripción</a>
            </div>
        </div>

        <?php if (isset($_GET['registrado'])): ?>
            <div class="alerta-exito"> Inscripción registrada y firmada digitalmente con éxito.</div>
        <?php endif; ?>

        <div style="overflow-x:auto;">
            <table class="tabla-reporte">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Documento</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Edad</th>
                        <th>Sexo</th>
                        <th>País</th>
                        <th>Correo</th>
                        <th>Celular</th>
                        <th>Temas de Interés</th>
                        <th>Fecha</th>
                        <th>Integridad</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($inscritos)): ?>
                        <tr><td colspan="12" style="text-align:center; padding:20px;">Aún no hay inscritos registrados.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($inscritos as $fila): ?>
                        <tr>
                            <td><?= $fila['id'] ?></td>
                            <td><?= htmlspecialchars($fila['documento_identidad']) ?></td>
                            <td><?= htmlspecialchars($fila['nombre']) ?></td>
                            <td><?= htmlspecialchars($fila['apellido']) ?></td>
                            <td><?= $fila['edad'] ?></td>
                            <td><?= htmlspecialchars($fila['sexo']) ?></td>
                            <td><?= htmlspecialchars($fila['pais']) ?></td>
                            <td><?= htmlspecialchars($fila['correo']) ?></td>
                            <td><?= htmlspecialchars($fila['celular']) ?></td>
                            <td><?= htmlspecialchars($fila['areas_interes'] ?? '') ?></td>
                            <td><?= htmlspecialchars($fila['fecha_registro']) ?></td>
                            <td>
                                <?php if ($fila['integro']): ?>
                                    <span class="indicador verde">🟢 Validado</span>
                                <?php else: ?>
                                    <span class="indicador rojo">🔴 Corrompido</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . '/parciales/pie.php'; ?>
