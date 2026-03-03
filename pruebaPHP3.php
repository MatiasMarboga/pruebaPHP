<?php
/*
Challenge: "El Calculador de Tarifas de Estacionamiento"
En EPEM necesitan un sistema que calcule cuánto debe pagar un cliente por el estacionamiento basándose en las horas que se quedó.

Tu misión es escribir el código que haga lo siguiente:

Variable: Crea una variable $horas con un número (ejemplo: 3).

Regla 1: Si se quedó 0 horas, mostrar un mensaje de error: "Error: No hubo permanencia".

Regla 2: Si se quedó menos de 2 horas, el precio es Gratis.

Regla 3: Si se quedó 2 horas o más, el precio es de 10.000 Gs. por cada hora (ejemplo: 3 horas = 30.000 Gs.).
*/

//creamos la variable que la almacena las horas que se quedo

$horas = 3;

//preguntamos cuantas horas se quedo 
//abrimos pregunta para saber si casi no se quedo
if ($horas <= 0){
    echo "Error: No hubo permanencia.";
}
//abrimos pregunta para saber si se quedo menos de 2 horas
elseif ($horas < 2){
    echo "Ninguna tarifa generada: estacionamiento gratis.";
}
//abrimos una pregunta para saber si se quedo mas de 2 horas, y si si cobrarle 10.000 Gs por cada hora que se quedo
else{
    $horas_extras = $horas * 10000;
    echo "Usted debe abonar " . $horas_extras . " Gs. por el total de " . $horas . " que se quedo";
}

?>