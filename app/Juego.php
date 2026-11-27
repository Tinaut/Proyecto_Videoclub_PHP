<?php
namespace Dwes\ProyectoVideoclub;
// include_once "Soporte.php";
// include_once "Resumible.php";

class Juego extends Soporte {
    public string $consola;
    private int $minNumJugadores;
    private int $maxNumJugadores;

    public function __construct(string $titulo, int $numero, float $precio, string $consola = "", int $minNumJugadores = 1, int $maxNumJugadores = 1){
        parent::__construct($titulo,$numero,$precio,$consola,$minNumJugadores,$maxNumJugadores);
        $this->consola = $consola;
        $this->minNumJugadores = $minNumJugadores;
        $this->maxNumJugadores = $maxNumJugadores;
    }

    public function muestraResumen():void{
        
        echo "<br>".get_class($this)." para: ". $this->consola;
        parent::muestraResumen();
        echo "<br>Consola: <strong>" . $this->consola . "</strong>";
        self::muestraJugadoresPosibles();
        
        
    }
    
    public function muestraJugadoresPosibles(){
        
        if($this->minNumJugadores == $this->maxNumJugadores && $this->minNumJugadores == 1){
            echo "<br>Para un Jugador";
        }elseif ($this->minNumJugadores == $this->maxNumJugadores && $this->minNumJugadores !== 1) {
            echo "<br>Para ".$this->minNumJugadores." Jugador";
        }else{
            echo "<br>De <strong>" . $this->minNumJugadores . "</strong> a <strong>" . $this->maxNumJugadores . "</strong> Jugadores";    
        }
    }
}
?>