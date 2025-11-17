<?php

class EmpresaModel
{
    private $pdo;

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
        $this->emp_codigo = 0;
        $this->emp_nome = '';
        $this->emp_cnpj = '';
        $this->emp_created_at = '';
        $this->emp_updated_at = '';
    }

    public function getEmpresaById($emp_codigo)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM empresas WHERE emp_codigo = ?");
        $stmt->execute([$emp_codigo]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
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
}
