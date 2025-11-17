<?php
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../controllers/veiculoController.php';
require_once __DIR__ . '/../../bd/conexao.php';
require_once __DIR__ . '/../../models/veiculoModel.php';

// Verifica ID
if (!isset($_GET['vei_codigo']) || empty($_GET['vei_codigo'])) {
    header("Location: listar_veiculos.php?erro=codigo_nao_informado");
    exit;
}

$vei_codigo = intval($_GET['vei_codigo']);

// Controller
$controller = new VeiculoController();
$veiculo = $controller->getVeiculoById($vei_codigo);

if (!$veiculo) {
    header("Location: listar_veiculos.php?erro=veiculo_nao_encontrado");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM frotas WHERE emp_codigo = ?");
$stmt->execute([$_SESSION['emp_codigo']]);
$frotas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Veículo: <?= htmlspecialchars($veiculo['vei_modelo']) ?> | CopyBus</title>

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

        .form-control, .form-select {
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

        .vehicle-image-preview {
            max-width: 320px;
            max-height: 220px;
            object-fit: cover;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="../empresas/index.php">
            <img src="../../assets/images/copybus.png" alt="Logo CopyBus" height="30" class="me-3">
            <span class="fw-bold text-primary">CopyBus</span>
        </a>
        <a href="index.php" class="btn btn-outline-secondary ms-auto d-flex align-items-center">
            <i class="bi bi-arrow-left me-2"></i> Voltar à lista
        </a>
    </div>
</nav>

<div class="container py-5">

    <header class="page-header mb-5">
        <h1>Editar Veículo</h1>
        <p>
            Atualizando o veículo <strong><?= htmlspecialchars($veiculo['vei_modelo']) ?></strong>
            (Cód: #<?= htmlspecialchars($veiculo['vei_codigo']) ?>)
        </p>
    </header>

    <form id="formVeiculo" action="../../controllers/veiculoController.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="acao" value="editar">
        <input type="hidden" name="vei_codigo" value="<?= htmlspecialchars($veiculo['vei_codigo']) ?>">

        <div class="row g-4">

            <div class="col-md-6 pe-md-4">
                <h4 class="h5 mb-4 fw-bold text-primary-emphasis"><i class="bi bi-truck me-2"></i> Dados do Veículo</h4>

                <div class="mb-3">
                    <label class="form-label">Modelo:</label>
                    <input type="text" name="vei_modelo" class="form-control"
                           value="<?= htmlspecialchars($veiculo['vei_modelo']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Placa:</label>
                    <input type="text" name="vei_placa" class="form-control"
                           value="<?= htmlspecialchars($veiculo['vei_placa']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ano:</label>
                    <input type="number" name="vei_ano" class="form-control"
                           value="<?= htmlspecialchars($veiculo['vei_ano']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Prefixo:</label>
                    <input type="number" name="vei_prefixo" class="form-control"
                           value="<?= htmlspecialchars($veiculo['vei_prefixo']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Odômetro:</label>
                    <input type="number" name="vei_odometro" class="form-control"
                           value="<?= htmlspecialchars($veiculo['vei_odometro']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Frota:</label>
                    <select name="fro_codigo" class="form-select" required>
                        <option value="">Selecione</option>
                        <?php foreach ($frotas as $f): ?>
                            <option value="<?= $f['fro_codigo'] ?>"
                                <?= $veiculo['fro_codigo'] == $f['fro_codigo'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($f['fro_nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status:</label>
                    <select name="vei_status" class="form-select">
                        <option value="ativo" <?= $veiculo['vei_status'] == 'ativo' ? 'selected' : '' ?>>Ativo</option>
                        <option value="inativo" <?= $veiculo['vei_status'] == 'inativo' ? 'selected' : '' ?>>Inativo</option>
                        <option value="manutencao" <?= $veiculo['vei_status'] == 'manutencao' ? 'selected' : '' ?>>Manutenção</option>
                    </select>
                </div>
            </div>

            <div class="col-md-6 ps-md-4">
                <h4 class="h5 mb-4 fw-bold text-primary-emphasis"><i class="bi bi-image me-2"></i> Imagem do Veículo</h4>

                <?php if (!empty($veiculo['vei_imagem'])): ?>
                    <div class="text-center mb-3">
                        <img src="<?= htmlspecialchars($veiculo['vei_imagem']) ?>" class="vehicle-image-preview" alt="Imagem do Veículo">
                    </div>
                <?php else: ?>
                    <p class="text-center">Nenhuma imagem cadastrada para este veículo.</p>
                <?php endif; ?>

                <div class="mb-4">
                    <label class="form-label">Alterar Imagem:</label>
                    <input type="hidden" name="vei_imagem_atual" value="<?= htmlspecialchars($veiculo['vei_imagem'] ?? '') ?>">
                    <input type="file" name="vei_imagem" class="form-control" accept="image/*">
                </div>

                <div class="text-end mt-4">
                    <button type="submit" id="btnSubmit" class="btn btn-primary btn-lg">
                        <i class="bi bi-save me-2"></i>
                        <span class="btn-text">Salvar Alterações</span>
                        <span class="spinner-border spinner-border-sm ms-2 d-none" id="btnSpinner"></span>
                    </button>
                </div>
            </div>
        </div>

    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const form = document.getElementById('formVeiculo');
    const btn = document.getElementById('btnSubmit');
    const spinner = document.getElementById('btnSpinner');
    const btnText = btn.querySelector('.btn-text');

    form.addEventListener('submit', function () {
        btn.disabled = true;
        btnText.classList.add('d-none');
        spinner.classList.remove('d-none');
    });
</script>

</body>
</html>
