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

    require_once('../admin/model/usuarios.php');

    $u = new usuarios();

    $u->id = $_GET['id'];

    try{

        $resultado = $u->apagar();

        header('Location: ../view/usuarios/usuarios.php');
        exit();

    }catch(Exception $e){

        echo "Erro ao apagar usuário: " . $e->getMessage();

    }

}else{

    echo "O ID precisa constar na URL.";

}

?>