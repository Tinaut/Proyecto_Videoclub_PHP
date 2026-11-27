<?php
namespace Dwes\ProyectoVideoclub;

use Dwes\ProyectoVideoclub\Util\VideoclubException;
use Dwes\ProyectoVideoclub\Util\ClienteNoEncontradoException;
use Dwes\ProyectoVideoclub\Util\SoporteNoEncontradoException;

class Videoclub{
    private $nombre;
    private $productos = [];
    private $numProductos = 0;
    private $socios = [];
    private $numSocios = 0;

    public function __construct($nombre){
        $this->nombre = $nombre;
    }
    
    public function getNumProductosAlquilados(): int{
        return $this->numProductosAlquilados;

    }

    public function getNumTotalAlquileres(): int{
        return $this->numTotalAlquileres;

    }

    public function incluirCintaVideo($titulo, $precio, $duracion): void{
        
        $cinta = new CintaVideo($titulo, $this->numProductos, $precio, $duracion);
        $this->incluirProducto($cinta);
    }

    public function incluirDvd($titulo, $precio, $idiomas, $pantalla): void{
        
        $dvd = new Dvd($titulo, $this->numProductos, $precio, $idiomas, $pantalla);
        $this->incluirProducto($dvd);
    }

    public function incluirJuego($titulo, $precio, $consola, $minJ, $maxJ): void{
        
        $juego = new Juego($titulo, $this->numProductos, $precio, $consola, $minJ, $maxJ);
        $this->incluirProducto($juego);
    }


    private function incluirProducto(Soporte $producto): void{
        $this->numProductos++;
        $this->productos[] = $producto;
        echo "<br>Incluido soporte " . $this->numProductos . "<br>";
    }


    public function incluirSocio($nombre, $maxAlquileresConcurrentes = 3): void{
        $this->numSocios++;
        $cliente = new Cliente($nombre, $this->numSocios, $maxAlquileresConcurrentes);
        $this->socios[] = $cliente;
        echo "<br>Incluido socio " . $this->numSocios;

    }

    public function listarProductos(): void{
        echo "<br>Listado de los " . $this->numProductos . " productos:<br>";
        
        foreach($this->productos as $index => $producto){
            echo "<br>".($index + 1) . ". ";
            $producto->muestraResumen();
            echo"<br>";

        }
    }

    public function listarSocios(): void{
        echo "<br>Listado de socios:";
        
        foreach($this->socios as $socio){
    
            $socio->muestraResumen();
            $socio->listarAlquileres();
            
            echo"<br>";

        }
    }

    public function buscarSocio(int $numeroCliente): ?Cliente{
        foreach($this->socios as $socio){
            if($socio->getNumero() === $numeroCliente){
                return $socio;

            }
        }
        return null;
    }

    public function buscarProducto(int $numeroSoporte): ?Soporte{
        foreach($this->productos as $producto){
            if($producto->getNumero() === $numeroSoporte){
                return $producto;

            }
        }
        return null;
    }

    public function alquilaSocioProducto(int $numeroCliente, int $numeroSoporte): self{
        try {
            $socio = $this->buscarSocio($numeroCliente);
            if(!$socio){
                throw new ClienteNoEncontradoException("El socio numero " . $numeroCliente . " no existe");

            }

            $producto = $this->buscarProducto($numeroSoporte);
            if(!$producto){
                throw new SoporteNoEncontradoException("El soporte numero " . $numeroSoporte . " no existe");

            }

            $socio->alquilar($producto);
            $this->numProductosAlquilados++;
            $this->numTotalAlquileres++;

        } catch (VideoclubException $th) {
            //throw $th;
            echo "<br><strong>" . $th->getMessage() . "</strong>";
        }

        return $this;
    }


    public function alquilarSocioProductos(int $numSocio, array $numerosProductos): self{
        $socio = $this->buscarSocio($numSocio);
        if(!$socio){
            echo "<br><strong>El socio numero " . $numSocio . " no existe</strong>";
            return $this;

        }

        
        foreach($numerosProductos as $numProd){
            $prod = $this->buscarProducto($numProd);
            if(!$prod || $prod->alquilado){
                echo "<br><strong>No se pudo realizar el alquiler multiple: El soporte " . $numProd . " no existe o ya está alquilado.</strong>";
                return $this;

            }
        }

        
        foreach($numerosProductos as $numProd){
            $this->alquilaSocioProducto($numSocio, $numProd);

        }

        return $this;
    }

    
    public function devolverSocioProducto(int $numSocio, int $numeroProducto): self{
        try {
            $socio = $this->buscarSocio($numSocio);
            if(!$socio){
                throw new ClienteNoEncontradoException("El socio numero " . $numSocio . " no existe");

            }

            $socio->devolver($numeroProducto);
            $this->numProductosAlquilados--;

        } catch (VideoclubException $th) {
            echo "<br><strong>" . $th->getMessage() . "</strong>";
        }

        return $this;
    }

    public function devolverSocioProductos(int $numSocio, array $numerosProductos): self{
        foreach ($numerosProductos as $numProd) {
            $this->devolverSocioProducto($numSocio, $numProd);

        }
        return $this;
    }
}
