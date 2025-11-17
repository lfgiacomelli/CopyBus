<?php
require_once __DIR__ . '/../../middleware/auth_gestor.php';

$nome_display = $_SESSION['ges_nome'] ?? 'Gestor de Frota';


$base_assets = '../../assets/images/';
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gestão de Frota</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" xintegrity="sha512-SnH5WK+bZxgPHs44uWIX+LLMDJz9a9LLz5e1kKq4tG5n4p9L5a8+5N0J9I5z6t5+9j2+wP6a5g==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        .header-jumbo {
            background: linear-gradient(135deg, #0056b3 0%, #007bff 100%);
            color: white;
            border-radius: 1rem !important;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s ease-in-out;
        }

        .card-action {
            transition: all 0.3s ease;
            cursor: pointer;
            border: 1px solid #e0e0e0;
            border-radius: 0.75rem;
            text-decoration: none;
            color: #343a40;
        }

        .card-action:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            border-color: #007bff;
        }

        .card-title {
            font-weight: 600;
        }

        .icon-lg {
            font-size: 2.5rem;
            color: #007bff;
            margin-bottom: 0.5rem;
        }

        @media (min-width: 768px) {
            .header-jumbo img {
                max-width: 250px;
                margin-top: 0;
            }
        }
    </style>
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="../painel/index.php">
                <img src="../../assets/images/copybus.png" alt="Logo CopyBus" height="35" class="me-3">
                <h4 class="text-dark mb-0 fw-bold d-none d-sm-inline">Gestor <span class="text-primary">CopyBus</span></h4>
            </a>
        </div>
    </nav>

    <main class="container-lg mt-5">

        <header class="header-jumbo p-4 p-md-5 mb-5 shadow-sm rounded-3">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                <div>
                    <h1 class="display-5 fw-bold mb-1 text-white">Bem-vindo(a), <?= $nome_display; ?>!</h1>
                    <p class="fs-4 text-white-50">Gerencie as empresas presentes no CopyBus!</p>
                </div>
                <img src="../../assets/images/copybus_2.png" alt="asset copybus" width="250px">
            </div>
        </header>

        <h2 class="mb-4 text-secondary">Gerenciamento de módulos</h2>

        <div class="row g-4 mb-5">

            <div class="col-6 col-md-6">
                <a href="empresas.php" class="card-action card text-center p-4 h-100">
                    <div class="card-body">
                        <i class="fas fa-building icon-lg"></i>
                        <h5 class="card-title mt-2">Ver Empresas</h5>
                        <p class="card-text text-muted small">Visualize e edite todas as empresas cadastradas.</p>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-6">
                <a href="adicionar_empresa.php" class="card-action card text-center p-4 h-100">
                    <div class="card-body">
                        <i class="fas fa-plus-circle icon-lg text-success"></i>
                        <h5 class="card-title mt-2">Adicionar Empresa</h5>
                        <p class="card-text text-muted small">Cadastre uma nova empresa de transporte à plataforma.</p>
                    </div>
                </a>
            </div>

        </div>

        <div class="row g-4 mb-5">

            <div class="col-4">
                <a href="gestores.php" class="card-action card text-center p-4 h-100">
                    <div class="card-body">
                        <i class="fas fa-users icon-lg"></i>
                        <h5 class="card-title mt-2">Ver Gestores</h5>
                        <p class="card-text text-muted small">Gerencie a lista de gestores e seus acessos.</p>
                    </div>
                </a>
            </div>

            <div class="col-4">
                <a href="adicionar.php" class="card-action card text-center p-4 h-100">
                    <div class="card-body">
                        <i class="fas fa-user-plus icon-lg text-primary"></i>
                        <h5 class="card-title mt-2">Adicionar Gestor</h5>
                        <p class="card-text text-muted small">Crie uma nova conta de gestor de sistema.</p>
                    </div>
                </a>
            </div>

            <div class="col-4">
                <a href="logout.php" class="card-action card text-center p-4 h-100">
                    <div class="card-body">
                        <i class="fas fa-sign-out icon-lg text-danger"></i>
                        <h5 class="card-title mt-2">Sair da conta</h5>
                        <p class="card-text text-muted small">Sentiremos sua falta, até logo!</p>
                    </div>
                </a>
            </div>

        </div>


    </main>

    <footer class="footer bg-white mt-auto py-3 border-top">
        <div class="container-lg text-center">
            <span class="text-muted">© <?= date("Y"); ?> Gestão de Frota. Todos os direitos reservados.</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>

</html>