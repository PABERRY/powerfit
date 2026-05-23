<?php

// Verificar se a página está sendo carregada por POST:
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // Importar o arquivo da classe:
    require_once('../admin/model/usuarios.php');
    // Instanciar um obj do tipo "usuarios":
    $u = new usuarios();
    // Obter os dados vindos do POST:
    $u->nome_completo = strip_tags($_POST['nome_completo']);
    $u->email = strip_tags($_POST['email']);
    $u->senha = strip_tags($_POST['senha']);
    $u->tipo = 1;
    // Verificar se os campos foram preenchidos:
    if(
        empty($u->nome_completo) ||
        empty($u->email) ||
        empty($u->senha) ||
        !filter_var($u->email, FILTER_VALIDATE_EMAIL)
    ){

        echo "Os campos nome completo, e-mail e senha são obrigatórios, e o e-mail deve ser válido.";
        exit;
    }

    // Executar o INSERT:
    $resultado = $u->cadastrar();
    // Se der certo, voltar o usuário para o login:
    if($resultado == 1){
        // Criar uma sessão temporária para mostrar mensagem:
        session_start();
        $_SESSION['alerta'] = [
            "tipo" => "sucesso",
            "mensagem" => "Usuário cadastrado com sucesso!"
        ];
        header('Location: ../index.php');

        exit();

    }else{
        // Criar uma sessão temporária para mostrar erro:
        session_start();

        $_SESSION['alerta'] = [
            "tipo" => "erro",
            "mensagem" => "Falha ao cadastrar usuário."
        ];
        header('Location: ../index.php');
        exit();
    }

}else{
    echo 'Essa página só pode ser carregada por POST!';
}

?>