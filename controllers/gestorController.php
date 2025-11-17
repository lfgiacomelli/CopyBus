<?php

require __DIR__ . '/../models/gestorModel.php';


class GestorController
{
    private $gestor;

    public function __construct()
    {
        require __DIR__ . '/../bd/conexao.php';
        $this->gestor = new GestorModel($pdo);
    }

    public function showGestores()
    {
        return $this->gestor->getAllGestores();
    }

    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $this->gestor->ges_nome = $_POST['ges_nome'];
            $this->gestor->ges_email = $_POST['ges_email'];
            $this->gestor->ges_senha = $_POST['ges_senha'];
            $this->gestor->ges_created_at = date('Y-m-d H:i:s');
            $this->gestor->ges_updated_at = date('Y-m-d H:i:s');

            $result = $this->gestor->addGestor();

            if ($result['success']) {
                echo "<script>
                alert('Gestor cadastrado com sucesso!');
                window.location.href='index.php';
            </script>";
            } else {
                echo "<script>
                alert('Erro: " . $result['message'] . "');
                window.history.back();
            </script>";
            }
        }
    }


    public function edit()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->gestor->ges_codigo = $_POST['ges_codigo'];
            $this->gestor->ges_nome = $_POST['ges_nome'];
            $this->gestor->ges_email = $_POST['ges_email'];
            $this->gestor->ges_status = $_POST['ges_status'];
            $this->gestor->ges_senha = password_hash($_POST['ges_senha'], PASSWORD_BCRYPT);
            $this->gestor->ges_updated_at = date('Y-m-d H:i:s');

            if ($this->gestor->updateGestor()) {
                header('Location: ../views/gestor/index.php');
            } else {
                echo "Erro ao atualizar gestor.";
            }
        }
    }

    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->gestor->ges_codigo = $_POST['ges_codigo'];

            if ($this->gestor->deleteGestor()) {
                header('Location: ../views/gestor/index.php');
            } else {
                echo "Erro ao excluir gestor.";
            }
        }
    }
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $email = $_POST['ges_email'] ?? '';
            $senha = $_POST['ges_senha'] ?? '';

            $usuario = $this->gestor->login($email, $senha);

            if ($usuario) {
                session_start();
                $_SESSION['logado'] = true;
                $_SESSION['gestor'] = true;
                $_SESSION['ges_codigo'] = $usuario['ges_codigo'];
                $_SESSION['ges_nome'] = $usuario['ges_nome'];

                header("Location: ../views/gestor/index.php");
                exit;
            } else {
                echo "Email ou senha inválidos";
                echo $senha;
                echo $email;
            }
        }
    }
    public function getGestorById($ges_codigo)
    {
        return $this->gestor->getGestorById($ges_codigo);
    }

    # FUNÇÕES PARA EMPRESA (GESTOR)

    public function addEmpresaForGestor($emp_nome, $emp_cnpj, $emp_telefone, $emp_endereco, $emp_logoFile, $emp_email)
    {
        $this->gestor->emp_nome = $emp_nome;
        $this->gestor->emp_cnpj = $emp_cnpj;
        $this->gestor->emp_telefone = $emp_telefone;
        $this->gestor->emp_endereco = $emp_endereco;
        $this->gestor->emp_email = $emp_email;
        $this->gestor->emp_created_at = date('Y-m-d H:i:s');
        $this->gestor->emp_updated_at = date('Y-m-d H:i:s');

        $urlFoto = $this->uploadFotoSupabase($emp_logoFile);
        if ($urlFoto) {
            $this->gestor->emp_logo = $urlFoto;
        } else {
            $this->gestor->emp_logo = '';
        }

        if ($this->gestor->addEmpresa()) {
            header("Location: ../views/gestor/empresas.php");
            exit;
        }

        echo "Erro ao adicionar empresa";
    }


    public function showEmpresas()
    {
        return $this->gestor->getAllEmpresas();
    }

    public function verificaSeTemFuncionario($emp_codigo)
    {
        return $this->gestor->verificaSeTemFuncionario($emp_codigo);
    }
    public function deleteEmpresa()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->gestor->emp_codigo = $_POST['emp_codigo'];

            if ($this->gestor->deleteEmpresa()) {
                header('Location: ../views/gestor/empresas.php');
            } else {
                echo "Erro ao excluir empresa.";
            }
        }
    }
    public function getEmpresaByCodigo($emp_codigo)
    {
        return $this->gestor->getEmpresaById($emp_codigo);
    }

    public function updateEmpresa($emp_logoFile)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!isset($_POST['emp_codigo'])) {
                echo "Código da empresa não enviado.";
                return;
            }

            $this->gestor->emp_codigo = $_POST['emp_codigo'];
            $this->gestor->emp_nome = $_POST['emp_nome'];
            $this->gestor->emp_cnpj = $_POST['emp_cnpj'];
            $this->gestor->emp_telefone = $_POST['emp_telefone'];
            $this->gestor->emp_endereco = $_POST['emp_endereco'];
            $this->gestor->emp_email = $_POST['emp_email'];
            $this->gestor->emp_updated_at = date('Y-m-d H:i:s');
            if (!empty($emp_logoFile['tmp_name'])) {
                $urlFoto = $this->uploadFotoSupabase($emp_logoFile);
                if ($urlFoto) {
                    $this->gestor->emp_logo = $urlFoto;
                }
            } else {
                $this->gestor->emp_logo = $_POST['emp_logo_atual'] ?? '';
            }

            if ($this->gestor->updateEmpresa()) {
                header("Location: ../views/gestor/empresas.php");
                exit;
            }
        }
    }


    private function uploadFotoSupabase($file)
    {
        if (empty($file['tmp_name'])) {
            return null;
        }

        $nomeArquivo = uniqid() . "-" . basename($file['name']);
        $conteudo = file_get_contents($file['tmp_name']);

        $SUPABASE_URL = "https://mvhiehhyevrrnkylgmuv.supabase.co";
        $BUCKET = "empresas";
        $APIKEY = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im12aGllaGh5ZXZycm5reWxnbXV2Iiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjMyNjU4MTUsImV4cCI6MjA3ODg0MTgxNX0.yGwKJwz6aY0upUNjAcBPYXGcHS-SoaOOhDHAtL-9joI";

        $url = "$SUPABASE_URL/storage/v1/object/$BUCKET/$nomeArquivo";

        $ch = curl_init($url);

        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/octet-stream",
            "Authorization: Bearer $APIKEY",
            "apikey: $APIKEY"
        ]);

        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $conteudo);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        curl_exec($ch);
        $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($http === 200) {
            return "$SUPABASE_URL/storage/v1/object/public/$BUCKET/$nomeArquivo";
        }

        return null;
    }
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $controller = new GestorController();

    if ($_POST['acao'] == 'incluir') {

        $controller->add();
    } else if ($_POST['acao'] == 'login') {
        $controller->login();
    } else if ($_POST['acao'] == 'editar') {

        $controller->edit();
    } else if ($_POST['acao'] == 'excluir') {

        $controller->delete();
    } else if ($_POST['acao'] == 'pegarPorId') {

        $controller->getGestorById($_POST['ges_codigo']);
    } else if ($_POST['acao'] == 'incluir_empresa') {

        $controller->addEmpresaForGestor($_POST['emp_nome'], $_POST['emp_cnpj'], $_POST['emp_telefone'], $_POST['emp_endereco'], $_FILES['emp_logo'], $_POST['emp_email']);
    } else if ($_POST['acao'] == 'editar_empresa') {
        $controller->updateEmpresa($_FILES['emp_logo']);
    } else if ($_POST['acao'] == 'excluir_empresa') {

        $controller->deleteEmpresa();
    }
}
