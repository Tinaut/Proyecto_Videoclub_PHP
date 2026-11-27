<?php
spl_autoload_register(function ($clase) {
    $prefijo = "Dwes\\ProyectoVideoclub\\";
    $carpeta = __DIR__ . "/app/";


    if(strncmp($clase, $prefijo, strlen($prefijo)) !== 0){
        return;

    }

    $claseRelativa = substr($clase, strlen($prefijo));
    $archivo = $carpeta . str_replace("\\", "/", $claseRelativa) . ".php";

    if(file_exists($archivo)){
        require_once $archivo;

    }
});
