<?php
//Asi declaro variables en PHP
$precios = [
    "Corte" => 50000,
    "Barba" => 30000
];

$sevicios_realizados = ["Corte", "Corte", "Barba"];
$total = 0;

//En python era: for s in servicios_realizados:
foreach($sevicios_realizados as $servicios) {
    $total += $precios[$servicios];
}

echo "El total ganado es: " . $total;
?>