<?php
require_once "../app/model/Producto.php";

$producto = new Producto(
    "Crema Facial",
    "Nivea",
    "Cosméticos",
    35000,
    20
);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Moonshine V2</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <div class="contenedor">

        <h1>Moonshine V2 - Inventario</h1>

        <div class="tarjeta">

            <h2>Información del Producto</h2>

            <p><strong>Nombre:</strong> <?php echo $producto->getNombre(); ?></p>

            <p><strong>Marca:</strong> <?php echo $producto->getMarca(); ?></p>

            <p><strong>Categoría:</strong> <?php echo $producto->getCategoria(); ?></p>

            <p><strong>Precio:</strong> $<?php echo $producto->getPrecio(); ?></p>

            <p><strong>Stock:</strong> <?php echo $producto->getStock(); ?></p>

        </div>

        <div class="tarjeta">

            <h2>Prueba de los Setter</h2>

            <?php

            $producto->setStock(10);
            $producto->setPrecio(40000);

            ?>

            <p><strong>Nuevo Stock:</strong> <?php echo $producto->getStock(); ?></p>

            <p><strong>Nuevo Precio:</strong> $<?php echo $producto->getPrecio(); ?></p>

        </div>

    </div>

</body>

</html>