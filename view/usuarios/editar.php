<?php

session_start();

if(!isset($_SESSION['usuario'])){

    header('Location: ../../index.php');
    exit();

}

if($_SESSION['usuario']['tipo'] != 1){

    header('Location: ../home/home.php');
    exit();

}

require_once('../../admin/model/usuarios.php');

if(!isset($_GET['id'])){

    header('Location: usuarios.php');
    exit();

}

$u = new usuarios();

$u->id = $_GET['id'];

$resultado = $u->listarPorId();

if(count($resultado) != 1){

    header('Location: usuarios.php');
    exit();

}

$usuario = $resultado[0];

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Editar Usuário - POWERFIT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="../../assets/css/admin.css">

</head>

<body>

<div class="sidebar">

    <div class="logo">

        <h1>POWERFIT</h1>

    </div>

    <div class="menu">

        <a href="../painel/index.php">

            <i class="bi bi-grid-fill"></i>
            Dashboard

        </a>

        <a href="../alunos/alunos.php">

            <i class="bi bi-people-fill"></i>
            Alunos

        </a>

        <a href="../planos/planos.php">

            <i class="bi bi-credit-card-fill"></i>
            Planos

        </a>

        <a href="usuarios.php"
           class="active">

            <i class="bi bi-person-fill"></i>
            Usuários

        </a>

        <a href="../../actions/usuario_sair.php">

            <i class="bi bi-box-arrow-right"></i>
            Logout

        </a>

    </div>

</div>

<div class="main">

    <div class="topbar">

        <div>

            <h2>
                Editar Usuário
            </h2>

            <p>
                Atualize os dados do usuário
            </p>

        </div>

    </div>

    <div class="table-container">

        <form action="../../actions/usuario_editar.php"
              method="POST">

            <input type="hidden"
                   name="id"
                   value="<?php echo $usuario['id']; ?>">

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Nome
                    </label>

                    <input type="text"
                           name="nome_completo"
                           class="form-control"
                           value="<?php echo $usuario['nome_completo']; ?>"
                           required>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        E-mail
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="<?php echo $usuario['email']; ?>"
                           required>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Nova Senha
                    </label>

                    <input type="password"
                           name="senha"
                           class="form-control"
                           required>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Tipo
                    </label>

                    <select name="tipo"
                            class="form-control">

                        <option value="0"

                            <?php

                            if($usuario['tipo'] == 0){

                                echo "selected";

                            }

                            ?>>

                            Comum

                        </option>

                        <option value="1"

                            <?php

                            if($usuario['tipo'] == 1){

                                echo "selected";

                            }

                            ?>>

                            Administrador

                        </option>

                    </select>

                </div>

            </div>

            <div class="mt-4 d-flex gap-2">

                <button type="submit"
                        class="btn btn-purple">

                    Salvar

                </button>

                <a href="usuarios.php"
                   class="btn btn-secondary">

                    Cancelar

                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>