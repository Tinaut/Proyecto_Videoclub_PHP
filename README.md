# 🎬 Videoclub

Proyecto sencillo en **PHP** que simula el backend de un videoclub. Permite gestionar los soportes que se alquilan (películas en DVD, cintas de video y videojuegos), los clientes/socios y los alquileres y devoluciones.

## 📋 Funcionalidades

- Gestión de películas (DVD y cintas de video) y videojuegos.
- Gestión de clientes/socios.
- Alquileres y devoluciones.
- Control de errores mediante excepciones propias (cliente o soporte no encontrado, cupo superado, soporte ya alquilado).

## 🧰 Requisitos

- PHP 8 o superior

## 📁 Estructura del proyecto

```
videoclub/
├── app/
│   ├── Util/
│   │   ├── ClienteNoEncontradoException.php
│   │   ├── CupoSuperadoException.php
│   │   ├── SoporteNoEncontradoException.php
│   │   ├── SoporteYaAlquiladoException.php
│   │   └── VideoclubException.php
│   ├── CintaVideo.php
│   ├── Cliente.php
│   ├── Dvd.php
│   ├── Juego.php
│   ├── Resumible.php
│   ├── Soporte.php
│   └── Videoclub.php
├── test/
│   ├── inicio.php
│   ├── inicio2.php
│   └── inicio3.php
├── vendor/
└── autoload.php
```

### Descripción de los ficheros

| Fichero | Descripción |
|---------|-------------|
| `app/Soporte.php` | Soporte alquilable del videoclub |
| `app/CintaVideo.php` | Soporte de tipo cinta de video |
| `app/Dvd.php` | Soporte de tipo DVD |
| `app/Juego.php` | Soporte de tipo videojuego |
| `app/Cliente.php` | Cliente/socio del videoclub |
| `app/Videoclub.php` | Clase principal que gestiona soportes, clientes y alquileres |
| `app/Resumible.php` | _(completar)_ |
| `app/Util/*Exception.php` | Excepciones propias del proyecto |
| `test/inicio*.php` | Scripts de prueba |
| `autoload.php` | Carga automática de las clases |

## ⚠️ Excepciones

| Excepción | Cuándo se lanza |
|-----------|-----------------|
| `VideoclubException` | _(completar)_ |
| `ClienteNoEncontradoException` | _(completar)_ |
| `SoporteNoEncontradoException` | _(completar)_ |
| `SoporteYaAlquiladoException` | _(completar)_ |
| `CupoSuperadoException` | _(completar)_ |

## 🚀 Ejecución

Desde la raíz del proyecto, ejecuta uno de los scripts de prueba:

```bash
php test/inicio.php
```

## 💾 Almacenamiento de datos

_(Pendiente de definir)_