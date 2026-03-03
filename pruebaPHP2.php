<?php
$viajes = [
    ["plataforma" => "Uber", "monto" => 50000],
    ["plataforma" => "Bolt", "monto" => 30000],
    ["plataforma" => "Uber", "monto" => 100000],
];

$total_limpio = 0;

foreach ($viajes as $viaje) {
    $monto = $viaje["monto"];
    
    if ($viaje["plataforma"] == "Uber") {
        // En Uber queda el 75% (monto * 0.75)
        $total_limpio += $monto * 0.75;
    } else {
        // En Bolt queda el 85% (monto * 0.85)
        $total_limpio += $monto * 0.85;
    }
}

echo "Al conductor le quedan: Gs. " . $total_limpio;
?>