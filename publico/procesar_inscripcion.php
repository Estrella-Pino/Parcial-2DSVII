<?php
require_once __DIR__ . '/../controladores/InscripcionControlador.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$controlador = new InscripcionControlador();
$controlador->procesarFormulario($_POST);
