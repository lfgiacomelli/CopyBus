<?php
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../controllers/veiculoController.php';

$controller = new VeiculoController();
$veiculos = $controller->listar();
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar veículos | CopyBus - Funcionário</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #007bff;
            --secondary-color: #6c757d;
            --light-bg: #f8f9fa;
            --card-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-bg);
        }

        .table-card {
            border-radius: .75rem;
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }

        .action-icon-btn {
            border-radius: 0.5rem;
            padding: 0.35rem 0.5rem;
            transition: .2s;
        }

        .action-icon-btn:hover {
            transform: translateY(-2px);
        }

        .modal-title {
            font-weight: 600;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="../empresas/index.php">
                <img src="../../assets/images/copybus.png" alt="Logo CopyBus" height="35" class="me-3">
                <h4 class="text-dark mb-0 fw-bold d-none d-sm-inline">
                    Funcionário <span class="text-primary">CopyBus</span>
                </h4>
            </a>
            <a href="../empresas/index.php" class="btn btn-outline-secondary ms-auto">
                <i class="bi bi-arrow-left me-2"></i> Voltar ao Painel
            </a>
        </div>
    </nav>

    <div class="container py-5">

        <header class="main-header d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="fw-bold text-dark mb-1">Gerenciamento de <span class="text-primary">Veículos</span></h1>
                <p class="text-muted fs-6">Visão geral e gestão essencial da frota.</p>
            </div>
            <a href="adicionar.php" class="btn btn-primary btn-lg shadow-lg">
                <i class="bi bi-building-add me-2"></i> Adicionar Veículo
            </a>
        </header>

        <!-- TABLE -->
        <div class="card table-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4 py-3">CÓDIGO</th>
                                <th>Modelo</th>
                                <th>Ano</th>
                                <th>Prefixo</th>
                                <th>Placa</th>
                                <th>Status</th>
                                <th>Odômetro</th>
                                <th class="text-center pe-4">AÇÕES</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php if (!empty($veiculos)): ?>
                                <?php foreach ($veiculos as $v): ?>
                                    <tr>
                                        <td class="ps-4"><strong>#<?= $v['vei_codigo'] ?></strong></td>
                                        <td><?= ucfirst($v['vei_modelo']) ?></td>
                                        <td><?= $v['vei_ano'] ?></td>
                                        <td><?= $v['vei_prefixo'] ?></td>
                                        <td><?= $v['vei_placa'] ?></td>
                                        <td><?= ucfirst($v['vei_status']) ?></td>
                                        <td><?= $v['vei_odometro'] ?> Km</td>

                                        <td class="text-center pe-4">

                                            <button
                                                class="btn btn-sm btn-outline-primary action-icon-btn me-2"
                                                onclick="openKmModal('<?= $v['vei_codigo'] ?>', '<?= $v['vei_modelo'] ?>')"
                                                title="Registrar nova quilometragem">
                                                <i class='bi bi-plus-lg'></i>
                                            </button>

                                            <a href="veiculo.php?vei_codigo=<?= $v['vei_codigo'] ?>"
                                                title="Informações do veículo"
                                                class="btn btn-sm btn-outline-secondary action-icon-btn me-2">
                                                <i class="bi bi-info-circle-fill"></i>
                                            </a>

                                            <a href="editar.php?vei_codigo=<?= $v['vei_codigo'] ?>"
                                                class="btn btn-sm btn-outline-secondary action-icon-btn me-2"
                                                title="Editar veículo">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <form action="../../controllers/veiculoController.php"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('Tem certeza que deseja excluir?');">
                                                <input type="hidden" name="acao" value="excluir">
                                                <input type="hidden" name="vei_codigo" value="<?= $v['vei_codigo'] ?>">
                                                <button class="btn btn-sm btn-outline-danger action-icon-btn"
                                                    title="Excluir veículo">
                                                    <i class="bi bi-trash-fill"></i>
                                                </button>
                                            </form>

                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <i class="bi bi-exclamation-circle me-2"></i>
                                        Nenhum veículo cadastrado.
                                    </td>
                                </tr>
                            <?php endif; ?>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <div class="modal fade" id="kmModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Registrar Quilometragem</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="../../controllers/veiculoController.php" method="POST">
                    <div class="modal-body">

                        <input type="hidden" name="acao" value="addKilometragem">
                        <input type="hidden" id="km_vei_codigo" name="vei_codigo">

                        <p><strong>Veículo:</strong> <span id="km_modelo"></span></p>
                        <p><strong>Código:</strong> <span id="km_codigo"></span></p>

                        <label class="mt-3 fw-semibold">Registrar nova quilometragem:</label>
                        <input type="number" name="km" class="form-control" required min="1" placeholder="Ex: 150">

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i> Salvar
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function openKmModal(codigo, modelo) {
            document.getElementById('km_vei_codigo').value = codigo;
            document.getElementById('km_modelo').innerText = modelo.toUpperCase();
            document.getElementById('km_codigo').innerText = codigo;

            const kmModal = new bootstrap.Modal(document.getElementById('kmModal'));
            kmModal.show();
        }
    </script>

</body>

</html>