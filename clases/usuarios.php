<?php

class Usuario{

    protected $nombre;
    protected $correo;
    protected $contraseña;

    public function __construct($nombre,$correo,$contraseña){
        $this->nombre=$nombre;
        $this->correo=$correo;
        $this->contraseña=$contraseña;
    }

    public function mostrarUsuario(){
        return "<strong>Nombre:</strong> ".$this->nombre.
               "<br><strong>Correo:</strong> ".$this->correo;
    }

}

?>