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

    $resultado = $u->apagar();

    header('Location: ../view/usuarios/usuarios.php');
    exit();

}
?>