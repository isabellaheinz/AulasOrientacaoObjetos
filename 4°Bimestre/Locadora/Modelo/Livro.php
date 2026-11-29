<?php

require_once("Midia.php");

class Livro extends Midia {
    
    protected int $nroPaginas;
    
    public function getTipo()
    {
        return "Livro";
    }

    public function getCaracteristica()
    {
        return $this->nroPaginas . " páginas";
    }

    public function getNroPaginas()
    {
        return $this->nroPaginas;
    }

    public function setNroPaginas($nroPaginas)
    {
        $this->nroPaginas = $nroPaginas;

        return $this;
    }
}