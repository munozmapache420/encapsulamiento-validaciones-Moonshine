<?php

require_once "usuarios.php";

class Administrador extends Usuario{

    protected $cargo;

    public function __construct($nombre,$correo,$contraseña,$cargo){

        parent::__construct($nombre,$correo,$contraseña);

        $this->cargo=$cargo;

    }

    public function mostrarAdministrador(){

        return parent::mostrarUsuario().
               "<br><strong>Cargo:</strong> ".$this->cargo;

    }

}

?>