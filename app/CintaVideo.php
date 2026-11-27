<?php
namespace Dwes\ProyectoVideoclub;


class CintaVideo extends Soporte {
    private int $duracion;
    
    public function __construct(string $titulo, int $numero, float $precio, int $duracion = 0){
        parent::__construct($titulo,$numero,$precio,$duracion);   
        $this->duracion = $duracion;
    }

    public function muestraResumen():void{
        
        echo "<br>Película en ".get_class($this).":";
        parent::muestraResumen();
        echo "<br>Duracion: <strong>" . $this->duracion . "</strong>";
        echo"<br>";
    }
        
    
}
?>