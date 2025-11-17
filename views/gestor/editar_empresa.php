<?php
require_once __DIR__ . '/../../middleware/auth_gestor.php';
require_once __DIR__ . '/../../controllers/gestorController.php';

$controller = new GestorController();

if (!isset($_GET['emp_codigo'])) {
    header("Location: listar_empresas.php?erro=codigo_nao_informado");
    exit;
}

$emp_codigo = $_GET['emp_codigo'];
$empresa = $controller->getEmpresaByCodigo($emp_codigo);

if (!$empresa) {
    header("Location: editar_empresa.php?erro=empresa_nao_encontrada");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Empresa: <?= htmlspecialchars($empresa['emp_nome']) ?> | CopyBus</title>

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
            <a href="empresas.php" class="btn btn-outline-secondary ms-auto d-flex align-items-center">
                <i class="bi bi-arrow-left me-2"></i> Voltar à Lista
            </a>
        </div>
    </nav>

    <div class="container py-5">

        <header class="page-header mb-5">
            <h1>Editar Empresa</h1>
            <p>Atualizando dados de <strong><?= htmlspecialchars($empresa['emp_nome']) ?></strong> (Cód: #<?= htmlspecialchars($empresa['emp_codigo']) ?>)</p>
        </header>

        <form id="formEmpresa" action="../../controllers/gestorController.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="acao" value="editar_empresa">
            <input type="hidden" name="emp_codigo" value="<?= htmlspecialchars($empresa['emp_codigo']) ?>">

            <div class="row g-4">
                <div class="col-md-6 border-end-col pe-md-4">
                    <h4 class="h5 mb-4 fw-bold text-primary-emphasis"><i class="bi bi-person-rolodex me-2"></i> Dados Principais</h4>
                    <div class="mb-3">
                        <label for="emp_nome" class="form-label">Nome da Empresa:</label>
                        <input type="text" id="emp_nome" name="emp_nome" class="form-control" required placeholder="Nome completo" value="<?= htmlspecialchars($empresa['emp_nome']) ?>">
                    </div>
                    <div class="mb-3">
                        <label for="emp_cnpj" class="form-label">CNPJ:</label>
                        <input type="text" id="emp_cnpj" name="emp_cnpj" maxlength="18" oninput="mascaraCNPJ(this)" class="form-control" required placeholder="00.000.000/0000-00" value="<?= htmlspecialchars($empresa['emp_cnpj']) ?>">
                    </div>

                    <h4 class="h5 mt-4 mb-3 fw-bold text-primary-emphasis"><i class="bi bi-telephone-fill me-2"></i> Contato</h4>
                    <div class="mb-3">
                        <label for="emp_email" class="form-label">E-mail Corporativo:</label>
                        <input type="email" id="emp_email" name="emp_email" class="form-control" required placeholder="contato@empresa.com.br" value="<?= htmlspecialchars($empresa['emp_email'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label for="emp_telefone" class="form-label">Telefone:</label>
                        <input type="text" id="emp_telefone" name="emp_telefone" class="form-control" oninput="mascaraTelefone(this)" required placeholder="(XX) XXXXX-XXXX" value="<?= htmlspecialchars($empresa['emp_telefone'] ?? '') ?>">
                    </div>
                </div>

                <div class="col-md-6 ps-md-4">
                    <h4 class="h5 mb-4 fw-bold text-primary-emphasis"><i class="bi bi-pin-map-fill me-2"></i> Endereço</h4>
                    <div class="mb-3">
                        <label for="emp_endereco" class="form-label">Endereço Completo:</label>
                        <input type="text" id="emp_endereco" name="emp_endereco" class="form-control" required placeholder="Rua, Número, Bairro, Cidade - UF" value="<?= htmlspecialchars($empresa['emp_endereco'] ?? '') ?>">
                    </div>

                    <h4 class="h5 mt-4 mb-3 fw-bold text-primary-emphasis"><i class="bi bi-image-fill me-2"></i> Logo da Empresa</h4>
                    <?php if (!empty($empresa['emp_logo'])): ?>
                        <div class="d-flex justify-content-center mb-3">
                            <img src="<?= htmlspecialchars($empresa['emp_logo']) ?>" alt="Logo Empresa" width="300" height="300" class="img-fluid rounded">
                        </div>
                    <?php else: ?>
                        <p class="text-center">Empresa sem imagem cadastrada!</p>
                    <?php endif; ?>


                    <div class="mb-5">
                        <label for="emp_logo" class="form-label fw-medium">Logo da Empresa:</label>
                        <input type="hidden" name="emp_logo_atual" value="<?= htmlspecialchars($empresa['emp_logo'] ?? '') ?>">
                        <input type="file" id="emp_logo" name="emp_logo" accept="image/*" class="form-control">
                    </div>


                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-primary btn-lg" id="btnSubmit">
                            <i class="bi bi-save me-2"></i>
                            <span class="btn-text">Atualizar Empresa</span>
                            <span class="spinner-border spinner-border-sm ms-2 d-none" role="status" aria-hidden="true" id="btnSpinner"></span>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function mascaraCNPJ(campo) {
            let valor = campo.value.replace(/\D/g, '');
            valor = valor.replace(/^(\d{2})(\d)/, "$1.$2");
            valor = valor.replace(/^(\d{2})\.(\d{3})(\d)/, "$1.$2.$3");
            valor = valor.replace(/\.(\d{3})(\d)/, ".$1/$2");
            valor = valor.replace(/(\d{4})(\d)/, "$1-$2");
            campo.value = valor;
        }

        function mascaraTelefone(campo) {
            let valor = campo.value.replace(/\D/g, "");
            if (valor.length > 11) valor = valor.slice(0, 11);
            if (valor.length <= 10) {
                valor = valor.replace(/^(\d{2})(\d)/g, "($1) $2");
                valor = valor.replace(/(\d)(\d{4})$/, "$1-$2");
            } else {
                valor = valor.replace(/^(\d{2})(\d)/g, "($1) $2");
                valor = valor.replace(/(\d{5})(\d)/, "$1-$2");
            }
            campo.value = valor;
        }

        document.addEventListener("DOMContentLoaded", function() {
            mascaraCNPJ(document.getElementById('emp_cnpj'));
            mascaraTelefone(document.getElementById('emp_telefone'));
        });
        const form = document.getElementById('formEmpresa');
        const btn = document.getElementById('btnSubmit');
        const spinner = document.getElementById('btnSpinner');
        const btnText = btn.querySelector('.btn-text');

        form.addEventListener('submit', function() {
            btn.disabled = true;

            btnText.classList.add('d-none');
            spinner.classList.remove('d-none');
        });
    </script>

</body>

</html>