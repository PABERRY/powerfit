<?php

session_start();

if(!isset($_SESSION['usuario'])){

    header('Location: ../index.php');
    exit();

}

if($_SESSION['usuario']['tipo'] != 1){

    header('Location: ../view/home/home.php');
    exit();

}

if(isset($_GET['id'])){

    require_once('../admin/model/planos.php');

    $p = new planos();

    $p->id = $_GET['id'];

    try{

        $resultado = $p->apagar();

        if($resultado == 1){

            $_SESSION['alerta'] = [
                'tipo' => 'sucesso',
                'mensagem' => 'Plano removido com sucesso!'
            ];

        }else{

            $_SESSION['alerta'] = [
                'tipo' => 'erro',
                'mensagem' => 'Falha ao remover plano.'
            ];

        }

        header('Location: ../view/planos/planos.php');
        exit();

    }catch(Exception $e){

        $_SESSION['alerta'] = [
            'tipo' => 'erro',
            'mensagem' => 'Erro ao remover. ' . $e->getMessage()
        ];

        header('Location: ../view/planos/planos.php');
        exit();

    }

}else{

    echo 'O ID precisa constar na URL.';

}

?>