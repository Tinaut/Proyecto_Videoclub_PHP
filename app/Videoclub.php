<?php

namespace Dwes\ProyectoVideoclub;

use Dwes\ProyectoVideoclub\Util\VideoclubException;
use Dwes\ProyectoVideoclub\Util\ClienteNoEncontradoException;
use Dwes\ProyectoVideoclub\Util\SoporteNoEncontradoException;


class Videoclub{
    private string $nombre;
    private $productos = [];
    private $numProductos = 0;
    private $socios = [];
    private $numSocios = 0;

    public function __construct($nombre) {
        $this->nombre = $nombre;
    }


    public function incluirCintaVideo($titulo, $precio, $duracion): void {
        $this->numProductos++;
        $cinta = new CintaVideo($titulo, $this->numProductos, $precio, $duracion);
        $this->incluirProducto($cinta);
    }

    public function incluirDvd($titulo, $precio, $idiomas, $pantalla): void {
        $this->numProductos++;
        $dvd = new Dvd($titulo, $this->numProductos, $precio, $idiomas, $pantalla);
        $this->incluirProducto($dvd);
    }

    public function incluirJuego($titulo, $precio, $consola, $minJ, $maxJ): void {
        $this->numProductos++;
        $juego = new Juego($titulo, $this->numProductos, $precio, $consola, $minJ, $maxJ);
        $this->incluirProducto($juego);
    }


    private function incluirProducto(Soporte $producto): void{
        
        $this->productos[] = $producto;
        $this->numProductos++;
        echo "<br>Incluido soporte " . $this->numProductos . "<br>";
    }


    public function incluirSocio($nombre, $maxAlquileresConcurrentes = 3): void {
        $this->numSocios++;
        $cliente = new Cliente($nombre, $this->numSocios, $maxAlquileresConcurrentes);
        $this->socios[] = $cliente;
        echo "<br>Incluido socio " . $cliente->numSocios;
    }

    public function listarProductos(): void {
        echo "<br>Listado de los " . $this->numProductos . " productos:<br>";
        
        foreach ($this->productos as $index => $producto) {
            echo "<br>".($index + 1) . ". ";
            $producto->muestraResumen();
            echo"<br>";
        }
    }
    
    public function listarSocios(): void {
        echo "<br>Listado de socios:";
        
        foreach ($this->socios as $socio) {
    
            $socio->muestraResumen();
            $socio->listarAlquileres();
            
            echo"<br>";
        }
    }

    public function alquilaSocioProducto($numeroCliente, $numeroSoporte)  {
        try {
            $esteSocio;
            foreach ($this->socios as $socio) {
                if($socio->getNumero()==$numeroCliente){
                    
                    foreach ($this->productos as $producto) {
                        if($producto->getNumero() == $numeroSoporte){
                            $socio->alquilar($producto);                
                        }
                    }
                }
            }

        } catch (VideoclubException $th) {
            //throw $th;
            echo "<br><strong>".$th->getMessage()."</strong>";
        }
        return $this;
        
    }
    
}
?>