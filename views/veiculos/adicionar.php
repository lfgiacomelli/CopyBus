<?php
require_once __DIR__ . '/../../middleware/auth.php';

require_once __DIR__ . '/../../models/frotaModel.php';

require_once __DIR__ . '/../../bd/conexao.php';

require_once __DIR__ . '/../../models/empresaModel.php';


$frotaModel = new FrotaModel($pdo);
$frotas = $frotaModel->getAllFrotas($_SESSION['emp_codigo']);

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
            <h1 class="display-6 fw-bold text-primary mb-2">Cadastrar Novo Veículo</h1>
            <p class="text-muted fs-5">Insira os dados cadastrais.</p>
        </header>

        <div class="row">
            <div class="col-lg-12">
                <div class="card-body">

                    <form id="formVeiculo" action="../../controllers/veiculoController.php" method="POST" enctype="multipart/form-data">

                        <input type="hidden" name="acao" value="incluir">

                        <div class="row g-4">

                            <div class="col-md-4 border-end-col pe-md-4">
                                <h4 class="h5 mb-4 fw-bold text-primary-emphasis"><i class="bi bi-person-rolodex me-2"></i> Dados Principais</h4>
                                <div class="mb-3">
                                    <label for="vei_modelo" class="form-label fw-medium">Modelo:</label>
                                    <input type="text" id="vei_modelo" name="vei_modelo" class="form-control form-control-lg custom-input" required placeholder="Ex: Mercedes-Benz LT340">
                                </div>

                                <div class="mb-3">
                                    <label for="vei_placa" class="form-label fw-medium">Placa:</label>
                                    <input type="text" id="vei_placa" name="vei_placa" class="form-control form-control-lg custom-input" required placeholder="0000-AAA">
                                </div>

                                <div class="mb-3">
                                    <label for="vei_prefixo" class="form-label fw-medium">Prefixo:</label>
                                    <input type="text" id="vei_prefixo" name="vei_prefixo" class="form-control form-control-lg custom-input" required placeholder="0000">
                                </div>
                                <div class="mb-3">
                                    <label for="vei_ano" class="form-label fw-medium">Ano do veículo:</label>
                                    <input type="number" id="vei_ano" name="vei_ano" class="form-control form-control-lg custom-input" required placeholder="0000">
                                </div>
                            </div>
                            <div class="col-md-4 border-end-col px-md-4">
                                <h4 class="h5 mb-4 fw-bold text-primary-emphasis"><i class="bi bi-person-rolodex me-2"></i> Informações Relevantes</h4>

                                <div class="mb-3">
                                    <label for="cep" class="form-label fw-medium">Status:</label>
                                    <select name="vei_status" id="vei_status" class="form-control form-control-lg custom-input">
                                        <option value="manutenção">Manutenção</option>
                                        <option value="em uso">Em uso</option>
                                        <option value="sem utilização">Sem utilização</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="vei_odometro" class="form-label fw-medium">Odomêtro do veículo:</label>
                                    <input type="text" id="vei_odometro" name="vei_odometro" class="form-control form-control-lg custom-input" required placeholder="0000">
                                </div>
                                <div class="mb-3">
                                    <label for="vei_odometro" class="form-label fw-medium">Frota pertencente:</label>
                                    <select name="fro_codigo" id="fro_codigo" class="form-control form-control-lg custom-input" required>
                                        <option value="" disabled selected>Selecione a frota</option>

                                        <?php foreach ($frotas as $frota): ?>
                                            <option value="<?= $frota['fro_codigo'] ?>">
                                                <?= htmlspecialchars($frota['fro_nome']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="emp_codigo" class="form-label fw-medium">Empresa proprietária:</label>
                                    <input type="text" disabled value="<?= $empresa['emp_nome']; ?>" class="form-control form-control-lg custom-input">
                                </div>

                            </div>
                            <div class="col-md-4 ps-md-4">
                                <h4 class="h5 mb-4 fw-bold text-primary-emphasis"><i class="bi bi-image-fill me-2"></i> Mídia e Ações</h4>

                                <div class="mb-5">
                                    <label for="vei_imagem" class="form-label fw-medium">Imagem do veículo:</label>
                                    <input type="file" id="vei_imagem" name="vei_imagem" accept="image/*" class="form-control form-control-lg custom-input">
                                </div>

                                <div class="mt-5 pt-3 border-top text-center action-buttons-col-3">
                                    <button type="submit" class="btn btn-primary btn-lg px-4 mb-2 shadow-sm d-block d-md-inline-block">
                                        <i class="bi bi-building-add me-2"></i> Adicionar Veículo
                                    </button>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" id="emp_endereco" name="emp_endereco">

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
    </script>
</body>

</html>