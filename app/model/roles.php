<?php

class Rol{

    protected $rol;

    public function __construct($rol){

        $this->rol=$rol;

    }

    public function mostrar(){

        return "<b>Rol:</b> ".$this->rol;

    }

}