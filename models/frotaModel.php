<?php

class FrotaModel
{
    private $pdo;

    public $fro_codigo;
    public $fro_nome;
    public $fro_descricao;
    public $fro_created_at;
    public $fro_updated_at;
    public $emp_codigo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;

        $this->fro_codigo = 0;
        $this->fro_nome = '';
        $this->fro_descricao = '';
        $this->fro_created_at = '';
        $this->fro_updated_at = '';

        if (isset($_SESSION['emp_codigo'])) {
            $this->emp_codigo = $_SESSION['emp_codigo'];
        } else {
            $this->emp_codigo = 0;
        }
    }

    public function getAllFrotas($emp_codigo)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM frotas WHERE emp_codigo = ?");
        $stmt->execute([$emp_codigo]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getFrotaById($fro_codigo)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM frotas WHERE fro_codigo = ?");
        $stmt->execute([$fro_codigo]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function addFrota()
    {
        $sql = "INSERT INTO frotas (fro_nome, fro_descricao, fro_created_at, fro_updated_at, emp_codigo)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);

        $ok = $stmt->execute([
            $this->fro_nome,
            $this->fro_descricao,
            $this->fro_created_at,
            $this->fro_updated_at,
            $this->emp_codigo
        ]);

        if ($ok) {
            return $this->pdo->lastInsertId();
        }

        return false;
    }

    public function updateFrota()
    {
        $sql = "UPDATE frotas 
                SET fro_nome = ?, fro_descricao = ?, fro_updated_at = ?
                WHERE fro_codigo = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $this->fro_nome,
            $this->fro_descricao,
            $this->fro_updated_at,
            $this->fro_codigo
        ]);
    }
    public function deleteFrota()
    {
        $stmt = $this->pdo->prepare("DELETE FROM veiculos WHERE fro_codigo = ?");
        $stmt->execute([$this->fro_codigo]);

        $stmt = $this->pdo->prepare("DELETE FROM frotas WHERE fro_codigo = ?");
        return $stmt->execute([$this->fro_codigo]);
    }

    public function countInFrota($fro_codigo)
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) AS total FROM veiculos WHERE fro_codigo = ?");
        $stmt->execute([$fro_codigo]);
        return $stmt->fetchColumn(); 
    }
}
