<?php

require __DIR__ . '/../models/usuarioModel.php';


class UsuarioController
{
    private $usuario;

    public function __construct()
    {
        require __DIR__ . '/../bd/conexao.php';


        $this->usuario = new UsuarioModel($pdo);
    }

    public function index()
    {
        $usuarios = $this->usuario->getAllUsuarios();
        include './views/usuarios/usuarios.php';
    }
    public function listar()
    {
        return $this->usuario->getAllUsuarios();
    }


    public function getUsuarioById($usu_codigo)
    {
        return $this->usuario->getUsuarioById($usu_codigo);
    }

    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $this->usuario->usu_nome = $_POST['usu_nome'];
            $this->usuario->usu_email = $_POST['usu_email'];
            $this->usuario->usu_senha = $_POST['usu_senha'];
            $this->usuario->usu_created_at = date('Y-m-d H:i:s');
            $this->usuario->usu_updated_at = date('Y-m-d H:i:s');

            $result = $this->usuario->addUsuario();

            if (!$result['success']) {
                echo "<script>alert('" . $result['message'] . "'); window.history.back();</script>";
                exit;
            }

            echo "<script>alert('Funcionário cadastrado com sucesso!'); window.location='../views/usuarios/index.php';</script>";
            exit;
        }
    }

    public function edit()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $this->usuario->usu_codigo = $_POST['usu_codigo'];
            $this->usuario->usu_nome = $_POST['usu_nome'];
            $this->usuario->usu_email = $_POST['usu_email'];
            $this->usuario->usu_senha = $_POST['usu_senha'];
            $this->usuario->usu_updated_at = date('Y-m-d H:i:s');

            if ($this->usuario->updateUsuario()) {
                header("Location: ../views/usuarios/index.php");
                exit;
            } else {
                echo "Erro ao editar usuário";
            }
        }
    }

    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $this->usuario->usu_codigo = $_POST['usu_codigo'];

            if ($this->usuario->deleteUsuario()) {
                header("Location: ../views/usuarios/index.php");
                exit;
            } else {
                echo "Erro ao excluir o usuário.";
            }
        }
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $email = $_POST['usu_email'] ?? '';
            $senha = $_POST['usu_senha'] ?? '';

            $usuario = $this->usuario->login($email, $senha);

            if ($usuario) {

                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }

                $_SESSION['logado'] = true;
                $_SESSION['usuario'] = true;
                $_SESSION['usu_codigo'] = $usuario['usu_codigo'];
                $_SESSION['usu_nome'] = $usuario['usu_nome'];
                $_SESSION['emp_codigo'] = $usuario['emp_codigo'];

                header("Location: ../views/empresas/index.php");
                exit;
            } else {
                echo "Email ou senha inválidos";
                echo $email;
                echo $senha;
            }
        }
    }
}




if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $controller = new UsuarioController();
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

        case 'login':
            $controller->login();
            break;

        case 'pegarPorId':
            $controller->getUsuarioById($_POST['usu_codigo']);
            break;

        default:
            echo "Ação inválida.";
            break;
    }
}
