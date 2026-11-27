<?php
include_once __DIR__ . "/../autoload.php";

use Dwes\ProyectoVideoclub\Videoclub;

$vc = new Videoclub("Severo 8A");

// 1. Incluimos soportes de prueba
$vc->incluirJuego("God of War", 19.99, "PS4", 1, 1);
$vc->incluirJuego("The Last of Us Part II", 49.99, "PS4", 1, 1);
$vc->incluirDvd("Torrente", 4.5, "es", "16:9");
$vc->incluirDvd("Origen", 4.5, "es,en,fr", "16:9");
$vc->incluirDvd("El Imperio Contraataca", 3, "es,en", "16:9");
$vc->incluirCintaVideo("Los cazafantasmas", 3.5, 107);
$vc->incluirCintaVideo("El nombre de la Rosa", 1.5, 140);

// Listamos productos
$vc->listarProductos();

// 2. Creamos socios
$vc->incluirSocio("Amancio Ortega");
$vc->incluirSocio("Pablo Picasso", 2);

// 3. Prueba de alquileres encadenados
$vc->alquilaSocioProducto(1, 2)->alquilaSocioProducto(1, 3);

// Alquilar otra vez el soporte 2 al socio 1 (rechazado)
$vc->alquilaSocioProducto(1, 2);

// Alquilar soporte 6 al socio 1 (sobrepasa cupo o límite de la prueba)
$vc->alquilaSocioProducto(1, 6);

// Listamos socios
$vc->listarSocios();

echo "<br>--- PRUEBAS SECCIÓN 6.3 (NUEVOS MÉTODOS Y CONTADORES) ---<br>";

// 4. Devoluciones (simple y múltiple con encadenamiento)
$vc->devolverSocioProducto(1, 2)
   ->devolverSocioProductos(1, [3]);

// 5. Alquilar varios productos a la vez
$vc->alquilarSocioProductos(1, [2, 3]);

// 6. Intentar alquilar un producto ya alquilado a otro socio (Socio 2 intenta alquilar soporte 2)
$vc->alquilaSocioProducto(2, 2);

// 7. Mostrar contadores del videoclub
echo "<br><br><strong>Productos alquilados actualmente:</strong> " . $vc->getNumProductosAlquilados();
echo "<br><strong>Total de alquileres realizados acumulados:</strong> " . $vc->getNumTotalAlquileres();