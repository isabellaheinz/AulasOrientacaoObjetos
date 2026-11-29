<?php

require_once("Midia.php");

class Filme extends Midia {
    protected int $duracaoMinutos;

    public function getTipo() {
        return "Filme";
    }

    public function getCaracteristica()
    {
        return $this->duracaoMinutos . " minutos";
    }

    public function getDuracaoMinutos()
    {
        return $this->duracaoMinutos;
    }

    public function setDuracaoMinutos($duracaoMinutos)
    {
        $this->duracaoMinutos = $duracaoMinutos;
        return $this;
    }
}