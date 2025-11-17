<?php
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../controllers/motoristaController.php';

require_once __DIR__ . '/../../models/empresaModel.php';
require_once __DIR__ . '/../../bd/conexao.php';

$empresaModel = new EmpresaModel($pdo);
$empresa = $empresaModel->getEmpresaById($_SESSION['emp_codigo']);

if (!isset($_GET['mot_codigo'])) {
    die("Motorista não informado.");
}

$controller = new MotoristaController();
$motorista = $controller->getMotoristaById($_GET['mot_codigo']);

if (!$motorista) {
    die("Motorista não encontrado.");
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Motorista: <?= htmlspecialchars($motorista['mot_nome']) ?> | CopyBus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        .navbar {
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
        }

        .form-label {
            font-weight: 500;
        }

        .form-control {
            border-radius: .5rem;
        }

        @media (min-width: 768px) {
            .border-end-col {
                border-right: 1px solid #e9ecef !important;
            }
        }

        .btn-primary {
            border-radius: .5rem;
            font-weight: 600;
            transition: .2s;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="../painel/index.php">
            <img src="../../assets/images/copybus.png" height="30" class="me-2">
            <span class="fw-bold text-primary">CopyBus</span>
        </a>

        <a href="index.php" class="btn btn-outline-secondary ms-auto d-flex align-items-center">
            <i class="bi bi-arrow-left me-2"></i> Voltar à Lista
        </a>
    </div>
</nav>

<div class="container py-5">

    <header class="mb-5">
        <h1 class="fw-semibold">Editar Motorista</h1>
        <p class="text-muted">Atualizando dados de <strong><?= htmlspecialchars($motorista['mot_nome']) ?></strong> (Cód: #<?= htmlspecialchars($motorista['mot_codigo']) ?>)</p>
    </header>

    <form action="../../controllers/motoristaController.php" method="POST" id="formMotorista">

        <input type="hidden" name="acao" value="editar">
        <input type="hidden" name="mot_codigo" value="<?= $motorista['mot_codigo'] ?>">
        <input type="hidden" name="emp_codigo" value="<?= $motorista['emp_codigo'] ?>">
        <input type="hidden" name="mot_updated_at" value="<?= date('Y-m-d H:i:s') ?>">

        <div class="row g-4">

            <!-- Coluna esquerda -->
            <div class="col-md-6 border-end-col pe-md-4">
                <h4 class="h5 mb-4 fw-bold text-primary-emphasis"><i class="bi bi-person-vcard me-2"></i> Dados Pessoais</h4>

                <div class="mb-3">
                    <label for="mot_nome" class="form-label">Nome Completo:</label>
                    <input type="text" id="mot_nome" name="mot_nome" class="form-control form-control-lg custom-input"
                           value="<?= htmlspecialchars($motorista['mot_nome']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="mot_cpf" class="form-label">CPF:</label>
                    <input type="text" id="mot_cpf" name="mot_cpf" class="form-control form-control-lg custom-input"
                           value="<?= htmlspecialchars($motorista['mot_cpf']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="mot_cnh" class="form-label">CNH:</label>
                    <input type="text" id="mot_cnh" name="mot_cnh" class="form-control form-control-lg custom-input"
                           value="<?= htmlspecialchars($motorista['mot_cnh']) ?>" required>
                </div>
            </div>

            <!-- Coluna direita -->
            <div class="col-md-6 ps-md-4">
                <h4 class="h5 mb-4 fw-bold text-primary-emphasis"><i class="bi bi-envelope-at me-2"></i> Informações Adicionais</h4>

                <div class="mb-3">
                    <label for="mot_email" class="form-label">E-mail:</label>
                    <input type="email" id="mot_email" name="mot_email" class="form-control form-control-lg custom-input"
                           value="<?= htmlspecialchars($motorista['mot_email']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="mot_status" class="form-label">Status:</label>
                    <select id="mot_status" name="mot_status" class="form-control form-control-lg custom-input">
                        <option value="ativo"   <?= $motorista['mot_status'] == 'ativo' ? 'selected' : '' ?>>Ativo</option>
                        <option value="inativo" <?= $motorista['mot_status'] == 'inativo' ? 'selected' : '' ?>>Inativo</option>
                        <option value="ferias"  <?= $motorista['mot_status'] == 'ferias' ? 'selected' : '' ?>>Férias</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="emp_nome" class="form-label">Empresa:</label>
                    <input type="text" disabled value="<?= $empresa['emp_nome']; ?>" class="form-control form-control-lg custom-input">
                </div>
            </div>

        </div>

        <button type="submit" class="btn btn-primary btn-lg mt-4" id="btnSubmit">
            <i class="bi bi-save me-2"></i> Atualizar Motorista
            <span class="spinner-border spinner-border-sm ms-2 d-none" id="btnSpinner"></span>
        </button>

    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const cpfInput = document.getElementById("mot_cpf");
    cpfInput.addEventListener("input", () => {
        let v = cpfInput.value.replace(/\D/g, "");
        v = v.replace(/^(\d{3})(\d)/, "$1.$2");
        v = v.replace(/^(\d{3})\.(\d{3})(\d)/, "$1.$2.$3");
        v = v.replace(/\.(\d{3})(\d)/, ".$1-$2");
        cpfInput.value = v.substring(0, 14);
    });

    const cnhInput = document.getElementById("mot_cnh");
    cnhInput.addEventListener("input", () => {
        cnhInput.value = cnhInput.value.replace(/\D/g, "").substring(0, 11);
    });
</script>

</body>
</html>
