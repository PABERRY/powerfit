<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin - POWERFIT</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Fonte -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="../../assets/css/admin.css">

</head>

<body>

    <!-- SIDEBAR -->

    <div class="sidebar">

        <!-- LOGO -->

        <div class="logo">

            <h1>POWERFIT</h1>

        </div>

        <!-- MENU -->

        <div class="menu">

            <a href="#" class="active">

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

            <a href="../usuarios/usuarios.php">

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

                <h2>Dashboard</h2>
                <p>Bem-vindo ao painel administrativo</p>

            </div>

            <div class="admin-user">

                <i class="bi bi-person-circle"></i>
                Admin

            </div>

        </div>
        <?php

        require_once('../../admin/model/alunos.php');
        require_once('../../admin/model/planos.php');

        $a = new alunos();
        $p = new planos();

        $total_alunos = count($a->listar());

        $total_planos = count($p->listar());

        $faturamento = 0;

        foreach ($a->listar() as $aluno) {

            $faturamento += $aluno['valor_mensal'];
        }


        ?>
        <!-- CARDS -->

        <div class="row g-4">

            <!-- CARD -->

            <div class="col-md-4">

                <div class="dashboard-card">

                    <div class="card-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>

                    <h5>Total de Alunos</h5>

                    <h1>

                        <?php echo $total_alunos; ?>

                    </h1>

                </div>

            </div>

            <!-- CARD -->

            <div class="col-md-4">

                <div class="dashboard-card">

                    <div class="card-icon">
                        <i class="bi bi-credit-card-fill"></i>
                    </div>

                    <h5>Planos Ativos</h5>

                    <h1>

                        <?php echo $total_planos; ?>

                    </h1>

                </div>

            </div>

            <!-- CARD -->

            <div class="col-md-4">

                <div class="dashboard-card">

                    <div class="card-icon">
                        <i class="bi bi-currency-dollar"></i>
                    </div>

                    <h5>Faturamento</h5>

                    <h1>

                        R$
                        <?php echo number_format($faturamento, 2, ',', '.'); ?>

                    </h1>

                </div>

            </div>

        </div>

        <?php

        require_once('../../admin/model/alunos.php');

        $a = new alunos();

        $alunos = $a->listar();

        ?>

        <!-- TABELA -->

        <div class="table-container">

            <div class="table-header">

                <h4>
                    Últimos Alunos
                </h4>

                <a href="../alunos/cadastrar.php"
                    class="btn btn-purple">

                    Novo Aluno

                </a>

            </div>

            <table class="table table-dark table-hover align-middle">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Nome</th>
                        <th>Plano</th>
                        <th>Telefone</th>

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
                                <?php echo $aluno['nome_plano']; ?>
                            </td>

                            <td>
                                <?php echo $aluno['telefone']; ?>
                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>
    </div>

</body>

</html>