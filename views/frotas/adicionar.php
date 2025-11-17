<?php
require_once __DIR__ . '/../../middleware/auth.php'; 

$emp_codigo = $_SESSION['emp_codigo']; 
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Nova Frota | CopyBus</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #007bff;
            --light-bg: #f8f9fa;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-bg);
        }

        .navbar {
            border-bottom: 1px solid #e9ecef;
        }

        .form-container {
            max-width: 650px; 
            margin: 3rem auto;
            background: #ffffff;
            border-radius: 0.75rem;
            box-shadow: 0 0.5rem 2rem rgba(0, 0, 0, 0.08);
            padding: 2.5rem;
        }
        
        .form-control,
        .btn {
            border-radius: 0.5rem;
        }

        .form-label {
            font-weight: 500;
            color: #495057;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-weight: 600;
            transition: transform 0.2s;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
        }

        .page-header {
            margin-bottom: 2rem;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 1rem;
        }

        .page-header h1 {
            font-weight: 600;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="../../assets/images/copybus.png" alt="Logo CopyBus" height="30" class="me-3">
                <h4 class="text-dark mb-0 fw-bold d-none d-sm-inline">Funcionário <span class="text-primary">CopyBus</span></h4>
            </a>
            <a href="index.php" class="btn btn-outline-secondary d-flex align-items-center ms-auto">
                <i class="bi bi-arrow-left me-2"></i> Voltar
            </a>
        </div>
    </nav>

    <div class="container mt-5">

            <header class="page-header">
                <h1 class="text-dark">Cadastrar Nova <span class="text-primary">Frota</span></h1>
                <p class="text-muted fs-6">Defina o nome e a descrição do novo grupo de veículos para sua empresa.</p>
            </header>

            <form action="../../controllers/frotaController.php" method="POST">
                
                <input type="hidden" name="acao" value="incluir">
                <input type="hidden" name="emp_codigo" value="<?= htmlspecialchars($emp_codigo) ?>">

                <div class="mb-4">
                    <label for="fro_nome" class="form-label fw-medium">
                        <i class="bi bi-tag-fill me-1 text-primary"></i> Nome da Frota:
                    </label>
                    <input type="text" id="fro_nome" name="fro_nome" class="form-control form-control-lg" 
                        required placeholder="Ex: Frota Convencional, Rota Expressa, etc." maxlength="100">
                </div>

                <div class="mb-5">
                    <label for="fro_descricao" class="form-label fw-medium">
                        <i class="bi bi-card-text me-1 text-primary"></i> Descrição:
                    </label>
                    <textarea id="fro_descricao" name="fro_descricao" rows="4" class="form-control" 
                        required placeholder="Detalhe o propósito ou características dos veículos desta frota."></textarea>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                        <i class="bi bi-bus-front-fill me-2"></i> Adicionar Frota
                    </button>
                </div>
            </form>

            <div class="mt-4 pt-3 border-top text-center text-muted">
                <small>O código da empresa será associado automaticamente.</small>
            </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>