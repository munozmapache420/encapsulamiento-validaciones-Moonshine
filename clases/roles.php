<?php

class Rol{

    protected $rol;

    public function __construct($rol){

        $this->rol=$rol;

    }

    public function mostrarRol(){

        return "<strong>Rol:</strong> ".$this->rol;

    }

}

?>