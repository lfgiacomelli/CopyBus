<?php
require_once __DIR__ . '/../../middleware/auth_gestor.php';
require_once __DIR__ . '/../../controllers/gestorController.php';

$controller = new GestorController();

$empresas = $controller->showEmpresas();
$empSelecionada = $_GET['emp_codigo'] ?? null;

$empresaNome = null;

foreach ($empresas as $e) {
    if ($e['emp_codigo'] == $empSelecionada) {
        $empresaNome = $e['emp_nome'];
        break;
    }
}
$temFuncionario = $controller->verificaSeTemFuncionario($_GET['emp_codigo']);
if($temFuncionario == true){
    header("Location: index.php");
    exit;
}


?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar novo funcionário | CopyBus</title>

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

            <?php if ($empresaNome): ?>
                <h1 class="display-6 fw-bold text-primary mb-2">
                    Cadastrar primeiro funcionário para a empresa <span class="text-muted"><?= htmlspecialchars($empresaNome) ?></span>
                </h1>
            <?php else: ?>
                <h1 class="display-6 fw-bold text-primary mb-2">
                    Cadastrar Novo Funcionário
                </h1>
            <?php endif; ?>

            <p class="text-muted fs-5">Insira os dados cadastrais.</p>
        </header>


        <div class="row">
            <div class="col-lg-12">
                <div class="card-body">

                    <form action="../../controllers/usuarioController.php" method="POST">

                        <input type="hidden" name="acao" value="incluir">

                        <div class="row g-4">

                            <div class="col-md-4 border-end-col pe-md-4">
                                <h4 class="h5 mb-4 fw-bold text-primary-emphasis"><i class="bi bi-person-rolodex me-2"></i> Dados Principais</h4>

                                <div class="mb-3">
                                    <label for="usu_nome" class="form-label fw-medium">Nome completo:</label>
                                    <input type="text" id="usu_nome" name="usu_nome" class="form-control form-control-lg custom-input" required>
                                </div>
                                <div class="mb-3">
                                    <label for="emp_codigo" class="form-label fw-medium">Empresa:</label>
                                    <select name="emp_codigo" id="emp_codigo" class="form-select form-select-lg" required>
                                        <option value="">Selecione uma empresa</option>

                                        <?php foreach ($empresas as $e): ?>
                                            <option
                                                value="<?= $e['emp_codigo'] ?>"
                                                <?= ($empSelecionada == $e['emp_codigo']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($e['emp_nome']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                </div>

                            </div>
                            <div class="col-md-4 ps-md-4">
                                <div class="mb-3">
                                    <h4 class="h5 mb-4 fw-bold text-primary-emphasis"><i class="bi bi-person-add me-2"></i>Login</h4>
                                    <label for="usu_email" class="form-label fw-medium">Email:</label>
                                    <input type="email" id="usu_email" name="usu_email" class="form-control form-control-lg custom-input" required placeholder="contato@empresa.com.br">
                                </div>
                                <div class="mb-3">
                                    <label for="usu_senha" class="form-label fw-medium">Senha:</label>
                                    <input type="password" id="usu_senha" name="usu_senha" class="form-control form-control-lg custom-input" required>
                                </div>


                                <div class="mt-5 pt-3 border-top text-center action-buttons-col-3">
                                    <button type="submit" class="btn btn-primary btn-lg px-4 mb-2 shadow-sm d-block d-md-inline-block">
                                        <i class="bi bi-person-add me-2"></i> Adicionar Funcionário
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
    </script>

    </script>
</body>

</html>