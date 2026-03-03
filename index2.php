<?php
// 1. Definimos una lista de "Proyectos" (como si vinieran de una base de datos)
$proyectos = [
    [
        "nombre" => "Residencia Estudiantil",
        "estado" => "En curso",
        "tecnologia" => "Revit + PHP"
    ],
    [
        "nombre" => "KORTA App",
        "estado" => "Prototipo",
        "tecnologia" => "ReactJS + Python"
    ],
    [
        "nombre" => "Tesis Final",
        "estado" => "Finalizando",
        "tecnologia" => "AutoCAD + PHP"
    ]
];

// 2. Función para determinar el color según el estado
function obtenerColor($estado) {
    if ($estado === "Finalizando") return "green";
    if ($estado === "En curso") return "orange";
    return "blue";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Proyectos</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; padding: 20px; }
        .card { background: white; padding: 15px; margin-bottom: 10px; border-radius: 8px; border-left: 5px solid; }
        h3 { margin: 0; color: #333; }
    </style>
</head>
<body>
    <h1>Panel de Control de Proyectos</h1>

    <?php foreach ($proyectos as $p): ?>
        <div class="card" style="border-left-color: <?php echo obtenerColor($p['estado']); ?>">
            <h3><?php echo $p['nombre']; ?></h3>
            <p><strong>Estado:</strong> <?php echo $p['estado']; ?></p>
            <small>Herramientas: <?php echo $p['tecnologia']; ?></small>
        </div>
    <?php endforeach; ?>

</body>
</html>