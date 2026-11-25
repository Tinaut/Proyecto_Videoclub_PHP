<?php
include_once "/opt/lampp/htdocs/videoclub/app/Cliente.php";
include_once "/opt/lampp/htdocs/videoclub/app/Soporte.php";
include_once "/opt/lampp/htdocs/videoclub/app/CintaVideo.php";
include_once "/opt/lampp/htdocs/videoclub/app/Dvd.php";
include_once "/opt/lampp/htdocs/videoclub/app/Juego.php";

$cliente1 = new Cliente("Bruce Wayne", 23,3);
$cliente2 = new Cliente("Clark Kent", 33,3);

echo "<br>El identificador del cliente 1 es: " . $cliente1->getNumero();
echo "<br>El identificador del cliente 1 es: " . $cliente2->getNumero();

$miCinta = new CintaVideo("Los cazafantasmas", 23, 3.5, 107);
$miDvd = new Dvd("Origen", 24, 15, "es,en,fr", "16:9");
$miJuego = new Juego("The Last of Us Part II", 26, 49.99, "PS4", 1, 1);
$miDvd2 = new Dvd("El Imperio Contraataca", 4, 3, "es,en","16:9");
echo"<br>";
echo "<br>Numero del soporte ". $miCinta->titulo.": ". $miCinta->getNumero(). ".";
echo "<br>Numero del soporte ". $miDvd->titulo.": ". $miDvd->getNumero(). ".";
echo "<br>Numero del soporte ". $miJuego->titulo.": ". $miJuego->getNumero(). ".";
echo "<br>Numero del soporte ". $miDvd2->titulo.": ". $miDvd2->getNumero(). ".";
echo"<br>";

$cliente1->alquilar($miCinta);
$cliente1->alquilar($miDvd);
$cliente1->alquilar($miJuego);
$cliente1->alquilar($miCinta);
$cliente1->alquilar($miDvd2);
$cliente1->tieneAlquilado($miCinta);
$cliente1->tieneAlquilado($miDvd);
$cliente1->tieneAlquilado($miJuego);
$cliente1->tieneAlquilado($miDvd2);
$cliente1->listarAlquileres();
$cliente1->devolver(23);
$cliente1->listarAlquileres();
$cliente1->devolver(24);
$cliente1->listarAlquileres();
$cliente1->devolver(26);

// echo "<br>".$cliente1->alquilar($miCinta);
// echo "<br>".$cliente1->tieneAlquilado($miCinta);

//echo "<br>". $cliente1->tieneAlquilado();
$cliente1->listarAlquileres();


?>

/*
Con el cliente 1: alquilar los soportes 1, 2 y 3; volver a alquilar el 
soporte 1 (ya lo tiene); intentar alquilar el soporte 4 (supera el cupo);
devolver el soporte 4 (no lo tiene); devolver el soporte 2; alquilar el 
soporte 4, y listar sus alquileres. 4. Con el cliente 2: devolver el 
soporte 2 (no tiene ninguno alquilado).
*/