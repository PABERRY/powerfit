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

require_once('../../admin/model/alunos.php');
require_once('../../admin/model/planos.php');

if(!isset($_GET['id'])){

    header('Location: alunos.php');
    exit();

}

$a = new alunos();

$a->id = $_GET['id'];

$resultado = $a->listarPorId();

if(count($resultado) != 1){

    header('Location: alunos.php');
    exit();

}

$aluno = $resultado[0];

$p = new planos();

$planos = $p->listar();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Editar Aluno - POWERFIT</title>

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
                    Editar Aluno
                </h2>

                <p>
                    Atualize os dados do aluno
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
                    Dados do Aluno
                </h4>

                <a href="alunos.php"
                   class="btn btn-secondary">

                    Voltar

                </a>

            </div>

            <form action="../../actions/aluno_editar.php"
                  method="POST">

                <input type="hidden"
                       name="id"
                       value="<?php echo $aluno['id']; ?>">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Nome Completo
                        </label>

                        <input type="text"
                               name="nome_completo"
                               class="form-control"
                               value="<?php echo $aluno['nome_completo']; ?>"
                               required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            CPF
                        </label>

                        <input type="text"
                               name="cpf"
                               class="form-control"
                               value="<?php echo $aluno['cpf']; ?>"
                               required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Data de Nascimento
                        </label>

                        <input type="date"
                               name="data_nascimento"
                               class="form-control"
                               value="<?php echo $aluno['data_nascimento']; ?>"
                               required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Telefone
                        </label>

                        <input type="text"
                               name="telefone"
                               class="form-control"
                               value="<?php echo $aluno['telefone']; ?>">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            E-mail
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="<?php echo $aluno['email']; ?>">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Plano
                        </label>

                        <select name="id_plano"
                                class="form-control"
                                required>

                            <?php foreach($planos as $plano){ ?>

                                <option value="<?php echo $plano['id']; ?>"

                                    <?php

                                    if($plano['id'] == $aluno['id_plano']){

                                        echo "selected";

                                    }

                                    ?>>

                                    <?php echo $plano['nome_plano']; ?>

                                    -

                                    R$
                                    <?php echo number_format($plano['valor_mensal'], 2, ',', '.'); ?>

                                </option>

                            <?php } ?>

                        </select>

                    </div>

                </div>

                <div class="mt-4 d-flex gap-2">

                    <button type="submit"
                            class="btn btn-purple">

                        <i class="bi bi-check-circle-fill"></i>
                        Salvar

                    </button>

                    <a href="alunos.php"
                       class="btn btn-secondary">

                        Cancelar

                    </a>

                </div>

            </form>

        </div>

    </div>

</body>
</html>