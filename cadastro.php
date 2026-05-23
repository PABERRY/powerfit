<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cadastro - POWERFIT</title>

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

    <!-- CADASTRO -->
    <div class="login-container">

        <div class="login-card">

            <!-- LOGO -->

            <div class="logo">

                <h1>POWERFIT</h1>
                <p>Cadastro de Usuário</p>

            </div>

            <!-- FORM -->

            <form action="actions/usuario_cadastrar.php" method="POST">

                <!-- NOME -->

                <div class="input-group mb-3">

                    <span class="input-group-text">
                        <i class="bi bi-person-fill"></i>
                    </span>

                    <input
                        type="text"
                        name="nome_completo"
                        class="form-control"
                        placeholder="Digite seu nome completo"
                        required>

                </div>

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

                <!-- BOTÕES -->

                <div class="d-grid gap-3">

                    <button type="submit" class="btn-login">
                        Cadastrar
                    </button>

                    <a href="index.php" class="btn-cadastrar">
                        Voltar para Login
                    </a>

                </div>

            </form>

        </div>

    </div>

</body>

</html>