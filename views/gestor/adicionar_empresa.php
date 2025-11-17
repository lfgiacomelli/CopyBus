<?php require_once __DIR__ . '/../../middleware/auth_gestor.php'; ?>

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
        .row > .col-md-4:last-child .border-end-col {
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
            <h1 class="display-6 fw-bold text-primary mb-2">Cadastrar Nova Empresa</h1>
            <p class="text-muted fs-5">Insira os dados cadastrais e de contato para iniciar a gestão da frota.</p>
        </header>

        <div class="row">
            <div class="col-lg-12"> <div class="card-body">

                    <form id="formEmpresa" action="../../controllers/gestorController.php" method="POST" enctype="multipart/form-data">

                        <input type="hidden" name="acao" value="incluir_empresa">

                        <div class="row g-4">
                            
                            <div class="col-md-4 border-end-col pe-md-4">
                                <h4 class="h5 mb-4 fw-bold text-primary-emphasis"><i class="bi bi-person-rolodex me-2"></i> Dados Principais</h4>

                                <div class="mb-3">
                                    <label for="emp_nome" class="form-label fw-medium">Nome da Empresa:</label>
                                    <input type="text" id="emp_nome" name="emp_nome" class="form-control form-control-lg custom-input" required placeholder="Ex: Transportadora Sol Ltda.">
                                </div>

                                <div class="mb-3">
                                    <label for="emp_cnpj" class="form-label fw-medium">CNPJ:</label>
                                    <input type="text" id="emp_cnpj" name="emp_cnpj" maxlength="18" oninput="mascaraCNPJ(this)" class="form-control form-control-lg custom-input" required placeholder="00.000.000/0000-00">
                                </div>

                                <h4 class="h5 mt-5 mb-4 fw-bold text-primary-emphasis"><i class="bi bi-telephone-fill me-2"></i> Contato</h4>

                                <div class="mb-3">
                                    <label for="emp_email" class="form-label fw-medium">E-mail Corporativo:</label>
                                    <input type="email" id="emp_email" name="emp_email" class="form-control form-control-lg custom-input" required placeholder="contato@empresa.com.br">
                                </div>

                                <div class="mb-3">
                                    <label for="emp_telefone" class="form-label fw-medium">Telefone:</label>
                                    <input type="text" id="emp_telefone" name="emp_telefone"
                                        class="form-control form-control-lg custom-input"
                                        oninput="mascaraTelefone(this)"
                                        required placeholder="(XX) XXXXX-XXXX">
                                </div>
                            </div>
                            <div class="col-md-4 border-end-col px-md-4">
                                <h4 class="h5 mb-4 fw-bold text-primary-emphasis"><i class="bi bi-pin-map-fill me-2"></i> Endereço</h4>

                                <div class="mb-3">
                                    <label for="cep" class="form-label fw-medium">CEP:</label>
                                    <input type="text" id="cep" name="cep" maxlength="9" oninput="mascaraCEP(this)" onblur="buscarCEP()" class="form-control form-control-lg custom-input" required placeholder="00000-000">
                                </div>

                                <div class="mb-3">
                                    <label for="logradouro" class="form-label fw-medium">Logradouro:</label>
                                    <input type="text" id="logradouro" name="logradouro" class="form-control custom-input" required>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-7">
                                        <label for="numero" class="form-label fw-medium">Número:</label>
                                        <input type="text" id="numero" name="numero" class="form-control custom-input" required>
                                    </div>
                                    <div class="col-md-5">
                                        <label for="complemento" class="form-label fw-medium">Complemento:</label>
                                        <input type="text" id="complemento" name="complemento" class="form-control custom-input">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="bairro" class="form-label fw-medium">Bairro:</label>
                                    <input type="text" id="bairro" name="bairro" class="form-control custom-input" required>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-8">
                                        <label for="cidade" class="form-label fw-medium">Cidade:</label>
                                        <input type="text" id="cidade" name="cidade" class="form-control custom-input" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="uf" class="form-label fw-medium">UF:</label>
                                        <input type="text" id="uf" name="uf" maxlength="2" class="form-control custom-input" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 ps-md-4">
                                <h4 class="h5 mb-4 fw-bold text-primary-emphasis"><i class="bi bi-image-fill me-2"></i> Mídia e Ações</h4>
                                
                                <div class="mb-5">
                                    <label for="emp_logo" class="form-label fw-medium">Logo da Empresa:</label>
                                    <input type="file" id="emp_logo" name="emp_logo" accept="image/*" class="form-control form-control-lg custom-input">
                                </div>
                                
                                <div class="mt-5 pt-3 border-top text-center action-buttons-col-3">
                                    <button type="submit" class="btn btn-primary btn-lg px-4 mb-2 shadow-sm d-block d-md-inline-block">
                                        <i class="bi bi-building-add me-2"></i> Adicionar Empresa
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
                valor = valor.replace(/(\d{4})(\d)/, "$1-$2");
            } else {
                valor = valor.replace(/^(\d{2})(\d)/g, "($1) $2");
                valor = valor.replace(/(\d{5})(\d)/, "$1-$2");
            }

            campo.value = valor;
        }

        function mascaraCEP(campo) {
            let valor = campo.value.replace(/\D/g, '');
            valor = valor.replace(/^(\d{5})(\d)/, "$1-$2");
            campo.value = valor;
        }

        function buscarCEP() {
            var cep = document.getElementById('cep').value.replace(/\D/g, '');

            if (cep.length === 8) {
                var url = 'https://viacep.com.br/ws/' + cep + '/json/';

                fetch(url)
                    .then(response => response.json())
                    .then(response => {
                        if (!response.erro) {
                            document.getElementById('cidade').value = response.localidade;
                            document.getElementById('logradouro').value = response.logradouro;
                            document.getElementById('bairro').value = response.bairro;
                            document.getElementById('uf').value = response.uf;
                            document.getElementById('complemento').value = response.complemento;
                        } else {
                            alert('CEP não encontrado. Preencha manualmente.');
                        }
                    })
                    .catch(error => {
                        console.error('Erro na busca de CEP:', error);
                        alert('Erro ao buscar o CEP.');
                    });
            }
        }

        document.getElementById('formEmpresa').addEventListener('submit', function(e) {
            const cep = document.getElementById('cep').value.trim();
            const logradouro = document.getElementById('logradouro').value.trim();
            const bairro = document.getElementById('bairro').value.trim();
            const cidade = document.getElementById('cidade').value.trim();
            const uf = document.getElementById('uf').value.trim();
            const numero = document.getElementById('numero').value.trim();
            const complemento = document.getElementById('complemento').value.trim();

            let enderecoCompleto = `${logradouro}, ${numero}`;
            if (complemento) enderecoCompleto += `, ${complemento}`;
            enderecoCompleto += ` - ${bairro}, ${cidade} - ${uf} - CEP: ${cep}`;

            document.getElementById('emp_endereco').value = enderecoCompleto;
        });

        document.addEventListener("DOMContentLoaded", function() {
            document.body.classList.add("loaded");
        });
    </script>
</body>

</html>