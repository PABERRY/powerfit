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

    $p->id = strip_tags($_POST['id']);
    $p->nome_plano = strip_tags($_POST['nome_plano']);
    $p->valor_mensal = strip_tags($_POST['valor_mensal']);
    $p->duracao_meses = strip_tags($_POST['duracao_meses']);

    if(

        empty($p->id) ||
        empty($p->nome_plano) ||
        empty($p->valor_mensal) ||
        empty($p->duracao_meses)

    ){

        $_SESSION['alerta'] = [
            'tipo' => 'erro',
            'mensagem' => 'Preencha todos os campos!'
        ];

        header('Location: ../view/planos/editar.php?id=' . $p->id);
        exit();

    }

    try{

        $resultado = $p->atualizar();

        if($resultado == 1){

            $_SESSION['alerta'] = [
                'tipo' => 'sucesso',
                'mensagem' => 'Plano atualizado com sucesso!'
            ];

            header('Location: ../view/planos/planos.php');
            exit();

        }else{

            $_SESSION['alerta'] = [
                'tipo' => 'erro',
                'mensagem' => 'Nenhuma alteração realizada.'
            ];

            header('Location: ../view/planos/editar.php?id=' . $p->id);
            exit();

        }

    }catch(Exception $e){

        $_SESSION['alerta'] = [
            'tipo' => 'erro',
            'mensagem' => 'Erro ao atualizar. ' . $e->getMessage()
        ];

        header('Location: ../view/planos/editar.php?id=' . $p->id);
        exit();

    }

}else{

    echo 'Essa página só pode ser carregada por POST!';

}

?>