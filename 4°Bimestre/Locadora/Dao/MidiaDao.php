<?php

require_once("Modelo/Filme.php");
require_once("Modelo/Jogo.php");
require_once("Modelo/Livro.php");
require_once("Modelo/Midia.php");
require_once("Util/Conexao.php");

class MidiaDao {

    public function inserir(Midia $midia){

        $sql = "INSERT INTO midias (tipo, titulo, autor, anoLancamento, genero, disponivel, duracaoMinutos, plataforma, nroPaginas) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);

        if ($midia instanceof Filme) {
            $stm->execute(array(
                $midia->getTipo(),
                $midia->getTitulo(),
                $midia->getAutor(),
                $midia->getAnoLancamento(),
                $midia->getGenero(),
                $midia->getDisponivel(),
                $midia->getDuracaoMinutos(),
                null,
                null
            ));
        }

        else if ($midia instanceof Jogo) {
            $stm->execute(array(
                $midia->getTipo(),
                $midia->getTitulo(),
                $midia->getAutor(),
                $midia->getAnoLancamento(),
                $midia->getGenero(),
                $midia->getDisponivel(),
                null,
                $midia->getPlataforma(),
                null
            ));

        }

        else if ($midia instanceof Livro) {

            $stm->execute(array(
                $midia->getTipo(),
                $midia->getTitulo(),
                $midia->getAutor(),
                $midia->getAnoLancamento(),
                $midia->getGenero(),
                $midia->getDisponivel(),
                null,
                null,
                $midia->getNroPaginas()
            ));
        }
    }

    private function mapear(array $dados): array {
        $midias = array();

        foreach($dados as $d) {
            $tipo = $d['tipo'];
            $midia = null;

            if ($tipo == "Livro"){
                $midia = new Livro();
                $midia->setNroPaginas($d["nroPaginas"]);

            } else if ($tipo == "Jogo") {
                $midia = new Jogo();
                $midia->setPlataforma($d["plataforma"]);

            } else if ($tipo == "Filme"){
                $midia = new Filme();
                $midia->setDuracaoMinutos($d["duracaoMinutos"]);

            } else {
                continue;
            }

            $midia->setId($d["id"]);
            $midia->setTitulo($d["titulo"]);
            $midia->setAutor($d["autor"]);
            $midia->setAnoLancamento(($d["anoLancamento"]));
            $midia->setGenero($d["genero"]);
            $midia->setDisponivel($d["disponivel"]);
            array_push($midias, $midia);
        }

        return $midias;
    }

       public function buscarId($idMidia) {
        //retorna 1 objeto do cliente encontrado, 2 ou null caso nao encontre, 3 exibir os dados encontrado ou mensagem de nao encontrado

        $sql = "SELECT * FROM midias WHERE id = $idMidia";
        $conexao = Conexao::getConexao();

        $stm = $conexao->prepare($sql);
        $stm->execute();

        $dados = $stm->fetchAll();

        if(count($dados) == 1){
            $midias = $this->mapear($dados);
        } else {
            return null;
        }
        
        return $midias[0];
    }

    public function listar() {
        $sql = "SELECT * FROM midias";
        $conexao = Conexao::getConexao();

        $stm = $conexao->prepare($sql);
        $stm->execute();

        $dados = $stm->fetchAll();
        $midias = $this->mapear($dados);

        return $midias;
    }

    public function excluir($idMidia) {
        
        $sql = "DELETE FROM midias WHERE id = $idMidia";
        $conexao = Conexao::getConexao();

        $stm = $conexao->prepare($sql);
        $stm->execute();
    }

    public function emprestarDevolver($idMidia, $valor) {

        if($valor){
            $sql = "UPDATE midias SET disponivel = 0 WHERE id = $idMidia";
        } else {
           $sql = "UPDATE midias SET disponivel = 1 WHERE id = $idMidia"; 
        }

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute(); 
    }
}
