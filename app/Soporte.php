<?php
namespace Dwes\ProyectoVideoclub;


abstract class Soporte implements Resumible{
    public string $titulo;
    protected int $numero;
    private float $precio;
    
    private static float $IVA =0.21;

    public function __construct(string $titulo = "", int $numero = 0, float $precio = 0){
        $this->titulo = $titulo;
        $this->numero = $numero;
        $this->precio = $precio;
        
    }

    public function getPrecio(): float{
        $redondeado = round($this->precio, 2);
        return $redondeado;

    }
    public function getPrecioConIVA(): float{
        $redondeado = $this->precio + ($this->precio * self::$IVA);
        $redondeado = round($redondeado, 2);
        return $redondeado;

    }
    public function getNumero(): int{
        return $this->numero;

    }
    
    

    public function muestraResumen():void{
        echo "<br><strong>" . $this->titulo . "</strong>";
        echo "<br><span>".$this->precio ."€ (IVA no incluido)</span>";
        
    }
}
?>