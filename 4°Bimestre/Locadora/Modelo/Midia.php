<?php

abstract class Midia {
    protected int $id;
    protected string $titulo;
    protected string $autor;
    protected int $anoLancamento;
    protected string $genero;
    protected bool $disponivel;

    public function __construct()
    {
       $this->disponivel = true;
    }

    public function __toString()
    {
        $dados = $this->id . " | " . $this->getTipo() . " | " . $this->titulo . " | " . $this->autor . " | " . $this->anoLancamento . " | " . $this->genero . " | " . $this->getCaracteristica() . " | " . $this->getDisponiblidade();

        return $dados;

    }

    public function emprestar() {
        if($this->disponivel == true) {
            $this->disponivel = false;
            return true;
        } else {
            return false;
        }
    }

    public function devolver() {
        if($this->disponivel == false) {
            $this->disponivel = true;
            return true;
        } else {
            return false;
        }
    }

    public function getDisponiblidade(){
        if($this->disponivel == true) {
            return "Está disponível";
        } else {
            return "Não está disponível";
        }
    }

    abstract public function getTipo();
    abstract public function getCaracteristica();
    
    
    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }

    public function getTitulo()
    {
        return $this->titulo;
    }

    public function setTitulo($titulo)
    {
        $this->titulo = $titulo;

        return $this;
    }

    public function getAutor()
    {
        return $this->autor;
    }

    public function setAutor($autor)
    {
        $this->autor = $autor;

        return $this;
    }

    public function getAnoLancamento()
    {
        return $this->anoLancamento;
    }

    public function setAnoLancamento($anoLancamento)
    {
        $this->anoLancamento = $anoLancamento;

        return $this;
    }

    public function getGenero()
    {
        return $this->genero;
    }
 
    public function setGenero($genero)
    {
        $this->genero = $genero;

        return $this;
    }

    public function getDisponivel()
    {
        return $this->disponivel;
    }

    public function setDisponivel($disponivel)
    {
        $this->disponivel = $disponivel;

        return $this;
    }
}