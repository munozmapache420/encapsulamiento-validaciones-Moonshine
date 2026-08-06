<?php

require_once "Usuario.php";

class Administrador extends Usuario{

    protected $cargo;

    public function __construct($nombre,$correo,$password,$cargo){

        parent::__construct($nombre,$correo,$password);

        $this->cargo=$cargo;
    }

    public function mostrarAdministrador(){

        return parent::mostrar().
               "<br><b>Cargo:</b> ".$this->cargo;

    }

}