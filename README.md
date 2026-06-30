# Parcial-EstrellaP — Inscripción al Evento iTECH 2025

Proyecto de Programar en PHP (Parcial II - Desarrollo de Software).
Formulario de inscripción a evento tecnológico con base de datos MySQL,
arquitectura MVC, validaciones, sanitización y firma digital con OpenSSL.

## 1. Instalación (WAMP)

1. Copia toda la carpeta `Parcial-EstrellaP` dentro de `C:\wamp64\www\`.
2. Abre `http://localhost/phpmyadmin/` (o la ruta que pida tu profesora) e
   importa el archivo `sql/base_datos_eventos_estrella.sql`
   (esto crea la base `inscripciones_eventos_tech` con sus tablas y datos
   iniciales de países y áreas de interés).
3. Revisa `config/Conexion.php`: por defecto usa usuario `root` sin
   contraseña (configuración típica de WAMP). Ajusta `$usuario`/`$clave`
   si tu WAMP tiene otra configuración.
4. Abre en el navegador: `http://localhost/Parcial-EstrellaP/publico/`

La primera vez que alguien se inscribe, el sistema genera automáticamente
un par de llaves RSA (`config/llaves/privada.pem` y `publica.pem`) que se
usan para firmar digitalmente los datos. **No borres esa carpeta** o se
perderá la validez de las firmas ya guardadas.

## 2. Estructura del proyecto (MVC)

```
Parcial-EstrellaP/
├── config/
│   └── Conexion.php          # Conexión PDO (Singleton) + funciones de BD
├── modelos/
│   ├── Inscriptor.php        # CRUD de inscritos + relación con áreas
│   ├── Pais.php
│   └── AreaInteres.php
├── ayudantes/
│   ├── Validador.php         # Validación server-side (métodos estáticos)
│   ├── Sanitizador.php       # Sanitización / Data Cleaning (métodos estáticos)
│   └── Firmador.php          # Hash SHA-256 + firma digital OpenSSL
├── controladores/
│   ├── InscripcionControlador.php
│   └── ReporteControlador.php
├── vistas/
│   ├── formulario.php
│   ├── reporte.php
│   └── parciales/ (encabezado.php, pie.php)
├── publico/                  # Carpeta raíz accesible desde el navegador
│   ├── index.php             # Muestra el formulario
│   ├── procesar_inscripcion.php
│   ├── reporte.php
│   ├── exportar_excel.php
│   └── assets/css/estilos.css
└── sql/base_datos_eventos_estrella.sql
```

## 3. Cómo cumple cada punto del parcial

| # | Requisito | Dónde está |
|---|-----------|------------|
| 1-7 | Campos del formulario | `vistas/formulario.php` |
| 8-9 | Correo/celular con restricciones en BD | `sql/...sql` (UNIQUE), `Validador.php` |
| 10 | Checkbox de temas tecnológicos | `vistas/formulario.php` + tabla `areas_interes` |
| 11 | Observaciones | `vistas/formulario.php` |
| 12 | Footer con año actual y datos de contacto | `vistas/parciales/pie.php` |
| 13 | CSS a color | `publico/assets/css/estilos.css` |
| 14-16 | BD + clase de conexión + tablas | `config/Conexion.php`, `sql/...sql` |
| 17 | FKs con ON DELETE RESTRICT / ON UPDATE CASCADE | `sql/base_datos_eventos_estrella.sql` |
| 18 | Reporte con temas separados por comas | `modelos/Inscriptor.php` (GROUP_CONCAT) + `vistas/reporte.php` |
| 19 | Exportar a Excel | `controladores/ReporteControlador.php::exportarExcel()` |
| 20 | Indicador verde/rojo + firma OpenSSL | `ayudantes/Firmador.php` |
| 21 | Validación PHP (clase con métodos estáticos) | `ayudantes/Validador.php` |
| 22 | Sanitización (clase con métodos estáticos) | `ayudantes/Sanitizador.php` |
| 23 | Nombres en Tipo Título al guardar | `Sanitizador::aTituloCaso()` |
| 24 | Modelo MVC agrupado por responsabilidad | carpetas `modelos/`, `vistas/`, `controladores/` |

## 4. Cómo funciona el indicador verde/rojo (punto 20)

Al guardar un inscrito, se concatenan sus datos sensibles (nombre,
apellido, documento, correo, celular, sexo), se calcula un hash SHA-256
y se firma ese hash con una llave privada RSA (`openssl_sign`). Ambos
valores (`hash_integridad` y `firma_digital`) se guardan en la fila.

Cada vez que se genera el reporte, el sistema vuelve a calcular el hash
con los datos *actuales* de la base de datos y verifica la firma con la
llave pública (`openssl_verify`). Si alguien edita esos campos
directamente en la base de datos (por fuera del sistema), el hash ya no
coincidirá y el registro se marcará en rojo como "Corrompido".

## 5. Notas

- Requiere PHP 8.1+ con extensión `openssl` y `pdo_mysql` habilitadas
  (ambas vienen activas por defecto en WAMP).
- El export a Excel genera un archivo `.xls` (tabla HTML con encabezado
  `application/vnd.ms-excel`), que Excel abre de forma nativa — no
  requiere librerías externas como PhpSpreadsheet.
