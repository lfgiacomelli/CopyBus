<?php
require __DIR__ . '/../models/motoristaModel.php';

class MotoristaController
{
    private $motorista;

    public function __construct()
    {
        require __DIR__ . '/../bd/conexao.php';

        $this->motorista = new MotoristaModel($pdo);
    }

    public function showMotoristas()
    {
        return $this->motorista->getAllMotoristas();
    }

    public function getMotoristaById($mot_codigo)
    {
        return $this->motorista->getMotoristaById($mot_codigo);
    }

    public function add()
    {
        $this->motorista->mot_nome = $_POST['mot_nome'];
        $this->motorista->mot_cpf = $_POST['mot_cpf'];
        $this->motorista->mot_email = $_POST['mot_email'];
        $this->motorista->mot_cnh = $_POST['mot_cnh'];
        $this->motorista->mot_created_at = date('Y-m-d H:i:s');
        $this->motorista->mot_updated_at = date('Y-m-d H:i:s');

        if ($this->motorista->addMotorista()) {
            header("Location: ../views/motoristas/index.php");
            exit;
        }
        echo "Erro ao adicionar motorista";
    }

    public function edit()
    {
        $this->motorista->mot_codigo = $_POST['mot_codigo'];
        $this->motorista->mot_nome = $_POST['mot_nome'];
        $this->motorista->mot_cpf = $_POST['mot_cpf'];
        $this->motorista->mot_email = $_POST['mot_email'];
        $this->motorista->mot_cnh = $_POST['mot_cnh'];
        $this->motorista->mot_status = $_POST['mot_status'] ?? 'ativo';
        $this->motorista->mot_updated_at = date('Y-m-d H:i:s');

        if ($this->motorista->updateMotorista()) {
            header("Location: ../views/motoristas/index.php");
            exit;
        }
        echo "Erro ao editar motorista";
    }

    public function delete()
    {
        $this->motorista->mot_codigo = $_POST['mot_codigo'];

        if ($this->motorista->deleteMotorista()) {
            header("Location: ../views/motoristas/index.php");
            exit;
        }
        echo "Erro ao excluir motorista";
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $controller = new MotoristaController();
    $acao = $_POST['acao'] ?? '';

    switch ($acao) {
        case 'incluir':
            $controller->add();
            break;

        case 'editar':
            $controller->edit();
            break;

        case 'excluir':
            $controller->delete();
            break;

        case 'pegarPorId':
            echo json_encode($controller->getMotoristaById($_POST['mot_codigo']));
            break;

        default:
            echo "Ação inválida";
            break;
    }
}
