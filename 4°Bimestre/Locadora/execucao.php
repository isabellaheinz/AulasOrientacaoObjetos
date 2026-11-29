<?php

require_once("Modelo/Livro.php");
require_once("Modelo/Filme.php");
require_once("Modelo/Jogo.php");

echo "BEM VINDO À LOCADORA!\n";

do{

    echo "O que você deseja fazer?\n";
    echo "1- Inserir Livro\n";
    echo "2- Inserir Filme\n";
    echo "3- Inserir Jogo\n";
    echo "4- Buscar Item\n";
    echo "5- Excluir Item\n";
    echo "6- Listar Itens\n";
    echo "7- Emprestar Item\n";
    echo "8- Devolver Item\n";
    $opcao = readline("");

    switch ($opcao) {
        case 1:
            $livro = new Livro;
            $livro->setTitulo(readline("Informe o titulo: "));
            $livro->setAutor(readline("Informe o autor :"));
            $livro->setAnoLancamento(readline("Informe o ano de lançamento: "));
            $livro->setGenero(readline("Informe o genêro: "));
            $livro->setNroPaginas(readline("Informe o numero de paginas: "));
            break;

        case 2: 
            $filme = new Filme;
            $filme->setTitulo(readline("Informe o titulo: "));
            $filme->setAutor(readline("Informe o autor :"));
            $filme->setAnoLancamento(readline("Informe o ano de lançamento: "));
            $filme->setGenero(readline("Informe o genêro: "));
            $filme->setDuracaoMinutos(readline("Informe a duração em minutos: "));
            break;

        case 3:
            $jogo = new Jogo;
            $jogo->setTitulo(readline("Informe o titulo: "));
            $jogo->setAutor(readline("Informe o autor :"));
            $jogo->setAnoLancamento(readline("Informe o ano de lançamento: "));
            $jogo->setGenero(readline("Informe o genêro: "));
            break;

        default:
            break;
    }

} while ($opcao != 0);