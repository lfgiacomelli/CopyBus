<?php
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../controllers/veiculoController.php';

if (!isset($_GET['vei_codigo']) || empty($_GET['vei_codigo'])) {
    die("Veículo não encontrado.");
}

$vei_codigo = intval($_GET['vei_codigo']);

$controller = new VeiculoController();
$veiculo = $controller->getVeiculoById($vei_codigo);

if (!$veiculo) {
    die("Veículo não encontrado no banco de dados.");
}

list($dataCreated, $horaCreated) = explode(' ', $veiculo['vei_created_at']);
$dataCreated = implode('/', array_reverse(explode('-', $dataCreated)));
$createdFormatado = "$dataCreated às $horaCreated";

list($dataUpdated, $horaUpdated) = explode(' ', $veiculo['vei_updated_at']);
$dataUpdated = implode('/', array_reverse(explode('-', $dataUpdated)));
$updatedFormatado = "$dataUpdated às $horaUpdated";

$infos = [
    "Código" => $veiculo['vei_codigo'],
    "Modelo" => ucfirst($veiculo['vei_modelo']),
    "Placa" => $veiculo['vei_placa'],
    "Ano" => $veiculo['vei_ano'],
    "Status" => ucfirst($veiculo['vei_status']),
    "Prefixo" => $veiculo['vei_prefixo'],
    "Odômetro" => $veiculo['vei_odometro'] . " Km",
    "Frota" => $veiculo['fro_nome'],
    "Empresa proprietária" => $veiculo['emp_nome'],
    "Criado em" => $createdFormatado,
    "Atualizado em" => $updatedFormatado,
];
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes do Veículo | CopyBus - Gestor</title>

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

        .navbar {
            border-bottom: 1px solid #e9ecef;
        }

        .navbar-brand img {
            filter: drop-shadow(0 2px 2px rgba(0, 0, 0, 0.1));
        }

        .details-card {
            border-radius: 0.75rem;
            box-shadow: var(--card-shadow);
            background: #fff;
            padding: 2rem;
        }

        .info-title {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--secondary-color);
            text-transform: uppercase;
        }

        .info-value {
            font-size: 1.1rem;
            font-weight: 500;
            color: #000;
        }

        .vehicle-image {
            max-width: 100%;
        }

        .action-btn {
            min-width: 130px;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="../../assets/images/copybus.png" alt="CopyBus" height="35" class="me-3">
                <h4 class="text-dark mb-0 fw-bold d-none d-sm-inline">Funcionário <span class="text-primary">CopyBus</span></h4>
            </a>

            <a href="index.php" class="btn btn-outline-secondary d-flex align-items-center ms-auto">
                <i class="bi bi-arrow-left me-2"></i> Voltar
            </a>
        </div>
    </nav>

    <div class="container py-5">

        <header class="mb-4">
            <h1 class="fw-bold text-dark mb-1">Detalhes do <span class="text-primary">Veículo</span></h1>
            <p class="text-muted fs-6">Informações completas do veículo escolhido.</p>
        </header>

        <div class="details-card">

            <div class="row">
                <div class="col-lg-4 text-center mb-4">
                    <?php if (!empty($veiculo['vei_imagem'])): ?>
                        <img src="<?= $veiculo['vei_imagem'] ?>" class="vehicle-image" alt="Imagem do veículo">
                    <?php else: ?>
                        <div class="p-4 bg-light rounded text-secondary">Nenhuma imagem cadastrada</div>
                    <?php endif; ?>
                </div>
                <div class="col-lg-8">
                    <div class="row g-3">

                        <?php foreach ($infos as $label => $value): ?>
                            <div class="col-md-6">
                                <span class="info-title"><?= $label ?></span>
                                <div class="info-value"><?= htmlspecialchars($value) ?></div>
                            </div>
                        <?php endforeach; ?>

                    </div>
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex gap-3">
                <a href="editar.php?vei_codigo=<?= $veiculo['vei_codigo'] ?>" class="btn btn-primary action-btn">
                    <i class="bi bi-pencil-square me-2"></i> Editar
                </a>

                <form action="../../controllers/veiculoController.php" method="POST"
                    onsubmit="return confirm('Deseja realmente excluir este veículo?');">
                    <input type="hidden" name="acao" value="excluir">
                    <input type="hidden" name="vei_codigo" value="<?= $veiculo['vei_codigo'] ?>">
                    <button type="submit" class="btn btn-danger action-btn">
                        <i class="bi bi-trash me-2"></i> Excluir
                    </button>
                </form>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>