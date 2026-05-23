<?php

session_start();

// Verificar login

if(!isset($_SESSION['usuario'])){

    header('Location: ../../index.php');

    exit();

}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Área do Aluno - POWERFIT</title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Fonte -->

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- CSS -->

    <link rel="stylesheet"
          href="../../assets/css/usuario.css">

</head>

<body>

    <!-- SIDEBAR -->

    <div class="sidebar">

        <div class="logo">

            <h1>POWERFIT</h1>

        </div>

        <div class="menu">

            <a href="#"
               class="active">

                <i class="bi bi-house-fill"></i>

                Início

            </a>

            <a href="#plano">

                <i class="bi bi-credit-card-fill"></i>

                Meu Plano

            </a>

            <a href="../../actions/usuario_sair.php">

                <i class="bi bi-box-arrow-right"></i>

                Sair

            </a>

        </div>

    </div>

    <!-- MAIN -->

    <div class="main">

        <!-- TOPO -->

        <div class="topbar">

            <div>

                <h2>
                    Área do Aluno
                </h2>

                <p>
                    Bem-vindo ao sistema POWERFIT
                </p>

            </div>

            <div class="usuario">

                <i class="bi bi-person-circle"></i>

                <?php echo $_SESSION['usuario']['nome_completo']; ?>

            </div>

        </div>

        <!-- CARD BOAS VINDAS -->

        <div class="welcome-card">

            <h1>

                Olá,
                <?php echo $_SESSION['usuario']['nome_completo']; ?>

            </h1>

            <p>

                Aqui você pode visualizar as informações do seu plano.

            </p>

        </div>

        <!-- PLANO -->

        <div class="plan-card"
             id="plano">

            <div class="plan-header">

                <h3>

                    <i class="bi bi-credit-card-2-front-fill"></i>

                    Meu Plano

                </h3>

            </div>

            <div class="plan-info">

                <div class="info-box">

                    <span>
                        Plano Atual
                    </span>

                    <h4>
                        Plano Premium
                    </h4>

                </div>

                <div class="info-box">

                    <span>
                        Valor Mensal
                    </span>

                    <h4>
                        R$ 99,90
                    </h4>

                </div>

                <div class="info-box">

                    <span>
                        Duração
                    </span>

                    <h4>
                        12 Meses
                    </h4>

                </div>

                <div class="info-box">

                    <span>
                        Status
                    </span>

                    <h4 class="text-success">
                        Ativo
                    </h4>

                </div>

            </div>

        </div>

    </div>

</body>
</html>