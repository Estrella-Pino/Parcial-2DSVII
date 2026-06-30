<?php
/**
 * Clase Validador
 * Validación de los datos del lado del servidor (PHP).
 * Todos los métodos son estáticos y devuelven true/false,
 * acumulando errores en un arreglo recibido por referencia.
 */
class Validador
{
    public static function esRequerido(?string $valor): bool
    {
        return trim((string) $valor) !== '';
    }

    public static function esDocumentoValido(?string $valor): bool
    {
        // Acepta formatos tipo 8-123-4567, 1234-5678, PE-123456, etc.
        return (bool) preg_match('/^[A-Za-z0-9\-]{5,20}$/', (string) $valor);
    }

    public static function esEdadValida($valor): bool
    {
        if (!is_numeric($valor)) {
            return false;
        }
        $edad = (int) $valor;
        return $edad >= 5 && $edad <= 120;
    }

    public static function esSexoValido(?string $valor): bool
    {
        return in_array($valor, ['Masculino', 'Femenino', 'Otro'], true);
    }

    public static function esCorreoValido(?string $valor): bool
    {
        return filter_var($valor, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function esTelefonoValido(?string $valor): bool
    {
        $digitos = preg_replace('/\D/', '', (string) $valor);
        return strlen($digitos) >= 7 && strlen($digitos) <= 15;
    }

    public static function esEnteroPositivo($valor): bool
    {
        return is_numeric($valor) && (int) $valor > 0;
    }

    public static function esArregloNoVacio($valor): bool
    {
        return is_array($valor) && count($valor) > 0;
    }

    public static function longitudMaxima(?string $valor, int $maximo): bool
    {
        return mb_strlen((string) $valor, 'UTF-8') <= $maximo;
    }

    /**
     * Valida todos los campos del formulario de inscripción.
     * Devuelve un arreglo de errores (vacío si todo es válido).
     */
    public static function validarInscripcion(array $datos): array
    {
        $errores = [];

        if (!self::esRequerido($datos['documento_identidad'] ?? null)) {
            $errores['documento_identidad'] = 'La identidad es obligatoria.';
        } elseif (!self::esDocumentoValido($datos['documento_identidad'])) {
            $errores['documento_identidad'] = 'El formato de la identidad no es válido.';
        }

        if (!self::esRequerido($datos['nombre'] ?? null)) {
            $errores['nombre'] = 'El nombre es obligatorio.';
        } elseif (!self::longitudMaxima($datos['nombre'], 100)) {
            $errores['nombre'] = 'El nombre es demasiado largo.';
        }

        if (!self::esRequerido($datos['apellido'] ?? null)) {
            $errores['apellido'] = 'El apellido es obligatorio.';
        } elseif (!self::longitudMaxima($datos['apellido'], 100)) {
            $errores['apellido'] = 'El apellido es demasiado largo.';
        }

        if (!self::esEdadValida($datos['edad'] ?? null)) {
            $errores['edad'] = 'Ingrese una edad válida (entre 5 y 120 años).';
        }

        if (!self::esSexoValido($datos['sexo'] ?? null)) {
            $errores['sexo'] = 'Seleccione un sexo válido.';
        }

        if (!self::esEnteroPositivo($datos['pais_residencia_id'] ?? null)) {
            $errores['pais_residencia_id'] = 'Seleccione un país de residencia.';
        }

        if (!self::esRequerido($datos['nacionalidad'] ?? null)) {
            $errores['nacionalidad'] = 'La nacionalidad es obligatoria.';
        }

        if (!self::esRequerido($datos['correo'] ?? null)) {
            $errores['correo'] = 'El correo es obligatorio.';
        } elseif (!self::esCorreoValido($datos['correo'])) {
            $errores['correo'] = 'El correo no tiene un formato válido.';
        }

        if (!self::esRequerido($datos['celular'] ?? null)) {
            $errores['celular'] = 'El celular es obligatorio.';
        } elseif (!self::esTelefonoValido($datos['celular'])) {
            $errores['celular'] = 'El celular no tiene un formato válido.';
        }

        if (!self::esArregloNoVacio($datos['areas_interes'] ?? null)) {
            $errores['areas_interes'] = 'Seleccione al menos un tema tecnológico.';
        }

        if (isset($datos['observaciones']) && !self::longitudMaxima($datos['observaciones'], 1000)) {
            $errores['observaciones'] = 'Las observaciones son demasiado largas.';
        }

        return $errores;
    }
}
