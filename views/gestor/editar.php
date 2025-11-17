<?php
require_once __DIR__ . '/../../middleware/auth_gestor.php';
require_once __DIR__ . '/../../controllers/gestorController.php';

$controller = new GestorController();

if (!isset($_GET['ges_codigo'])) {
    header("Location: gestores.php?erro=codigo_nao_informado");
    exit;
}

$ges_codigo = $_GET['ges_codigo'];
$gestor = $controller->getGestorById($ges_codigo);

if (!$gestor) {
    header("Location: editar.php?erro=empresa_nao_encontrada");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Gestor: <?= htmlspecialchars($gestor['ges_nome']) ?> | CopyBus</title>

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
            <a class="navbar-brand d-flex align-items-center" href="../painel/index.php">
                <img src="../../assets/images/copybus.png" alt="Logo CopyBus" height="30" class="me-3">
                <span class="fw-bold text-primary">CopyBus</span>
            </a>
            <a href="gestores.php" class="btn btn-outline-secondary ms-auto d-flex align-items-center">
                <i class="bi bi-arrow-left me-2"></i> Voltar à Lista
            </a>
        </div>
    </nav>

    <div class="container py-5">

        <header class="page-header mb-5">
            <h1>Editar Empresa</h1>
            <p>Atualizando dados de <strong><?= htmlspecialchars($gestor['ges_nome']) ?></strong> (Cód: #<?= htmlspecialchars($gestor['ges_codigo']) ?>)</p>
        </header>

        <form id="formEmpresa" action="../../controllers/gestorController.php" method="POST">
            <input type="hidden" name="acao" value="editar">
            <input type="hidden" name="ges_codigo" value="<?= htmlspecialchars($gestor['ges_codigo']) ?>">

            <div class="row g-4">
                <div class="col-md-6 border-end-col pe-md-4">
                    <h4 class="h5 mb-4 fw-bold text-primary-emphasis"><i class="bi bi-person-rolodex me-2"></i> Dados Principais</h4>
                    <div class="mb-3">
                        <label for="emp_nome" class="form-label">Nome do Gestor:</label>
                        <input type="text" id="ges_nome" name="ges_nome" class="form-control" required placeholder="Nome completo" value="<?= htmlspecialchars($gestor['ges_nome']) ?>">
                    </div>
                    <div class="mb-3">
                        <label for="ges_email" class="form-label">E-MAIL:</label>
                        <input type="email" id="ges_email" name="ges_email" class="form-control" required value="<?= htmlspecialchars($gestor['ges_email']) ?>">
                    </div>
                    <div class="mb-3">
                        <label for="ges_status" class="form-label">Status:</label>
                        <select id="ges_status" name="ges_status" class="form-control" required>
                            <option value="ativo" <?= $gestor['ges_status'] == 'ativo' ? 'selected' : '' ?>>Ativo</option>
                            <option value="inativo" <?= $gestor['ges_status'] == 'inativo' ? 'selected' : '' ?>>Inativo</option>
                        </select>

                    </div>
                </div>

            </div>
            <button type="submit" class="btn btn-primary btn-lg" id="btnSubmit">
                <i class="bi bi-save me-2"></i>
                <span class="btn-text">Atualizar Gestor</span>
                <span class="spinner-border spinner-border-sm ms-2 d-none" role="status" aria-hidden="true" id="btnSpinner"></span>
            </button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>