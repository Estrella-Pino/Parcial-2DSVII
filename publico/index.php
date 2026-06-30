<?php
require_once __DIR__ . '/../controladores/InscripcionControlador.php';

$controlador = new InscripcionControlador();
$controlador->mostrarFormulario();
