<?php

require_once("Modelo/Livro.php");
require_once("Modelo/Filme.php");
require_once("Modelo/Jogo.php");
require_once("Dao/MidiaDao.php");

$midiaDao = new MidiaDao;


echo "BEM VINDO À LOCADORA!\n";

do{

    echo "\nO que você deseja fazer?\n";
    echo "1- Inserir Livro\n";
    echo "2- Inserir Filme\n";
    echo "3- Inserir Jogo\n";
    echo "4- Buscar Item\n";
    echo "5- Excluir Item\n";
    echo "6- Listar Itens\n";
    echo "7- Emprestar Item\n";
    echo "8- Devolver Item\n";
    echo "0- Sair\n";
    $opcao = readline("");

    switch ($opcao) {
        case 1:
            $livro = new Livro;
            $livro->setTitulo(readline("Informe o titulo: "));
            $livro->setAutor(readline("Informe o autor: "));
            $livro->setAnoLancamento(readline("Informe o ano de lançamento: "));
            $livro->setGenero(readline("Informe o genêro: "));
            $livro->setNroPaginas(readline("Informe o numero de paginas: "));
            $midiaDao->inserir($livro);
            echo "Livro inserido com sucesso! \n";
            break;

        case 2: 
            $filme = new Filme;
            $filme->setTitulo(readline("Informe o titulo: "));
            $filme->setAutor(readline("Informe o autor: "));
            $filme->setAnoLancamento(readline("Informe o ano de lançamento: "));
            $filme->setGenero(readline("Informe o genêro: "));
            $filme->setDuracaoMinutos(readline("Informe a duração em minutos: "));
            $midiaDao->inserir($filme);
            echo "Filme inserido com sucesso! \n";
            break;

        case 3:
            $jogo = new Jogo;
            $jogo->setTitulo(readline("Informe o titulo: "));
            $jogo->setAutor(readline("Informe o autor: "));
            $jogo->setAnoLancamento(readline("Informe o ano de lançamento: "));
            $jogo->setGenero(readline("Informe o genêro: "));
            $jogo->setPlataforma(readline("Informe a plataforma de funcionamento do jogo: "));
            $midiaDao->inserir($jogo);
            echo "Jogo inserido com sucesso!\n";
            break;

        case 4:
            $id = readline("Informe o id da mídia que você deseja buscar: ");
            $midiaRetornada = $midiaDao->buscarId($id);

            echo "\n";
            if( $midiaRetornada != null ) {
                echo $midiaRetornada . "\n"; 
            } else {
                echo "Erro. Mídia não encontrado.\n";
            }
            break;

        case 5:
            $id = readline("Informe o id da mídia que você deseja excluir: ");
            $midiaRetornada = $midiaDao->buscarId($id);

            echo "\n";
            if( $midiaRetornada != null ) {
                $midiaDao->excluir($id);
                echo "Mídia excluida com sucesso.\n";
            } else {
                echo "Erro. Mídia não encontrada.\n";
            }
            break;

        case 6:
            $midias = $midiaDao->Listar();

            echo "\n";
            if(count($midias) > 0){
                foreach($midias as $m) {
                echo $m . "\n";
                }
            } else {
                echo "Não há mídias cadastradas.\n";
            }
            break;

        case 7:
            $id = readline("Informe o id da mídia que você deseja emprestar: ");
            $midiaRetornada = $midiaDao->buscarId($id); 

            echo "\n";
            if($midiaRetornada->getDisponibilidade()){
                $midiaDao->emprestarDevolver($id, true);
                echo "Emprestado com sucesso.\n";
            } else {
                echo "Este item já está emprestado. \n";
            }
            break;

        case 8:
            $id = readline("Informe o id da mídia que você deseja devolver: ");
            $midiaRetornada = $midiaDao->buscarId($id); 

            echo "\n";
            if(! $midiaRetornada->getDisponibilidade()){
                $midiaDao->emprestarDevolver($id, false);
                echo "Devolvido com sucesso.\n";
            } else {
                echo "Este item não pode ser devolvido, já que não foi emprestado. \n";
            }
            break;

        case 0:
            echo "Saindo...\n";
            break;

        default:    
            echo "Opção indisponivel. Tente novamente.\n";
            break;
    }

} while ($opcao != 0);
