<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class UsuarioModel
{
    private $pdo;

    public $usu_codigo;
    public $usu_nome;
    public $usu_email;
    public $usu_senha;
    public $usu_created_at;
    public $usu_updated_at;
    public $emp_codigo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;

        $this->usu_codigo = 0;
        $this->usu_nome = '';
        $this->usu_email = '';
        $this->usu_senha = '';
        $this->usu_created_at = '';
        $this->usu_updated_at = '';
        $this->emp_codigo = $_SESSION['emp_codigo'] ?? 0;
    }

    public function getAllUsuarios()
    {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE emp_codigo = ?");
        $stmt->execute([$this->emp_codigo]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUsuarioById($usu_codigo)
    {
        $stmt = $this->pdo->prepare("SELECT u.*, e.emp_nome, e.emp_logo
FROM usuarios u
LEFT JOIN empresas e ON e.emp_codigo = u.emp_codigo
WHERE u.usu_codigo = ?
LIMIT 1

    ");
        $stmt->execute([$usu_codigo]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function addUsuario()
    {
        $stmt = $this->pdo->prepare("SELECT usu_email FROM usuarios WHERE usu_email = ? LIMIT 1");
        $stmt->execute([$this->usu_email]);

        if ($stmt->rowCount() > 0) {
            return [
                'success' => false,
                'message' => 'E-mail já está em uso.'
            ];
        }

        $hash = password_hash($this->usu_senha, PASSWORD_DEFAULT);

        $stmt = $this->pdo->prepare("
        INSERT INTO usuarios 
            (usu_nome, usu_email, usu_senha, usu_created_at, usu_updated_at, emp_codigo)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

        $stmt->execute([
            $this->usu_nome,
            $this->usu_email,
            $hash,
            $this->usu_created_at,
            $this->usu_updated_at,
            $_SESSION['emp_codigo'] ?? 0
        ]);

        return [
            'success' => true,
            'id' => $this->pdo->lastInsertId()
        ];
    }

    public function updateUsuario()
    {
        if (empty($this->usu_senha)) {

            $stmt = $this->pdo->prepare("SELECT usu_senha FROM usuarios WHERE usu_codigo = ?");
            $stmt->execute([$this->usu_codigo]);
            $senhaAtual = $stmt->fetchColumn();

            $hash = $senhaAtual; 
        } else {
            $hash = password_hash($this->usu_senha, PASSWORD_DEFAULT);
        }

        $stmt = $this->pdo->prepare("
        UPDATE usuarios
        SET usu_nome = ?, usu_email = ?, usu_senha = ?, usu_updated_at = ?
        WHERE usu_codigo = ?
    ");

        return $stmt->execute([
            $this->usu_nome,
            $this->usu_email,
            $hash,
            $this->usu_updated_at,
            $this->usu_codigo
        ]);
    }


    public function deleteUsuario()
    {
        $stmt = $this->pdo->prepare("DELETE FROM usuarios WHERE usu_codigo = ?");
        return $stmt->execute([$this->usu_codigo]);
    }
    public function login($email, $senha)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE usu_email = ? LIMIT 1");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($senha, $usuario['usu_senha'])) {
            return $usuario;
        }

        return false;
    }
}
