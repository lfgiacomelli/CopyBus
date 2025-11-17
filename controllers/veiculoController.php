<?php

require __DIR__ . '/../models/veiculoModel.php';

class VeiculoController
{
    private $veiculo;

    public function __construct()
    {
        require __DIR__ . '/../bd/conexao.php';
        $this->veiculo = new VeiculoModel($pdo);
    }

    public function index()
    {
        $emp_codigo = $_SESSION['emp_codigo'];

        $veiculos = $this->veiculo->getAllVeiculos($emp_codigo);

        include __DIR__ . '/../views/veiculos/index.php';
    }

    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $this->veiculo->vei_modelo = $_POST['vei_modelo'];
            $this->veiculo->vei_ano = $_POST['vei_ano'];
            $this->veiculo->vei_prefixo = $_POST['vei_prefixo'];
            $this->veiculo->vei_placa = $_POST['vei_placa'];
            $this->veiculo->vei_status = $_POST['vei_status'];
            $this->veiculo->vei_odometro = $_POST['vei_odometro'];
            $this->veiculo->vei_created_at = date('Y-m-d H:i:s');
            $this->veiculo->vei_updated_at = date('Y-m-d H:i:s');
            $this->veiculo->fro_codigo = $_POST['fro_codigo'];

            $urlFoto = $this->uploadFotoSupabase($_FILES['vei_imagem']);
            if ($urlFoto) {
                $this->veiculo->vei_imagem = $urlFoto;
            }

            if ($this->veiculo->addVeiculo()) {
                header("Location: ../views/veiculos/index.php");
                exit;
            }

            echo "Erro ao adicionar veículo";
        }
    }

    public function listar()
    {
        $emp_codigo = $_SESSION['emp_codigo'];
        return $this->veiculo->getAllVeiculos($emp_codigo);
    }

    public function edit($vei_imagemFile)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $this->veiculo->vei_codigo = $_POST['vei_codigo'];
            $this->veiculo->vei_modelo = $_POST['vei_modelo'];
            $this->veiculo->vei_ano = $_POST['vei_ano'];
            $this->veiculo->vei_prefixo = $_POST['vei_prefixo'];
            $this->veiculo->vei_placa = $_POST['vei_placa'];
            $this->veiculo->vei_status = $_POST['vei_status'];
            $this->veiculo->vei_odometro = $_POST['vei_odometro'];
            $this->veiculo->vei_updated_at = date('Y-m-d H:i:s');
            $this->veiculo->fro_codigo = $_POST['fro_codigo'];

            if (!empty($vei_imagemFile['tmp_name'])) {
                $urlFoto = $this->uploadFotoSupabase($vei_imagemFile);
                if ($urlFoto) {
                    $this->veiculo->vei_imagem = $urlFoto;
                }
            } else {
                $this->veiculo->vei_imagem = $_POST['vei_imagem_atual'] ?? '';
            }

            if ($this->veiculo->updateVeiculo()) {
                header("Location: ../views/veiculos/veiculo.php?vei_codigo=" . $_POST['vei_codigo']);
                exit;
            }

            echo "Erro ao atualizar veículo";
        }
    }


    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $this->veiculo->vei_codigo = $_POST['vei_codigo'];

            if ($this->veiculo->deleteVeiculo()) {
                header("Location: ../views/veiculos/index.php");
                exit;
            }

            echo "Erro ao excluir o veículo.";
        }
    }


    public function getVeiculoById($vei_codigo)
    {
        return $this->veiculo->getVeiculoById($vei_codigo);
    }
    private function uploadFotoSupabase($file)
    {
        if (empty($file['tmp_name'])) {
            return null;
        }

        $nomeArquivo = uniqid() . "-" . basename($file['name']);
        $conteudo = file_get_contents($file['tmp_name']);

        $SUPABASE_URL = "https://mvhiehhyevrrnkylgmuv.supabase.co";
        $BUCKET = "veiculo";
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

    public function addKilometragemAction()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return false;
        }

        $vei_codigo = isset($_POST['vei_codigo']) ? (int) $_POST['vei_codigo'] : 0;
        $km = isset($_POST['km']) ? (int) $_POST['km'] : 0;

        if ($vei_codigo <= 0 || $km <= 0) {
            header("Location: ../views/veiculos/index.php?erro=parametros_invalidos");
            exit;
        }

        if ($this->veiculo->addKilometragem($vei_codigo, $km)) {
            header("Location: ../views/veiculos/index.php?sucesso=km_adicionado");
            exit;
        } else {
            header("Location: ../views/veiculos/index.php?erro=erro_ao_adicionar_km");
            exit;
        }
    }
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $controller = new VeiculoController();
    $acao = $_POST['acao'] ?? '';

    switch ($acao) {
        case 'incluir':
            $controller->add();
            break;

        case 'editar':
            $controller->edit($_FILES['vei_imagem']);
            break;

        case 'excluir':
            $controller->delete();
            break;
        case 'addKilometragem':
            $controller->addKilometragemAction();
        default:
            echo "Ação inválida.";
    }
}
