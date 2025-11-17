<?php require_once __DIR__ . '/../../middleware/auth.php';

require_once __DIR__ . '/../../models/empresaModel.php';

require_once __DIR__ . '/../../bd/conexao.php';

$empresaModel = new EmpresaModel($pdo);
$empresa = $empresaModel->getEmpresaById($_SESSION['emp_codigo']);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Nova Empresa | CopyBus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../../css/style-add-company.css">
    <style>
        @media (min-width: 768px) {
            .border-end-col {
                border-right: 1px solid #e9ecef !important;
            }
        }

        .row>.col-md-4:last-child .border-end-col {
            border-right: none !important;
        }

        .select-icon {
            position: absolute;
            right: 18px;
            bottom: 14px;
            font-size: 1.2rem;
            pointer-events: none;
            color: #6c757d;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="../../assets/images/copybus.png" alt="Logo CopyBus" height="30" class="me-2">
                <h4 class="text-primary mb-0 fw-bold d-none d-sm-inline">CopyBus</h4>
            </a>
            <a href="index.php" class="btn btn-outline-secondary ms-auto">
                <i class="bi bi-arrow-left me-1"></i> Voltar ao Painel
            </a>
        </div>
    </nav>

    <div class="main-content container py-5 m-5">

        <header class="mb-5">
            <h1 class="display-6 fw-bold text-primary mb-2">Cadastrar Novo Motorista</h1>
            <p class="text-muted fs-5">Insira os dados cadastrais.</p>
        </header>

        <div class="row">
            <div class="col-lg-12">
                <div class="card-body">

                    <form action="../../controllers/motoristaController.php" method="POST">

                        <input type="hidden" name="acao" value="incluir">

                        <div class="row g-4">

                            <div class="col-md-4 border-end-col pe-md-4">
                                <h4 class="h5 mb-4 fw-bold text-primary-emphasis"><i class="bi bi-person-rolodex me-2"></i> Dados Principais</h4>

                                <div class="mb-3">
                                    <label for="mot_nome" class="form-label fw-medium">Nome completo:</label>
                                    <input type="text" id="mot_nome" name="mot_nome" class="form-control form-control-lg custom-input" required>
                                </div>
                                <div class="mb-3">
                                    <label for="mot_cpf" class="form-label fw-medium">CPF:</label>
                                    <input type="text" id="mot_cpf" name="mot_cpf" class="form-control form-control-lg custom-input" required placeholder="000.000.000-00">
                                </div>

                                <div class="mb-3">
                                    <label for="mot_cnh" class="form-label fw-medium">CNH:</label>
                                    <input type="text" id="mot_cnh" name="mot_cnh" class="form-control form-control-lg custom-input" placeholder="00000000000" required>
                                </div>
                                <input type="hidden" name="mot_created_at" id="mot_created_at" value="<?= date('Y-m-d H:i:s') ?>">
                                <input type="hidden" name="mot_updated_at" id="mot_updated_at" value="<?= date('Y-m-d H:i:s') ?>">
                            </div>
                            <div class="col-md-4 ps-md-4">
                                <div class="mb-3">
                                    <h4 class="h5 mb-4 fw-bold text-primary-emphasis"><i class="bi bi-telephone-fill me-2"></i> Informações relevantes</h4>
                                    <label for="mot_email" class="form-label fw-medium">Email:</label>
                                    <input type="email" id="mot_email" name="mot_email" class="form-control form-control-lg custom-input" required placeholder="contato@empresa.com.br">
                                </div>
                                <div class="mb-3 position-relative">
                                    <label for="mot_status" class="form-label fw-medium">Status do Motorista:</label>
                                    <select name="mot_status" id="mot_status"
                                        class="form-control form-control-lg custom-input pe-5">
                                        <option value="ativo">Ativo</option>
                                        <option value="inativo">Inativo</option>
                                        <option value="ferias">Férias</option>
                                    </select>

                                    <i class="bi bi-chevron-down select-icon"></i>
                                </div>
                                <div class="mb-3">
                                    <label for="mot_status" class="form-label fw-medium">Empresa:</label>
                                    <input type="text" disabled value="<?= $empresa['emp_nome']; ?>" class="form-control form-control-lg custom-input">
                                    <input type="hidden" value="<?= $_SESSION['emp_codigo']; ?>" name="emp_codigo" id="emp_codigo">
                                </div>
                                <div class="mt-5 pt-3 border-top text-center action-buttons-col-3">
                                    <button type="submit" class="btn btn-primary btn-lg px-4 mb-2 shadow-sm d-block d-md-inline-block">
                                        <i class="bi bi-person-add me-2"></i> Adicionar Motorista
                                    </button>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.body.classList.add("loaded");
        });

        const cpfInput = document.getElementById("mot_cpf");
        cpfInput.addEventListener("input", function() {
            let cpf = cpfInput.value.replace(/\D/g, "");
            cpf = cpf.replace(/^(\d{3})(\d)/, "$1.$2");
            cpf = cpf.replace(/^(\d{3})\.(\d{3})(\d)/, "$1.$2.$3");
            cpf = cpf.replace(/\.(\d{3})(\d)/, ".$1-$2");
            cpfInput.value = cpf.substring(0, 14);
        });

        const cnhInput = document.getElementById("mot_cnh");
        cnhInput.addEventListener("input", function() {
            let cnh = cnhInput.value.replace(/\D/g, "");
            cnhInput.value = cnh.substring(0, 11);
        });
    </script>

    </script>
</body>

</html>