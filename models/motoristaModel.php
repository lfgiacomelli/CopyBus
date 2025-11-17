<?php

class MotoristaModel
{
    private $pdo;

    public $mot_codigo;
    public $mot_nome;
    public $mot_cpf;
    public $mot_cnh;
    public $mot_email;
    public $mot_status;
    public $mot_created_at;
    public $mot_updated_at;
    public $emp_codigo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;

        $this->mot_status = 'ativo';
    }

    public function getAllMotoristas()
    {
        $this->emp_codigo = $_SESSION['emp_codigo'];

        $stmt = $this->pdo->prepare("
            SELECT * FROM motoristas 
            WHERE emp_codigo = ?
            ORDER BY mot_nome
        ");

        $stmt->execute([$this->emp_codigo]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMotoristaById($mot_codigo)
    {
        $this->emp_codigo = $_SESSION['emp_codigo'];

        $stmt = $this->pdo->prepare("
            SELECT * FROM motoristas 
            WHERE mot_codigo = ? AND emp_codigo = ?
        ");
        $stmt->execute([$mot_codigo, $this->emp_codigo]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function addMotorista()
    {
        $this->emp_codigo = $_POST['emp_codigo'];

        $stmt = $this->pdo->prepare("SELECT mot_cpf FROM motoristas WHERE mot_cpf = ? LIMIT 1");
        $stmt->execute([$this->mot_cpf]);

        if ($stmt->rowCount() > 0) {
            return [
                'success' => false,
                'message' => 'Já existe um motorista cadastrado com este CPF.'
            ];
        }

        $stmt = $this->pdo->prepare("
        INSERT INTO motoristas 
        (mot_nome, mot_cpf, mot_cnh, mot_email, mot_status, mot_created_at, mot_updated_at, emp_codigo) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

        $stmt->execute([
            $this->mot_nome,
            $this->mot_cpf,
            $this->mot_cnh,
            $this->mot_email,
            $this->mot_status,
            $this->mot_created_at,
            $this->mot_updated_at,
            $this->emp_codigo
        ]);

        return [
            'success' => true,
            'id' => $this->pdo->lastInsertId()
        ];
    }


    public function updateMotorista()
    {
        $this->emp_codigo = $_POST['emp_codigo'];

        $stmt = $this->pdo->prepare("
            UPDATE motoristas 
            SET mot_nome = ?, mot_cpf = ?, mot_cnh = ?, mot_email = ?, mot_status = ?, mot_updated_at = ?
            WHERE mot_codigo = ? AND emp_codigo = ?
        ");

        return $stmt->execute([
            $this->mot_nome,
            $this->mot_cpf,
            $this->mot_cnh,
            $this->mot_email,
            $this->mot_status,
            $this->mot_updated_at,
            $this->mot_codigo,
            $this->emp_codigo
        ]);
    }

    public function deleteMotorista()
    {
        $this->emp_codigo = $_POST['emp_codigo'];

        $stmt = $this->pdo->prepare("
            DELETE FROM motoristas 
            WHERE mot_codigo = ? AND emp_codigo = ?
        ");

        return $stmt->execute([$this->mot_codigo, $this->emp_codigo]);
    }
}
