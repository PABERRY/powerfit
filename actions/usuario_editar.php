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

    require_once('../admin/model/usuarios.php');

    $u = new usuarios();

    $u->id = strip_tags($_POST['id']);
    $u->nome_completo = strip_tags($_POST['nome_completo']);
    $u->email = strip_tags($_POST['email']);
    $u->senha = strip_tags($_POST['senha']);
    $u->tipo = strip_tags($_POST['tipo']);

    if(
        empty($u->id) ||
        empty($u->nome_completo) ||
        empty($u->email) ||
        empty($u->senha)
    ){

        header('Location: ../view/usuarios/editar.php?id=' . $u->id);
        exit();

    }

    try{

        $resultado = $u->atualizar();

        header('Location: ../view/usuarios/usuarios.php');
        exit();

    }catch(Exception $e){

        echo "Erro ao editar usuário: " . $e->getMessage();

    }

}else{

    echo 'Essa página só pode ser carregada por POST!';

}

?>