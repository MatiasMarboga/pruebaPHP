<?php
/*

Challenge Final: "El Liquidador de Comisiones de EPEM"
Imaginá que en la entrevista te piden un sistema para calcular el bono de un vendedor.

Tu misión es crear una FUNCIÓN que:

Se llame calcularBono.

Reciba un parámetro: $montoVenta.

Lógica interna:

Si la venta es menor a 1.000.000 Gs., el bono es el 5% del monto.

Si la venta es mayor o igual a 1.000.000 Gs., el bono es el 10% del monto.

La función NO debe usar echo por dentro, debe usar return para devolver el resultado del bono.

Para probarla:
Fuera de la función, creá una variable $ventaDelDia, llamá a tu función pasándole esa variable y ahí sí usá un echo para mostrar el resultado final.

*/
$ventaDelDia = 3000000;

function calcularBono($montoVenta){
    if ($montoVenta < 1000000){
        return $montoVenta * 0.05;
    }
    elseif ($montoVenta >= 1000000){
        return $montoVenta * 0.1;
    }
}

echo calcularBono($ventaDelDia);
?>