<?php

require_once("Midia.php");

class Jogo extends Midia {
    protected string $plataforma;

    public function getTipo(){
        return "Jogo";
    }

    #[Override]
    public function getCaracteristica()
    {
        return $this->plataforma;
    }

    public function getPlataforma()
    {
        return $this->plataforma;
    }

    public function setPlataforma($plataforma)
    {
        $this->plataforma = $plataforma;

        return $this;
    }
}