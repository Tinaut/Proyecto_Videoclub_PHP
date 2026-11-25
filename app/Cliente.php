<?php
class Cliente {
    public string $nombre;
    private int $numero;
    private array $soportesAlquilados=[];
    private int $numSoportesAlquilados;
    private int $maxAlquilerConcurrente;

    public function __construct(string $nombre = "ejemplo", int $numero = 0, int $maxAlquilerConcurrente = 3){
        $this->nombre = $nombre;
        $this->numero = $numero;
        $this->maxAlquilerConcurrente = $maxAlquilerConcurrente;
    }

    public function getNumero(): int {
        return $this->numero;
    }
    public function setNumero(int $numero){
        $this->numero = $numero;
    }
    public function getNumSoportesAlquilados(): int{
        return $numSoportesAlquilados;
    }
    public function muestraResumen(){
        echo "<br>Cliente: ".$this->nombre." ".$numSoportesAlquilados;
    }
    // funciones a parte
    public function tieneAlquilado(Soporte $s): bool{
        foreach ($this->soportesAlquilados as $indice => $x) {
            if ($s == $x) {
                return true;
            }
        }
        return false;
    }
    public function alquilar(Soporte $s): bool{
        $cantidad = count($this->soportesAlquilados);
        
        foreach($this->soportesAlquilados as $sopor){
            if($sopor == $s){
                echo "<br> El cliente ya tiene alquilado el soporte ". $s->titulo;
                return false;
            }
        }
        if($cantidad >2){
            echo "<br> El cliente tiene 3 elementos alquilados. No puede alquilar más en este videoclub hasta que no devuelva algo";
            return false;
        }
        echo"<br>Alquilado soporte a:" . $this->nombre;
        array_push($this->soportesAlquilados, $s);
        
        return true;
        
    }
    public function devolver(int $numSoporte): bool{
        foreach($this->soportesAlquilados as $sopor => $x){
            if($numSoporte == $x->getNumero()){
                unset($this->soportesAlquilados[$sopor]);
                //echo"<br> Es este soporte: " . $x->titulo;
                return true;
            }
        }
        
        return false;

    }
    public function listarAlquileres(): void{
        
        $cantidad = count($this->soportesAlquilados);
        

        if($cantidad == 0){
            echo"Este cliente no tiene alquilado ningún elemento";
        }else{
            echo "<br>".$this->nombre . " tiene alquilados:". $cantidad . " ";
            foreach ($this->soportesAlquilados as $sopor) {
                // Aquí usas $soporte (por ejemplo, llamar a un método suyo)
                echo $sopor->titulo . " ";
            }
        }
        echo"<br>";
    }
}
?>
