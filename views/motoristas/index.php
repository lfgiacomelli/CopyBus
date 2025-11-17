<?php
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../controllers/motoristaController.php';

$controller = new MotoristaController();
$motoristas = $controller->showMotoristas(); 
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar motoristas | CopyBus - Funcionário</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #007bff;
            /* Azul primário */
            --secondary-color: #6c757d;
            /* Cinza secundário */
            --light-bg: #f8f9fa;
            /* Fundo leve */
            --card-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-bg);
        }

        .navbar-brand img {
            filter: drop-shadow(0 2px 2px rgba(0, 0, 0, 0.1));
        }

        .navbar {
            border-bottom: 1px solid #e9ecef;
        }

        .main-header {
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 1rem;
            margin-bottom: 2rem;
        }

        .table-card {
            border-radius: 0.75rem;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            /* Garante que a borda do card envolva a tabela */
        }

        .table-responsive {
            border: none !important;
        }

        .table th {
            font-weight: 600;
            color: var(--secondary-color);
            text-transform: uppercase;
            font-size: 0.85rem;
            border-bottom: 2px solid #e9ecef;
            background-color: #f1f3f5;
            /* Fundo para o cabeçalho da tabela */
        }

        .table-hover tbody tr:hover {
            background-color: #f0f8ff;
            /* Efeito hover mais suave */
            cursor: default;
        }

        .action-icon-btn {
            border-radius: 0.5rem;
            padding: 0.35rem 0.5rem;
            font-size: 1rem;
            transition: all 0.2s ease-in-out;
        }

        .action-icon-btn:hover {
            transform: translateY(-1px);
        }

        .text-id {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--primary-color);
        }

        .empty-state {
            color: var(--secondary-color);
            background-color: #fcfcfc;
            border-radius: 0.5rem;
        }

        /* Melhoria para botões de ação */
        .btn-outline-secondary:hover {
            color: #fff;
            background-color: var(--secondary-color);
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="../../assets/images/copybus.png" alt="Logo CopyBus" height="35" class="me-3">
                <h4 class="text-dark mb-0 fw-bold d-none d-sm-inline">Funcionário <span class="text-primary">CopyBus</span></h4>
            </a>
            <a href="index.php" class="btn btn-outline-secondary d-flex align-items-center ms-auto">
                <i class="bi bi-arrow-left me-2"></i> Voltar ao Painel
            </a>
        </div>
    </nav>

    <div class="main-content container py-5">

        <header class="main-header d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fw-bold text-dark mb-1">Gerenciamento de <span class="text-primary">Motoristas</span></h1>
                <p class="text-muted fs-6">Visão geral e gestão essencial dos funcionários</p>
            </div>
            <a href="adicionar.php" class="btn btn-primary btn-lg shadow-lg" title="Cadastrar novo veículo">
                <i class="bi bi-building-add me-2"></i> Adicionar Motorista
            </a>
        </header>

        <div class="card table-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col" class="ps-4 py-3">CÓDIGO</th>
                                <th scope="col" class="py-3">Nome</th>
                                <th scope="col" class="py-3">CPF</th>
                                <th scope="col" class="py-3">Email</th>
                                <th scope="col" class="py-3">Status</th>
                                <th scope="col" class="py-3">CNH</th>
                                <th scope="col" class="py-3 text-center pe-4">AÇÕES</th>
                            </tr>

                            
                        </thead>
                        <tbody>
                            <?php if (!empty($motoristas)): ?>
                                <?php foreach ($motoristas as $motorista): ?>
                                    <tr>
                                        <td class="ps-4"><span class="text-id">#<?= htmlspecialchars($motorista['mot_codigo']) ?></span></td>
                                        <td class="fw-medium"><?= htmlspecialchars(ucfirst($motorista['mot_nome'])) ?></td>
                                        <td><?= htmlspecialchars($motorista['mot_cpf']) ?></td>
                                        <td><?= htmlspecialchars($motorista['mot_email']) ?></td>
                                        <td><?= htmlspecialchars(ucfirst($motorista['mot_status'])) ?></td>
                                        <td><?= htmlspecialchars(ucfirst($motorista['mot_cnh'])) ?></td>
                                        <td class="text-center pe-4">
                                        <a href="motorista.php?mot_codigo=<?= $motorista['mot_codigo']; ?>" class="btn btn-sm btn-outline-secondary action-icon-btn me-2">
                                            <i class="bi bi-info-circle-fill"></i>
                                        </a>    
                                        <a href="editar.php?mot_codigo=<?= urlencode($motorista['mot_codigo']) ?>" class="btn btn-sm btn-outline-secondary action-icon-btn me-2" title="Editar Informações da motorista">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <form action="../../controllers/motoristaController.php" method="POST" class="d-inline" onsubmit="return confirm('ATENÇÃO: Tem certeza que deseja excluir a motorista <?= htmlspecialchars($motorista['mot_nome']) ?> (Cód: #<?= htmlspecialchars($motorista['mot_codigo']) ?>)? Esta ação é irreversível.');">
                                                <input type="hidden" name="acao" value="excluir">
                                                <input type="hidden" name="mot_codigo" value="<?= $motorista['mot_codigo'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger action-icon-btn" title="Excluir motorista">
                                                    <i class="bi bi-trash-fill"></i>
                                                </button>
                                            </form>

                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5 empty-state">
                                        <i class="bi bi-exclamation-octagon-fill text-primary me-2 fs-5"></i>
                                        <p class="mb-0 fw-medium">Nenhum motorista cadastrado no momento.</p>
                                        <small class="text-muted">Clique em "Adicionar motorista" para começar.</small>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>