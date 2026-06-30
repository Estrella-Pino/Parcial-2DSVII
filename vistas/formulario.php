<?php
$tituloPagina = 'iTECH - Inscripción al Evento';
require __DIR__ . '/parciales/encabezado.php';

$v = fn(string $campo) => htmlspecialchars($datosPrevios[$campo] ?? '');
$areasPrevias = $datosPrevios['areas_interes'] ?? [];
?> 
<div class="contenedor">
    <div class="tarjeta">
        <h2>Formulario de Inscripción</h2>
        <p>Completa tus datos para participar en el evento iTECH <?= date('Y') ?>.</p>

        <form action="procesar_inscripcion.php" method="POST" novalidate>

            <div class="fila-campos">
                <div class="campo">
                    <label for="documento_identidad">Documento de Identificación</label>
                    <input type="text" id="documento_identidad" name="documento_identidad"
                           value="<?= $v('documento_identidad') ?>" placeholder="8-123-4567" required>
                    <?php if (!empty($errores['documento_identidad'])): ?>
                        <span class="error"><?= htmlspecialchars($errores['documento_identidad']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="campo">
                    <label for="edad">Edad</label>
                    <input type="number" id="edad" name="edad" min="5" max="120"
                           value="<?= $v('edad') ?>" required>
                    <?php if (!empty($errores['edad'])): ?>
                        <span class="error"><?= htmlspecialchars($errores['edad']) ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="fila-campos">
                <div class="campo">
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" value="<?= $v('nombre') ?>" required>
                    <?php if (!empty($errores['nombre'])): ?>
                        <span class="error"><?= htmlspecialchars($errores['nombre']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="campo">
                    <label for="apellido">Apellido</label>
                    <input type="text" id="apellido" name="apellido" value="<?= $v('apellido') ?>" required>
                    <?php if (!empty($errores['apellido'])): ?>
                        <span class="error"><?= htmlspecialchars($errores['apellido']) ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="fila-campos">
                <div class="campo">
                    <label for="sexo">Sexo</label>
                    <select id="sexo" name="sexo" required>
                        <option value="">-- Seleccione --</option>
                        <?php foreach (['Masculino', 'Femenino', 'Otro'] as $opcion): ?>
                            <option value="<?= $opcion ?>" <?= ($datosPrevios['sexo'] ?? '') === $opcion ? 'selected' : '' ?>>
                                <?= $opcion ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (!empty($errores['sexo'])): ?>
                        <span class="error"><?= htmlspecialchars($errores['sexo']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="campo">
                    <label for="pais_residencia_id">País de Residencia</label>
                    <select id="pais_residencia_id" name="pais_residencia_id" required>
                        <option value="">-- Seleccione --</option>
                        <?php foreach ($paises as $pais): ?>
                            <option value="<?= $pais['id'] ?>"
                                <?= (string)($datosPrevios['pais_residencia_id'] ?? '') === (string)$pais['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($pais['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (!empty($errores['pais_residencia_id'])): ?>
                        <span class="error"><?= htmlspecialchars($errores['pais_residencia_id']) ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="campo">
                <label for="nacionalidad">Nacionalidad</label>
                <input type="text" id="nacionalidad" name="nacionalidad" value="<?= $v('nacionalidad') ?>" required>
                <?php if (!empty($errores['nacionalidad'])): ?>
                    <span class="error"><?= htmlspecialchars($errores['nacionalidad']) ?></span>
                <?php endif; ?>
            </div>

            <div class="fila-campos">
                <div class="campo">
                    <label for="correo">Correo</label>
                    <input type="email" id="correo" name="correo" value="<?= $v('correo') ?>" required>
                    <?php if (!empty($errores['correo'])): ?>
                        <span class="error"><?= htmlspecialchars($errores['correo']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="campo">
                    <label for="celular">Celular</label>
                    <input type="tel" id="celular" name="celular" value="<?= $v('celular') ?>" placeholder="6000-0000" required>
                    <?php if (!empty($errores['celular'])): ?>
                        <span class="error"><?= htmlspecialchars($errores['celular']) ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="campo">
                <label>Tema Tecnológico que le gustaría aprender</label>
                <div class="grupo-checkbox">
                    <?php foreach ($areas as $area): ?>
                        <label>
                            <input type="checkbox" name="areas_interes[]" value="<?= $area['id'] ?>"
                                <?= in_array($area['id'], $areasPrevias) ? 'checked' : '' ?>>
                            <?= htmlspecialchars($area['nombre']) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (!empty($errores['areas_interes'])): ?>
                    <span class="error"><?= htmlspecialchars($errores['areas_interes']) ?></span>
                <?php endif; ?>
            </div>

            <div class="campo">
                <label for="observaciones">Observaciones o Consulta sobre el evento</label>
                <textarea id="observaciones" name="observaciones"><?= $v('observaciones') ?></textarea>
                <?php if (!empty($errores['observaciones'])): ?>
                    <span class="error"><?= htmlspecialchars($errores['observaciones']) ?></span>
                <?php endif; ?>
            </div>

            <button type="submit" class="boton-primario">Inscribirme</button>
            <a href="reporte.php" class="boton-secundario">Ver reporte</a>
        </form>
    </div>
</div>

<?php require __DIR__ . '/parciales/pie.php'; ?>
