<?php
namespace Dwes\ProyectoVideoclub;

use Dwes\ProyectoVideoclub\Util\SoporteYaAlquiladoException;
use Dwes\ProyectoVideoclub\Util\CupoSuperadoException;
use Dwes\ProyectoVideoclub\Util\SoporteNoEncontradoException;

class Cliente{
    public string $nombre;
    private int $numero;
    private array $soportesAlquilados=[];
    private int $numSoportesAlquilados = 0;
    private int $maxAlquilerConcurrente;


    public function __construct(string $nombre = "ejemplo", int $numero = 0, int $maxAlquilerConcurrente = 3){
        $this->nombre = $nombre;
        $this->numero = $numero;
        $this->maxAlquilerConcurrente = $maxAlquilerConcurrente;

    }

    public function getNumero(): int {
        return $this->numero;
    }

    public function setNumero(int $numero): void {
        $this->numero = $numero;
    }

    public function getNumSoportesAlquilados(): int {
        return $this->numSoportesAlquilados;
    }

    public function muestraResumen(): void{
        echo "<br> Cliente: " . $this->nombre;
        echo "<br>Alquileres: ".$this->numSoportesAlquilados . " ";
        echo "<br>";

    }

    // funciones a parte
    public function estaAlquilado(Soporte $s): bool{
        foreach($this->soportesAlquilados as $x){
            if($s->getNumero() === $x->getNumero()){
                return true;

            }
        }
        return false;
    }
    
    public function alquilar(Soporte $s): Cliente{
        if($this->estaAlquilado($s)){
            throw new SoporteYaAlquiladoException("El cliente ya tiene alquilado el soporte " . $s->titulo);

        }
        
        if($this->numSoportesAlquilados >= $this->maxAlquilerConcurrente){
            throw new CupoSuperadoException("Este cliente tiene el maximo de articulos alquilados. No puede alquilar mas en este videoclub hasta que no devuelva algo");            

        }

        $this->soportesAlquilados[] = $s;
        $this->numSoportesAlquilados++;
        $s->alquilado = true;
        
        echo "<br>Alquilado soporte a: " . $this->nombre;
        $s->muestraResumen();
        
        return $this;
    }

    public function devolver(int $numSoporte): Cliente{
        
        if($this->numSoportesAlquilados == 0){
            throw new Exception("Este cliente no tiene alquilado ningun articulo");

        }

        foreach($this->soportesAlquilados as $sopor => $x){
            
            if($numSoporte == $x->getNumero()){
                $x->alquilado = false;
                unset($this->soportesAlquilados[$sopor]);
                $this->soportesAlquilados = array_values($this->soportesAlquilados);
                $this->numSoportesAlquilados--;
                echo"<br>Soporte devuelto";
                return $this;

            }
        }
        
        throw new Exception("No se ha encontrado el soporte en los alquileres de este cliente");

    }
    public function listarAlquileres(){
        
        if($this->numSoportesAlquilados == 0){
            echo"<br>Este cliente no tiene alquilado ningún elemento";
            return;

        }
        echo "<br>".$this->nombre . " tiene alquilados:". $this->numSoportesAlquilados;

        foreach($this->soportesAlquilados as $sopor){
            $sopor->muestraResumen();

        }
    }
}
?>
