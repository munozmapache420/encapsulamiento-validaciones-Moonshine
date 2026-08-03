<?php

class Producto{

    private $nombre;
    private $marca;
    private $categoria;
    private $precio;
    private $stock;

    public function __construct($nombre, $marca, $categoria, $precio, $stock){
        $this->setNombre($nombre);
        $this->setMarca($marca);
        $this->setCategoria($categoria);
        $this->setPrecio($precio);
        $this->setStock($stock);
    }


    public function getNombre(){
        return $this->nombre;
    }

    public function getMarca(){
        return $this->marca;
    }

    public function getCategoria(){
        return $this->categoria;
    }

    public function getPrecio(){
        return $this->precio;
    }

    public function getStock(){
        return $this->stock;
    }


    public function setNombre($nombre){
        if(is_string($nombre) && trim($nombre) != ""){
            $this->nombre = $nombre;
        }else{
            echo "Error: El nombre no puede estar vacío.<br>";
        }
    }

    public function setMarca($marca){
        if(is_string($marca) && trim($marca) != ""){
            $this->marca = $marca;
        }else{
            echo "Error 404!: La marca no puede estar vacía.<br>";
        }
    }

    public function setCategoria($categoria){
        if(is_string($categoria) && trim($categoria) != ""){
            $this->categoria = $categoria;
        }else{
            echo "Error: La categoría no puede estar vacía.<br>";
        }
    }

    public function setPrecio($precio){
        if(is_numeric($precio) && $precio > 0 && trim($precio) !== ""){
            $this->precio = $precio;
        }else{
            echo "Error 404!: El precio debe ser mayor que cero.<br>";
        }
    }

    public function setStock($stock){
        if(is_int($stock) && $stock > 0 && trim($stock) !== ""){
            $this->stock = $stock;
        }else{
            echo "Error 404!: stock no puede ser negativo";
        }
    }

}

?>