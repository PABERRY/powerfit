<?php

session_start();

// Verificar se o ID foi enviado:
if(isset($_GET['id'])){

    // Importar classe:
    require_once('../admin/model/alunos.php');

    // Instanciar objeto:
    $a = new alunos();

    // Obter ID:
    $a->id = $_GET['id'];

    // Executar DELETE:
    $apagar_linha = $a->apagar();

    // Verificar resultado:
    if($apagar_linha == 1){
        $_SESSION['alerta'] = [
            "tipo" => "sucesso",
            "mensagem" => "O aluno selecionado foi removido com sucesso!"
        ];
        header('Location: ../view/alunos/alunos.php');
        exit();

    }else{
        $_SESSION['alerta'] = [
            "tipo" => "erro",
            "mensagem" => "Falha ao apagar o aluno selecionado!"
        ];

        header('Location: ../view/alunos/alunos.php');
        exit();
    }

}else{
    echo "O ID precisa constar na URL";
}

?>