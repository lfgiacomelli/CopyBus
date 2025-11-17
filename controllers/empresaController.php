<?php

require_once __DIR__ . '/../models/empresaModel.php';

class EmpresaController
{
    private $empresa;

    public function __construct()
    {

        require_once __DIR__ . '/../bd/conexao.php';
        $this->empresa = new EmpresaModel($pdo);
    }

    public function index($emp_codigo)
    {
        $empresa = $this->empresa->getEmpresaById($emp_codigo);
        include '../views/empresas/index.php';
    }

    public function getEmpresa($emp_codigo)
    {
        return $this->empresa->getEmpresaById($emp_codigo);
    }


    public function updateEmpresa($emp_logoFile)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!isset($_POST['emp_codigo'])) {
                echo "Código da empresa não enviado.";
                return;
            }

            $this->empresa->emp_codigo = $_POST['emp_codigo'];
            $this->empresa->emp_nome = $_POST['emp_nome'];
            $this->empresa->emp_cnpj = $_POST['emp_cnpj'];
            $this->empresa->emp_telefone = $_POST['emp_telefone'];
            $this->empresa->emp_endereco = $_POST['emp_endereco'];
            $this->empresa->emp_email = $_POST['emp_email'];
            $this->empresa->emp_updated_at = date('Y-m-d H:i:s');
            if (!empty($emp_logoFile['tmp_name'])) {
                $urlFoto = $this->uploadFotoSupabase($emp_logoFile);
                if ($urlFoto) {
                    $this->empresa->emp_logo = $urlFoto;
                }
            } else {
                $this->empresa->emp_logo = $_POST['emp_logo_atual'] ?? '';
            }

            if ($this->empresa->updateEmpresa()) {
                header("Location: ../views/empresas/index.php");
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

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $controller = new EmpresaController();

    if ($_POST['acao'] == 'editar') {
        $controller->updateEmpresa($_FILES['emp_logo']);
    } else {
        echo "Ação inválida.";
    }
}
