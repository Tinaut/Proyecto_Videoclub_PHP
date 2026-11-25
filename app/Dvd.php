<?php
include_once "Soporte.php";

class Dvd extends Soporte{
    public string $idiomas;
    private string $formatoPantalla;

    public function __construct(string $titulo, int $numero, float $precio, string $idiomas = "", string $formatoPantalla = ""){
        parent::__construct($titulo,$numero,$precio,$idiomas,$formatoPantalla);
        $this->idiomas = $idiomas;
        $this->formatoPantalla = $formatoPantalla;
    }
    public function muestraResumen(){
        echo"<br>";
        echo "Pelicula en ".get_class($this).":";
        parent::muestraResumen();
        echo "<br>Idiomas: <strong>" . $this->idiomas . "</strong>";
        echo "<br>Formato de Pantalla: <strong>" . $this->formatoPantalla . "</strong>";
        echo"<br>";
    }
}
?>