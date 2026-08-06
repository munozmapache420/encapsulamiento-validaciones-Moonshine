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

    public function mostrar(){

        return "<b>Producto:</b> ".$this->producto.
               "<br><b>Cantidad:</b> ".$this->cantidad.
               "<br><b>Precio:</b> $".$this->precio;

    }

}