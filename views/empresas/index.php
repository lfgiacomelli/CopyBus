<?php
require_once __DIR__ . '/../../middleware/auth.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$nome_display = isset($_SESSION['usu_nome']) ? explode(' ', trim($_SESSION['usu_nome']))[0] : 'Gestor(a)';
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel | CopyBus - Gestão de Frota</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../../css/style-dashboard.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="../../assets/images/copybus.png" alt="Logo CopyBus" height="30" class="me-2">
                <h4 class="text-primary mb-0 fw-bold d-none d-sm-inline">CopyBus</h4>
            </a>
            <a href="../usuarios/logout.php" class="btn btn-outline-primary ms-auto">
                <i class="bi bi-box-arrow-left me-2"></i> Sair
            </a>
        </div>
    </nav>

    <div class="main-content container py-5">

        <header class="header-jumbo p-4 p-md-5 mb-5 shadow-sm rounded-3">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                <div>
                    <h1 class="display-5 fw-bold mb-1 text-white">Bem-vindo(a), <?= $nome_display; ?>!</h1>
                    <p class="fs-4 text-white-50">Gerencie sua frota com inteligência e controle total.</p>
                </div>
                <img src="../../assets/images/copybus_2.png" alt="asset copybus" width="250px">
            </div>
        </header>

        <h3 class="h4 mb-4 fw-bold">Gerenciamento de Módulos</h3>

        <section class="quick-access mb-5">
            <div class="row g-4">

                <div class="col-md-4">
                    <a href="../frotas/index.php" class="card access-card text-decoration-none shadow-sm h-100">
                        <div class="card-body d-flex align-items-center">
                            <i class="bi bi-diagram-3-fill icon-lg text-primary me-4"></i>
                            <div>
                                <h5 class="card-title mb-1 fw-bold">Frotas</h5>
                                <p class="card-text text-muted mb-0">Visão macro e organização de grupos.</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="../veiculos/index.php" class="card access-card text-decoration-none shadow-sm h-100">
                        <div class="card-body d-flex align-items-center">
                            <i class="bi bi-truck icon-lg text-primary me-4"></i>
                            <div>
                                <h5 class="card-title mb-1 fw-bold">Veículos</h5>
                                <p class="card-text text-muted mb-0">Controle de registros, status e documentação.</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="../motoristas/index.php" class="card access-card text-decoration-none shadow-sm h-100">
                        <div class="card-body d-flex align-items-center">
                            <i class="bi bi-person-badge-fill icon-lg text-primary me-4"></i>
                            <div>
                                <h5 class="card-title mb-1 fw-bold">Motoristas</h5>
                                <p class="card-text text-muted mb-0">Gestão de perfis, CNH e histórico.</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="row g-4 mt-1">
                <div class="col-md-6">
                    <a href="../usuarios/index.php" class="card access-card text-decoration-none shadow-sm h-100">
                        <div class="card-body d-flex align-items-center">
                            <i class="bi bi-people-fill icon-lg text-primary me-4"></i>
                            <div>
                                <h5 class="card-title mb-1 fw-bold">Funcionários</h5>
                                <p class="card-text text-muted mb-0">Administração de usuários e permissões.</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="atualizar.php?emp_codigo=<?= $_SESSION['emp_codigo'] ?>" class="card access-card text-decoration-none shadow-sm h-100">
                        <div class="card-body d-flex align-items-center">
                            <i class="bi bi-gear-fill icon-lg text-primary me-4"></i>
                            <div>
                                <h5 class="card-title mb-1 fw-bold">Empresa</h5>
                                <p class="card-text text-muted mb-0">Ajuste informações da empresa.</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        <hr class="my-5">

        <h3 class="h4 mb-4 fw-bold text-center text-primary">Por que CopyBus? Nossos Diferenciais</h3>

        <section class="diferenciais mb-5">
            <div class="row g-4">

                <div class="col-md-4">
                    <div class="card card-diferencial bg-primary text-white shadow-lg h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-graph-up-arrow icon-xl mb-3"></i>
                            <h5 class="card-title fw-bold">Eficiência Operacional</h5>
                            <p class="card-text">Reduza custos com manutenção preventiva e otimização de rotas em tempo real.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card card-diferencial bg-warning text-dark shadow-lg h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-shield-fill-check icon-xl mb-3"></i>
                            <h5 class="card-title fw-bold">Segurança e Conformidade</h5>
                            <p class="card-text">Garanta que todos os veículos e motoristas estejam em dia com a legislação vigente.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card card-diferencial bg-primary text-white shadow-lg h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-lightbulb-fill icon-xl mb-3"></i>
                            <h5 class="card-title fw-bold">Decisões Inteligentes</h5>
                            <p class="card-text">Use relatórios avançados e dados históricos para planejar o futuro da sua frota.</p>
                        </div>
                    </div>
                </div>

            </div>
        </section>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.body.classList.add("loaded");
        });
    </script>
</body>

</html>