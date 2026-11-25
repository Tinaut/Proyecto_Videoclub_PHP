<?php
include_once "Soporte.php";
class Resumible extends Soporte{
    public function __construct(string $titulo, int $numero, int $precio, float $IVA){
        parent::__construct($titulo,$numero,$precio,$IVA);   
    }
}
?>