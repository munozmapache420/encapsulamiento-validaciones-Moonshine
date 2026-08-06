<?php

class Usuario{

    protected $nombre;
    protected $correo;
    protected $password;

    public function __construct($nombre,$correo,$password){
        $this->nombre=$nombre;
        $this->correo=$correo;
        $this->password=$password;
    }

    public function mostrar(){
        return "<b>Nombre:</b> ".$this->nombre.
               "<br><b>Correo:</b> ".$this->correo;
    }

}