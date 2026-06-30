<?php
/**
 * Clase Sanitizador
 * Limpieza y normalización de datos (Data Cleaning / Data Sanitization)
 * Todos los métodos son estáticos.
 */
class Sanitizador
{
    /** Quita espacios sobrantes y caracteres peligrosos de un texto plano */
    public static function limpiarTexto(?string $valor): string
    {
        $valor = trim($valor ?? '');
        $valor = strip_tags($valor);
        $valor = htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
        return $valor;
    }

    /** Convierte un texto a "Tipo Título" (primera letra de cada palabra en mayúscula) */
    public static function aTituloCaso(?string $valor): string
    {
        $valor = self::limpiarTexto($valor);
        $valor = mb_strtolower($valor, 'UTF-8');
        return mb_convert_case($valor, MB_CASE_TITLE, 'UTF-8');
    }

    /** Sanitiza un correo electrónico */
    public static function limpiarCorreo(?string $valor): string
    {
        $valor = trim($valor ?? '');
        return filter_var($valor, FILTER_SANITIZE_EMAIL);
    }

    /** Deja solo dígitos, espacios y guiones en un número de teléfono o documento */
    public static function limpiarTelefono(?string $valor): string
    {
        $valor = trim($valor ?? '');
        return preg_replace('/[^0-9\-\s]/', '', $valor);
    }

    /** Deja solo dígitos y guiones (para documento de identidad) */
    public static function limpiarDocumento(?string $valor): string
    {
        $valor = trim($valor ?? '');
        return preg_replace('/[^0-9A-Za-z\-]/', '', $valor);
    }

    /** Convierte un valor a entero seguro */
    public static function limpiarEntero($valor): int
    {
        return (int) filter_var($valor, FILTER_SANITIZE_NUMBER_INT);
    }

    /** Sanitiza un arreglo de checkboxes (áreas de interés) a enteros únicos */
    public static function limpiarArregloEnteros($valores): array
    {
        if (!is_array($valores)) {
            return [];
        }
        $limpio = array_map(fn($v) => (int) $v, $valores);
        $limpio = array_filter($limpio, fn($v) => $v > 0);
        return array_values(array_unique($limpio));
    }

    /** Sanitiza un bloque de texto largo (observaciones) conservando saltos de línea */
    public static function limpiarTextoLargo(?string $valor): string
    {
        $valor = trim($valor ?? '');
        $valor = strip_tags($valor);
        return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
    }
}
