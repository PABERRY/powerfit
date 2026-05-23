<?php

session_start();

if (!isset($_SESSION['usuario'])) {

    header('Location: ../../index.php');
    exit();
}

if ($_SESSION['usuario']['tipo'] != 1) {

    header('Location: ../home/home.php');
    exit();
}

require_once('../../admin/model/alunos.php');

$a = new alunos();

$alunos = $a->listar();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Alunos - POWERFIT</title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Icons -->

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Fonte -->

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- CSS -->

    <link rel="stylesheet"
        href="../../assets/css/admin.css">

</head>

<body>

    <!-- SIDEBAR -->

    <div class="sidebar">

        <div class="logo">

            <h1>POWERFIT</h1>

        </div>

        <div class="menu">

            <a href="../painel/index.php">

                <i class="bi bi-grid-fill"></i>
                Dashboard

            </a>

            <a href="alunos.php"
                class="active">

                <i class="bi bi-people-fill"></i>
                Alunos

            </a>

    <a href="../planos/planos.php">

        <i class="bi bi-credit-card-fill"></i>
        Planos

    </a>
            <a href="../usuarios/usuarios.php">

                <i class="bi bi-person-fill"></i>
                Usuários

            </a>

            <a href="../../actions/logout.php">

                <i class="bi bi-box-arrow-right"></i>
                Logout

            </a>

        </div>

    </div>

    <!-- MAIN -->

    <div class="main">

        <!-- TOPBAR -->

        <div class="topbar">

            <div>

                <h2>
                    Alunos
                </h2>

                <p>
                    Gerencie os alunos cadastrados
                </p>

            </div>

            <div class="admin-user">

                <i class="bi bi-person-circle"></i>

                <?php echo $_SESSION['usuario']['nome_completo']; ?>

            </div>

        </div>

        <!-- TABELA -->

        <div class="table-container">

            <div class="table-header">

                <h4>
                    Lista de Alunos
                </h4>

                <a href="cadastrar.php"
                    class="btn btn-purple">

                    <i class="bi bi-plus-circle-fill"></i>
                    Novo Aluno

                </a>

            </div>

            <div class="table-responsive">

                <table class="table table-dark table-hover align-middle">

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Nome</th>
                            <th>CPF</th>
                            <th>Telefone</th>
                            <th>Plano</th>
                            <th>Ações</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($alunos as $aluno) { ?>

                            <tr>

                                <td>
                                    <?php echo $aluno['id']; ?>
                                </td>

                                <td>
                                    <?php echo $aluno['nome_completo']; ?>
                                </td>

                                <td>
                                    <?php echo $aluno['cpf']; ?>
                                </td>

                                <td>
                                    <?php echo $aluno['telefone']; ?>
                                </td>

                                <td>
                                    <?php echo $aluno['nome_plano']; ?>
                                </td>

                                <td>

                                    <a href="editar_aluno.php?id=<?php echo $aluno['id']; ?>"
                                        class="btn btn-warning btn-sm">

                                        <i class="bi bi-pencil-fill"></i>

                                    </a>

                                    <a href="../../actions/aluno_apagar.php?id=<?php echo $aluno['id']; ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Deseja excluir este aluno?')">

                                        <i class="bi bi-trash-fill"></i>

                                    </a>

                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</body>

</html>