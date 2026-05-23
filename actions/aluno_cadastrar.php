<?php

// Verificar se a página está sendo carregada por POST:
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificar se o usuário está logado:
    session_start();
    if (!isset($_SESSION['usuario'])) {
        header('Location: ../index.php');
        exit();
    }

    // Importar classe:
    require_once('../admin/model/alunos.php');

    // Instanciar objeto:
    $a = new alunos();

    // Obter dados do formulário:
    $a->nome_completo = strip_tags($_POST['nome_completo']);
    $a->cpf = strip_tags($_POST['cpf']);
    $a->data_nascimento = $_POST['data_nascimento'];
    $a->telefone = strip_tags($_POST['telefone']);
    $a->email = strip_tags($_POST['email']);
    $a->id_plano = $_POST['id_plano'];

    // Verificar se os campos foram preenchidos:
    if (

        empty($a->nome_completo) ||
        empty($a->cpf) ||
        empty($a->telefone) ||
        empty($a->email) ||
        empty($a->id_plano)

    ) {

        $_SESSION['alerta'] = [
            'tipo' => 'erro',
            'mensagem' => 'Preencha todos os campos para cadastrar o aluno!'
        ];
         header('Location: ../view/alunos/alunos.php');
        exit();
    }

    try {

        // Executar cadastro:
        $resultado = $a->cadastrar();

        // Verificar resultado:
        if ($resultado == 1) {

            $_SESSION['alerta'] = [
                'tipo' => 'sucesso',
                'mensagem' => 'Aluno cadastrado com sucesso!'
            ];
      header('Location: ../view/alunos/alunos.php');
            exit();
        } else {
            $_SESSION['alerta'] = [
                'tipo' => 'erro',
                'mensagem' => 'Falha ao cadastrar aluno!'
            ];
      header('Location: ../view/alunos/alunos.php');
            exit();
        }
    } catch (Exception $e) {
        $_SESSION['alerta'] = [
            'tipo' => 'erro',
            'mensagem' => 'Erro ao cadastrar. ' . $e->getMessage()
        ];
        header('Location: ../view/alunos/alunos.php');
        exit();
    }
} else {
    echo 'Essa página só pode ser carregada por POST!';
}
