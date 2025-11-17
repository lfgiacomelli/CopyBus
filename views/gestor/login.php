<?php
session_start();

if (isset($_SESSION['logado']) && $_SESSION['logado'] === true) {
    header('Location: index.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Frota | Login Gestor</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../../css/style-login.css">
</head>

<body class="d-flex align-items-center justify-content-center">

    <div class="login-container shadow-lg">
        <div class="text-center mb-4">
            <div class="login-icon-wrapper">
                <i class="bi bi-person-gear"></i>

            </div>
            <h2 class="mt-3">Login do Gestor</h2>
            <p class="text-muted">Insira suas credenciais de acesso.</p>
        </div>

        <?php
        if (isset($_SESSION['erro_login'])) {
            echo '
            <div class="alert alert-danger d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div>
                    ' . htmlspecialchars($_SESSION['erro_login']) . '
                </div>
            </div>
            ';
            unset($_SESSION['erro_login']);
        }
        ?>

        <form method="POST" action="../../controllers/gestorController.php">
            <input type="hidden" name="acao" value="login">

            <div class="mb-3">
                <label for="ges_email" class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-envelope-fill"></i>
                    </span>
                    <input type="email" class="form-control" id="ges_email" name="ges_email" placeholder="seu.email@empresa.com" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="ges_senha" class="form-label">Senha</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-lock-fill"></i>
                    </span>
                    <input type="password" class="form-control" id="ges_senha" name="ges_senha" placeholder="Sua senha">
                </div>
            </div>


            <button type="submit" class="btn btn-primary w-100 btn-lg">
                <i class="bi bi-box-arrow-in-right me-2"></i>
                Entrar
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="../index.php" class="back-link">
                <i class="bi bi-arrow-left me-1"></i>
                Voltar para seleção de perfil
            </a>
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

