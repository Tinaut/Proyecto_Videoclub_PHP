<?php
namespace Dwes\ProyectoVideoclub;
interface Resumible {
    public function muestraResumen();
}
?>

<!-- 3.2 El interfaz Resumible
Todas nuestras clases de soportes tienen un método muestraResumen(), pero nada obliga
a que sea así. Creamos un interfaz Resumible (en su archivo Resumible.php) que obligue
a las clases que lo implementen a ofrecer el método muestraResumen().
Modifica Soporte para que implemente el interfaz (implements Resumible, con su
include_once).
Para pensar. ¿Hace falta que CintaVideo, Dvd y Juego también indiquen que implementan
Resumible? ¿Podría implementarlo también Cliente? -->