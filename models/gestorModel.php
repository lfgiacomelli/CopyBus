<?php

class GestorModel
{
    private $pdo;

    public $ges_codigo;
    public $ges_nome;
    public $ges_email;
    public $ges_senha;

    public $ges_status;
    public $ges_created_at;
    public $ges_updated_at;

    public $emp_codigo;
    public $emp_nome;
    public $emp_cnpj;

    public $emp_telefone;

    public $emp_endereco;

    public $emp_email;

    public $emp_logo;
    public $emp_created_at;
    public $emp_updated_at;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;

        $this->ges_codigo = 0;
        $this->ges_nome = '';
        $this->ges_email = '';
        $this->ges_senha = '';
        $this->ges_status = '';
        $this->ges_created_at = '';
        $this->ges_updated_at = '';

        $this->emp_codigo = 0;
        $this->emp_nome = '';
        $this->emp_cnpj = '';
        $this->emp_telefone = '';
        $this->emp_endereco = '';
        $this->emp_email = '';
        $this->emp_logo = '';
        $this->emp_created_at = '';
        $this->emp_updated_at = '';
    }

    public function login($email, $senha)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM gestores WHERE ges_email = ? LIMIT 1");
        $stmt->execute([$email]);
        $gestor = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($gestor && password_verify($senha, $gestor['ges_senha'])) {
            return $gestor;
        }

        return false;
    }

    public function getAllGestores()
    {
        $stmt = $this->pdo->prepare("SELECT * FROM gestores");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getGestorById($ges_codigo)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM gestores WHERE ges_codigo = ?");
        $stmt->execute([$ges_codigo]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function addGestor()
    {
        $stmt = $this->pdo->prepare("SELECT ges_email FROM gestores WHERE ges_email = ? LIMIT 1");
        $stmt->execute([$this->ges_email]);

        if ($stmt->rowCount() > 0) {
            return [
                'success' => false,
                'message' => 'Este e-mail já está cadastrado.'
            ];
        }

        $hash = password_hash($this->ges_senha, PASSWORD_DEFAULT);

        $stmt = $this->pdo->prepare("
        INSERT INTO gestores (ges_nome, ges_email, ges_senha, ges_status, ges_created_at, ges_updated_at) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");

        $stmt->execute([
            $this->ges_nome,
            $this->ges_email,
            $hash,
            $this->ges_status,
            $this->ges_created_at,
            $this->ges_updated_at
        ]);

        return [
            'success' => true,
            'id' => $this->pdo->lastInsertId()
        ];
    }



    public function updateGestor()
    {
        if (empty($this->ges_senha)) {
            $stmt = $this->pdo->prepare("SELECT ges_senha FROM gestores WHERE ges_codigo = ?");
            $stmt->execute([$this->ges_codigo]);
            $hash = $stmt->fetchColumn();
        } else {
            $hash = password_hash($this->ges_senha, PASSWORD_DEFAULT);
        }

        $stmt = $this->pdo->prepare("
        UPDATE gestores 
        SET ges_nome = ?, ges_email = ?, ges_senha = ?, ges_status = ?, ges_updated_at = ?
        WHERE ges_codigo = ?
    ");

        return $stmt->execute([
            $this->ges_nome,
            $this->ges_email,
            $hash,
            $this->ges_status,
            $this->ges_updated_at,
            $this->ges_codigo
        ]);
    }


    public function deleteGestor()
    {
        $stmt = $this->pdo->prepare("DELETE FROM gestores WHERE ges_codigo = ?");
        return $stmt->execute([$this->ges_codigo]);
    }

    #FUNÇÕES DE EMPRESA (GESTOR)

    public function addEmpresa()
    {
        $stmt = $this->pdo->prepare("
        INSERT INTO empresas 
        (emp_nome, emp_cnpj, emp_telefone, emp_endereco, emp_email, emp_logo, emp_created_at, emp_updated_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

        $stmt->execute([
            $this->emp_nome,
            $this->emp_cnpj,
            $this->emp_telefone,
            $this->emp_endereco,
            $this->emp_email,
            $this->emp_logo,
            $this->emp_created_at,
            $this->emp_updated_at
        ]);

        return $this->pdo->lastInsertId();
    }



    public function getAllEmpresas()
    {
        $stmt = $this->pdo->prepare("SELECT * FROM empresas");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function verificaSeTemFuncionario($emp_codigo)
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE emp_codigo = ?");
        $stmt->execute([$emp_codigo]);

        return $stmt->fetchColumn() > 0;
    }



    public function deleteEmpresa()
    {
        $stmt = $this->pdo->prepare("DELETE FROM empresas WHERE emp_codigo = ?");
        return $stmt->execute([$this->emp_codigo]);
    }
    public function updateEmpresa()
    {
        $stmt = $this->pdo->prepare("
            UPDATE empresas 
            SET emp_nome = ?, emp_cnpj = ?, emp_endereco = ?, emp_telefone = ?, emp_email = ?, emp_logo = ?, emp_updated_at = ? 
            WHERE emp_codigo = ?
        ");

        return $stmt->execute([
            $this->emp_nome,
            $this->emp_cnpj,
            $this->emp_endereco,
            $this->emp_telefone,
            $this->emp_email,
            $this->emp_logo,
            $this->emp_updated_at,
            $this->emp_codigo
        ]);
    }

    public function getEmpresaById($emp_codigo)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM empresas WHERE emp_codigo = ?");
        $stmt->execute([$emp_codigo]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
