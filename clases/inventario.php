<?php

class Inventario{

    protected $producto;
    protected $cantidad;
    protected $precio;

    public function __construct($producto,$cantidad,$precio){

        $this->producto=$producto;
        $this->cantidad=$cantidad;
        $this->precio=$precio;

    }

    public function mostrarInventario(){

        return "<strong>Producto:</strong> ".$this->producto.
               "<br><strong>Cantidad:</strong> ".$this->cantidad.
               "<br><strong>Precio:</strong> $".$this->precio;

    }

}

?>