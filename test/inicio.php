<!-- 
include_once "../app/Soporte.php";
$soporte1 = new Soporte("Tenet", 22, 3);
echo "<strong>" . $soporte1->titulo . "</strong>";
echo "<br>Precio: " . $soporte1->getPrecio() . " euros";
echo "<br>Precio IVA incluido: " . $soporte1->getPrecioConIVA() . "
euros";
//echo "<br>Numero: " . $soporte1->getNumero() . "";
$soporte1->muestraResumen();
 -->


<?php
include_once "/opt/lampp/htdocs/videoclub/app/Cliente.php";
include_once "/opt/lampp/htdocs/videoclub/app/Soporte.php";
include_once "/opt/lampp/htdocs/videoclub/app/CintaVideo.php";
include_once "/opt/lampp/htdocs/videoclub/app/Dvd.php";
include_once "/opt/lampp/htdocs/videoclub/app/Juego.php";

$miCinta = new CintaVideo("Los cazafantasmas", 23, 3.5, 107);

echo "<strong>" . $miCinta->titulo . "</strong>";
echo "<br>Precio: " . $miCinta->getPrecio() . " euros";
echo "<br>Precio IVA incluido: " . $miCinta->getPrecioConIva() . "
euros";
$miCinta->muestraResumen();
$miDvd = new Dvd("Origen", 24, 15, "es,en,fr", "16:9");
echo "<br><strong>" . $miDvd->titulo . "</strong>";
echo "<br>Precio: " . $miDvd->getPrecio() . " euros";
echo "<br>Precio IVA incluido: " . $miDvd->getPrecioConIva() . " euros";
$miDvd->muestraResumen();
$miJuego = new Juego("The Last of Us Part II", 26, 49.99, "PS4", 1, 1);
echo "<br><strong>" . $miJuego->titulo . "</strong>";
echo "<br>Precio: " . $miJuego->getPrecio() . " euros";
echo "<br>Precio IVA incluido: " . $miJuego->getPrecioConIva() . "
euros";
$miJuego->muestraResumen();

echo"<br>";
echo"<br>";
echo"<br>";

$cliente1 = new Cliente("Bruce Wayne", 23,3);
$cliente2 = new Cliente("Clark Kent", 33,3);

// $miCinta = new CintaVideo("Los cazafantasmas", 23, 3.5, 107);

// $miCinta->muestraResumen();
echo "<strong>" . $cliente1->numero . "</strong>";
echo "<strong>" . $cliente2->numero . "</strong>";


