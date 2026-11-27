<?php
// Carga automática de las clases del namespace Dwes\ProyectoVideoclub
spl_autoload_register(function ($clase) {
    $subcarpetas = "Dwes\\ProyectoVideoclub\\";
    $carpetaBase = __DIR__ . "/app/";

    // Si la clase no es de nuestro namespace, no hacemos nada
    if (strncmp($clase, $subcarpetas, strlen($subcarpetas)) !== 0) {
        return;
    }

    // Quitamos el prefijo y cambiamos \ por /
    $claseRelativa = substr($clase, strlen($subcarpetas));
    $archivo = $carpetaBase . str_replace("\\", "/", $claseRelativa) . ".php";

    if (file_exists($archivo)) {
        require_once $archivo;
    }
});
