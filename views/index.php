<?php

session_start();

$logado = $_SESSION['logado'] ?? false;
$gestor = $_SESSION['gestor'] ?? false;

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Frota | Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../css/style.css">
    <style>
        .session-box {
            border: 1px solid #dcdcdc;
            padding: 18px;
            border-radius: 14px;
            background: #ffffff;
            margin-top: 18px;
            transition: 0.2s ease-in-out;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .session-title {
            font-weight: 600;
            font-size: 1rem;
            color: #333;
        }

        .session-actions {
            margin-top: 12px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        /* Botões gerais */
        .session-btn {
            display: block;
            padding: 10px;
            border-radius: 10px;
            font-weight: 500;
            text-decoration: none;
            transition: 0.15s;
        }

        /* Estilos para botão Continuar e Encerrar */
        .session-btn.continuar {
            color: #fff;
        }

        .session-btn.encerrar {
            background: #f8d7da;
            border: 1px solid #dc3545;
            color: #dc3545;
        }

        .session-btn.encerrar:hover {
            background: #dc3545;
            color: #fff;
        }


        .session-actions.gestor .continuar {
            background: #0d6efd;
        }

        .session-actions.gestor .continuar:hover {
            background: #0b5ed7;
        }

        .session-actions.funcionario .continuar {
            background: #198754;
        }

        .session-actions.funcionario .continuar:hover {
            background: #157347;
        }

        .session-box:hover {
            transform: scale(1.01);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>

<body>

    <div class="container-fluid vh-100">
        <div class="row h-100">

            <div class="col-lg-7 d-none d-lg-flex align-items-center justify-content-center left-panel">
                <div class="asset-placeholder">
                    <img src="../assets/images/copybus.png" alt="assets copybus" width="120%">
                </div>
            </div>

            <div class="col-lg-5 col-md-12 d-flex align-items-center justify-content-center right-panel">
                <div class="login-box">
                    <div class="text-center mb-4">
                        <h2 class="mt-3">Acesse sua conta</h2>
                        <p class="text-muted">Selecione seu perfil para continuar.</p>
                    </div>

                    <a href="../views/gestor/login.php" class="card login-card mb-3 shadow-sm">
                        <div class="card-body d-flex align-items-center">
                            <i class="bi bi-person-gear icon-lg text-primary me-4"></i>
                            <div>
                                <h5 class="card-title mb-0">Sou Gestor</h5>
                                <p class="card-text text-muted mb-0">
                                    Controle todas as empresas e equipes.
                                </p>
                            </div>
                        </div>
                    </a>

                    <a href="../views/usuarios/login.php" class="card login-card shadow-sm">
                        <div class="card-body d-flex align-items-center">
                            <i class="bi bi-person-fill icon-lg text-success me-4"></i>
                            <div>
                                <h5 class="card-title mb-0">Sou Funcionário</h5>
                                <p class="card-text text-muted mb-0">
                                    Gerencie suas tarefas e atividades da empresa.
                                </p>
                            </div>
                        </div>
                    </a>
                    <?php if ($logado == true) : ?>
                        <div class="session-box text-center">
                            <h6 class="session-title mb-2">
                                <i class="bi bi-info-circle me-2"></i>
                                Você possui uma sessão aberta!
                            </h6>

                            <?php if ($gestor == true): ?>
                                <div class="session-actions gestor">
                                    <a href="gestor/index.php" class="session-btn continuar">
                                        <i class="bi bi-box-arrow-in-right me-1"></i>
                                        Continuar
                                    </a>

                                    <a href="gestor/logout.php" class="session-btn encerrar">
                                        <i class="bi bi-x-circle me-1"></i>
                                        Encerrar sessão
                                    </a>
                                </div>

                            <?php else : ?>
                                <div class="session-actions funcionario">
                                    <a href="empresas/index.php" class="session-btn continuar">
                                        <i class="bi bi-box-arrow-in-right me-1"></i>
                                        Continuar
                                    </a>
                                    <a href="usuarios/logout.php" class="session-btn encerrar">
                                        <i class="bi bi-x-circle me-1"></i>
                                        Encerrar sessão
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>


                    <div class="text-center mt-5">
                        <p class="text-muted small">&copy; 2025 CopyBus. Todos os direitos reservados.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.body.classList.add("loaded");
        });
    </script>
</body>

</html>