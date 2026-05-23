<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - POWERFIT</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Fonte -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/login.css">

</head>

<body>
    <?php
    session_start();
    require_once('includes/alerts.php');
    ?>
    <!-- EFEITOS -->
    <div class="circle circle1"></div>
    <div class="circle circle2"></div>

    <!-- LOGIN -->
    <div class="login-container">

        <div class="login-card">

            <div class="logo">

                <h1>POWERFIT</h1>
                <p>Sistema de Academia</p>

            </div>

            <form action="actions/usuario_logar.php" method="POST">

                <!-- EMAIL -->

                <div class="input-group mb-3">

                    <span class="input-group-text">
                        <i class="bi bi-envelope-fill"></i>
                    </span>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Digite seu e-mail"
                        required>

                </div>

                <!-- SENHA -->

                <div class="input-group mb-4">

                    <span class="input-group-text">
                        <i class="bi bi-lock-fill"></i>
                    </span>

                    <input
                        type="password"
                        name="senha"
                        class="form-control"
                        placeholder="Digite sua senha"
                        required>

                </div>

                <!-- BOTÃO -->

                <div class="d-grid gap-3">

                    <button type="submit" class="btn-login">
                        Entrar
                    </button>

                    <a href="cadastro.php" class="btn-cadastrar">
                        Cadastrar
                    </a>

                </div>


            </form>

        </div>

    </div>

</body>

</html>