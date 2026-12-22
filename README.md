# Proyecto Videoclub (PHP)

> Proyecto personal de clase (Desarrollo Web en Entorno Servidor - DAW).

Pequeño backend en PHP que simula un videoclub: gestiona un catálogo de productos (cintas de vídeo, DVD y videojuegos), una lista de socios y los alquileres y devoluciones, controlando que cada socio no supere su cupo de alquileres.

Es un proyecto formativo de la asignatura **Desarrollo Web en Entorno Servidor (2º DAW)**. No tiene base de datos ni ficheros: todos los datos viven en arrays en memoria mientras se ejecuta cada script.

> Al ser un proyecto formativo, las clases hacen `echo` para mostrar información y poder comprobar el resultado en el navegador. En una aplicación real esto no se haría.

## Requisitos

- PHP 8 o superior.
- Un servidor web con PHP (por ejemplo XAMPP), con la carpeta `videoclub` dentro de la raíz web (`htdocs`).

## Cómo probarlo

Con el servidor arrancado, abre en el navegador los archivos de prueba:

- `http://localhost/videoclub/test/inicio.php`: crea una cinta, un DVD y un juego y muestra sus precios y resúmenes.
- `http://localhost/videoclub/test/inicio2.php`: clientes que alquilan y devuelven soportes.
- `http://localhost/videoclub/test/inicio3.php`: el videoclub completo (catálogo, socios, alquileres, devoluciones y contadores).

## Ejemplo de uso

```php
<?php
include_once __DIR__ . "/autoload.php";

use Dwes\ProyectoVideoclub\Videoclub;

$vc = new Videoclub("Severo 8A");
$vc->incluirJuego("God of War", 19.99, "PS4", 1, 1);
$vc->incluirDvd("Origen", 4.5, "es,en,fr", "16:9");
$vc->incluirSocio("Amancio Ortega");

$vc->alquilaSocioProducto(1, 1)->alquilaSocioProducto(1, 2);   // socio 1 alquila los productos 1 y 2
$vc->devolverSocioProductos(1, [1, 2]);                        // y los devuelve a la vez

echo $vc->getNumTotalAlquileres();   // 2
```

Los productos y los socios se numeran solos, empezando en 1, en el orden en que se incluyen.

## Estructura

```
videoclub/
├── autoload.php
├── app/
│   ├── Soporte.php
│   ├── CintaVideo.php
│   ├── Dvd.php
│   ├── Juego.php
│   ├── Resumible.php
│   ├── Cliente.php
│   ├── Videoclub.php
│   └── Util/
│       ├── VideoclubException.php
│       ├── SoporteYaAlquiladoException.php
│       ├── CupoSuperadoException.php
│       ├── SoporteNoEncontradoException.php
│       └── ClienteNoEncontradoException.php
├── test/
│   ├── inicio.php
│   ├── inicio2.php
│   └── inicio3.php
└── vendor/        (reservada para librerías externas; de momento vacía)
```

Todas las clases están en el namespace `Dwes\ProyectoVideoclub` (las excepciones, en `Dwes\ProyectoVideoclub\Util`) y se cargan solas gracias a `autoload.php`.

## Clases

| Clase | Qué hace |
|---|---|
| `Resumible` | Interfaz que obliga a ofrecer `muestraResumen()`. |
| `Soporte` | Clase abstracta, padre de todos los productos. Guarda título, número, precio (IVA del 21 %) y si está alquilado. |
| `CintaVideo`, `Dvd`, `Juego` | Tipos de soporte; añaden duración, idiomas y formato de pantalla, o consola y número de jugadores. |
| `Cliente` | Socio del videoclub. Alquila y devuelve soportes (hasta un máximo, 3 por defecto) y lanza excepciones si algo falla. |
| `Videoclub` | Catálogo y socios. Numera automáticamente, alquila y devuelve (de uno en uno o varios a la vez), captura las excepciones e informa, y lleva los contadores de productos alquilados y de alquileres totales. |

Los métodos de alquiler y devolución de `Cliente` y `Videoclub` devuelven `$this`, así que se pueden encadenar:

```php
$vc->alquilaSocioProducto(1, 2)->alquilaSocioProducto(1, 3);
```

## Excepciones

Todas heredan de `VideoclubException`:

| Excepción | Cuándo se lanza |
|---|---|
| `SoporteYaAlquiladoException` | El soporte ya lo tiene el cliente (o lo tiene otro cliente). |
| `CupoSuperadoException` | El cliente ha alcanzado su máximo de alquileres. |
| `SoporteNoEncontradoException` | El soporte no existe o el cliente no lo tiene alquilado. |
| `ClienteNoEncontradoException` | El socio no existe en el videoclub. |

`Cliente` las lanza y `Videoclub` las captura e informa al usuario.

## Notas sobre las pruebas

- `inicio2.php` **no captura las excepciones a propósito**: `Cliente` las lanza y nadie las recoge, así que el script se detiene en la primera que salta (al volver a alquilar el soporte 1).
- `inicio3.php` conserva el código del enunciado tal cual. Su comentario dice que `alquilaSocioProducto(1, 6)` se rechaza por cupo, pero el socio 1 (Amancio Ortega) tiene el cupo por defecto (3), así que ese alquiler sí se acepta.

## Cómo se ha construido

El proyecto se desarrolla en cinco partes: modelo básico, mejora del diseño (clase abstracta, interfaz y encadenamiento), organización del código (namespaces y autoload), gestión de errores con excepciones y control de los alquileres. Esta carpeta es el resultado final; las carpetas `videoclub-parte1` a `videoclub-parte4` son copias del estado al terminar cada una de las cuatro primeras partes.