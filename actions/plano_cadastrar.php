<?php

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    session_start();

    if(!isset($_SESSION['usuario'])){
        header('Location: ../index.php');
        exit();
    }

    if($_SESSION['usuario']['tipo'] != 1){
        header('Location: ../view/home/home.php');
        exit();
    }

    require_once('../admin/model/planos.php');

    $p = new planos();

    $p->nome_plano = strip_tags($_POST['nome_plano']);
    $p->valor_mensal = strip_tags($_POST['valor_mensal']);
    $p->duracao_meses = strip_tags($_POST['duracao_meses']);

    if(
        empty($p->nome_plano) ||
        empty($p->valor_mensal) ||
        empty($p->duracao_meses)
    ){

        $_SESSION['alerta'] = [
            'tipo' => 'erro',
            'mensagem' => 'Preencha todos os campos para cadastrar o plano!'
        ];

        header('Location: ../view/planos/cadastrar.php');
        exit();

    }

    try{

        $resultado = $p->cadastrar();

        if($resultado == 1){

            $_SESSION['alerta'] = [
                'tipo' => 'sucesso',
                'mensagem' => 'Plano cadastrado com sucesso!'
            ];

            header('Location: ../view/planos/planos.php');
            exit();

        }else{

            $_SESSION['alerta'] = [
                'tipo' => 'erro',
                'mensagem' => 'Falha ao cadastrar plano!'
            ];

            header('Location: ../view/planos/cadastrar.php');
            exit();

        }

    }catch(Exception $e){

        $_SESSION['alerta'] = [
            'tipo' => 'erro',
            'mensagem' => 'Erro ao cadastrar. ' . $e->getMessage()
        ];

        header('Location: ../view/planos/cadastrar.php');
        exit();

    }

}else{

    echo 'Essa página só pode ser carregada por POST!';

}

?>