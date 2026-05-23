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

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Novo Plano - POWERFIT</title>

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

            <a href="../alunos/alunos.php">

                <i class="bi bi-people-fill"></i>
                Alunos

            </a>

            <a href="planos.php"
               class="active">

                <i class="bi bi-credit-card-fill"></i>
                Planos

            </a>

            <a href="#">

                <i class="bi bi-person-fill"></i>
                Usuários

            </a>

            <a href="../../actions/usuario_sair.php">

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
                    Novo Plano
                </h2>

                <p>
                    Cadastre um novo plano da academia
                </p>

            </div>

            <div class="admin-user">

                <i class="bi bi-person-circle"></i>

                <?php echo $_SESSION['usuario']['nome_completo']; ?>

            </div>

        </div>

        <!-- FORM -->

        <div class="table-container">

            <div class="table-header">

                <h4>
                    Dados do Plano
                </h4>

                <a href="planos.php"
                   class="btn btn-secondary">

                    Voltar

                </a>

            </div>

            <form action="../../actions/plano_cadastrar.php"
                  method="POST">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Nome do Plano
                        </label>

                        <input type="text"
                               name="nome_plano"
                               class="form-control"
                               required>

                    </div>

                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            Valor Mensal
                        </label>

                        <input type="number"
                               step="0.01"
                               name="valor_mensal"
                               class="form-control"
                               required>

                    </div>

                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            Duração (meses)
                        </label>

                        <input type="number"
                               name="duracao_meses"
                               class="form-control"
                               required>

                    </div>

                </div>

                <div class="mt-4 d-flex gap-2">

                    <button type="submit"
                            class="btn btn-purple">

                        <i class="bi bi-check-circle-fill"></i>
                        Cadastrar

                    </button>

                    <a href="planos.php"
                       class="btn btn-secondary">

                        Cancelar

                    </a>

                </div>

            </form>

        </div>

    </div>

</body>
</html>