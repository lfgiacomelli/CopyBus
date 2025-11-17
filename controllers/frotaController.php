<?php

require __DIR__ . '/../models/frotaModel.php';

class FrotaController
{
    private $pdo;
    private $frota;

    public function __construct()
    {
        require __DIR__ . '/../bd/conexao.php';
        $this->pdo = $pdo;                   // <<< CORRIGIDO
        $this->frota = new FrotaModel($pdo);
    }

    // LISTAR TODAS AS FROTAS DA EMPRESA
    public function showFrotas()
    {
        return $this->frota->getAllFrotas($_SESSION['emp_codigo']);
    }

    // ADICIONAR NOVA FROTA
    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $this->frota->fro_nome = $_POST['fro_nome'];
            $this->frota->fro_descricao = $_POST['fro_descricao'];
            $this->frota->fro_created_at = date('Y-m-d H:i:s');
            $this->frota->fro_updated_at = date('Y-m-d H:i:s');
            $this->frota->emp_codigo = $_POST['emp_codigo'];

            if ($this->frota->addFrota()) {
                header('Location: ../views/frotas/index.php');
                exit;
            }

            echo "Erro ao adicionar frota.";
        }
    }

    // EDITAR FROTA
    public function edit()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $this->frota->fro_codigo = $_POST['fro_codigo'];
            $this->frota->fro_nome = $_POST['fro_nome'];
            $this->frota->fro_descricao = $_POST['fro_descricao'];
            $this->frota->fro_updated_at = date('Y-m-d H:i:s');

            if ($this->frota->updateFrota()) {
                header('Location: ../views/frotas/index.php');
                exit;
            }

            echo "Erro ao atualizar frota.";
        }
    }

    // DELETAR FROTA
    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $this->frota->fro_codigo = $_POST['fro_codigo'];

            if ($this->frota->deleteFrota()) {
                header('Location: ../views/frotas/index.php');
                exit;
            }

            echo "Erro ao deletar frota.";
        }
    }

    public function getFrota($fro_codigo)
    {
        return $this->frota->getFrotaById($fro_codigo);
    }

    public function count($fro_codigo){
        return $this->frota->countInFrota($fro_codigo);
    }
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $controller = new FrotaController();

    switch ($_POST['acao']) {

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
            $controller->getFrota($fro_codigo);
            break;

        default:
            echo "Ação inválida.";
    }
}
