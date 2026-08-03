<?php
require_once "../app/model/Producto.php";

$producto = new Producto(
    "Crema Facial",
    "Nivea",
    "Cosméticos",
    35000,
    20
);

echo "<h2 style-color:purple>Información del Producto</h2>";

echo "Nombre: ".$producto->getNombre()."<br>";
echo "Marca: ".$producto->getMarca()."<br>";
echo "Categoría: ".$producto->getCategoria()."<br>";
echo "Precio: $".$producto->getPrecio()."<br>";
echo "Stock: ".$producto->getStock()."<br>";

echo "producto" . $producto->setStock(0) . "</br>";
echo "valor" . $producto->setPrecio(0);
?>