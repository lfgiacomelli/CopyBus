<?php
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../controllers/usuarioController.php';

$controller = new UsuarioController();

if (!isset($_GET['usu_codigo'])) {
    echo "Código de usuário não informado.";
    exit;
}

$usu_codigo = $_GET['usu_codigo'];

$usuario = $controller->getUsuarioById($usu_codigo);

if (!$usuario) {
    echo "Usuário não encontrado.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Funcionário: <?= htmlspecialchars($funcionário['usu_nome']) ?> | CopyBus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #0d6efd;
            --bg-light: #f8f9fa;
            --text-dark: #212529;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
        }

        .navbar {
            border-bottom: 1px solid #e9ecef;
            background-color: #fff !important;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
        }

        .form-label {
            font-weight: 500;
        }

        .form-control {
            border-radius: 0.5rem;
        }

        .btn-primary {
            border-radius: 0.5rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
        }

        .page-header h1 {
            font-weight: 600;
            color: var(--text-dark);
        }

        .page-header p {
            color: #6c757d;
        }

        .company-logo-preview {
            max-width: 120px;
            max-height: 80px;
            object-fit: contain;
            border-radius: 8px;
            margin-bottom: 1rem;
            border: 1px solid #dee2e6;
        }

        @media (min-width: 768px) {
            .border-end-col {
                border-right: 1px solid #e9ecef !important;
            }
        }

        .row>.col-md-6:last-child .border-end-col {
            border-right: none !important;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="../../assets/images/copybus.png" alt="Logo CopyBus" height="30" class="me-3">
                <h4 class="text-dark mb-0 fw-bold d-none d-sm-inline">Funcionário <span class="text-primary">CopyBus</span></h4>
            </a>
            <a href="index.php" class="btn btn-outline-secondary ms-auto d-flex align-items-center">
                <i class="bi bi-arrow-left me-2"></i> Voltar à Lista
            </a>
        </div>
    </nav>

    <div class="container py-5">

        <header class="page-header mb-5">
            <h1>Editar funcionário</h1>
            <p>Atualizando dados do funcionário <strong><?= htmlspecialchars($usuario['usu_nome']) ?></strong> (Cód: #<?= htmlspecialchars($usuario['usu_codigo']) ?>)</p>
        </header>

        <form action="../../controllers/usuarioController.php" method="POST">
            <input type="hidden" name="acao" value="editar">
            <input type="hidden" name="usu_codigo" value="<?= htmlspecialchars($usuario['usu_codigo']) ?>">

            <div class="row g-4">
                <div class="col-md-6 border-end-col pe-md-4">
                    <h4 class="h5 mb-4 fw-bold text-primary-emphasis"><i class="bi bi-person-rolodex me-2"></i> Dados Principais</h4>
                    <div class="mb-3">
                        <label for="usu_nome" class="form-label">Nome do usuario:</label>
                        <input type="text" id="usu_nome" name="usu_nome" class="form-control" required placeholder="Nome completo" value="<?= htmlspecialchars($usuario['usu_nome']) ?>">
                    </div>
                    <div class="mb-3">
                        <label for="usu_email" class="form-label">Email:</label>
                        <input type="email" id="usu_email" name="usu_email" class="form-control" required value="<?= htmlspecialchars($usuario['usu_email']) ?>">
                    </div>
                    <div class="mb-3">
                        <label for="usu_senha" class="form-label">Senha:</label>
                        <input type="email" id="usu_senha" name="usu_senha" class="form-control" placeholder="Digite uma senha nova caso queira alterar">
                    </div>
                </div>

            </div>
            <button type="submit" class="btn btn-primary btn-lg" id="btnSubmit">
                <i class="bi bi-save me-2"></i>
                <span class="btn-text">Atualizar usuario</span>
                <span class="spinner-border spinner-border-sm ms-2 d-none" role="status" aria-hidden="true" id="btnSpinner"></span>
            </button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>