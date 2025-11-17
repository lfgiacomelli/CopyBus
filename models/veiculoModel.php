<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class VeiculoModel
{
    private $pdo;

    public $vei_codigo;
    public $vei_placa;
    public $vei_modelo;
    public $vei_ano;
    public $vei_status;
    public $vei_odometro;
    public $vei_prefixo;
    public $vei_created_at;
    public $vei_updated_at;
    public $emp_codigo;

    public $fro_codigo;
    public $vei_imagem;


    public function __construct($pdo)
    {
        $this->pdo = $pdo;

        $this->vei_codigo = 0;
        $this->vei_placa = '';
        $this->vei_modelo = '';
        $this->vei_ano = '';
        $this->vei_status = '';
        $this->vei_prefixo = 0;
        $this->vei_odometro = '';
        $this->vei_created_at = '';
        $this->vei_updated_at = '';
        $this->emp_codigo = $_SESSION['emp_codigo'] ?? 0;
        $this->fro_codigo = 0;
        $this->vei_imagem = '';
    }

    public function getAllVeiculos($emp_codigo)
    {
        $sql = "SELECT * FROM veiculos WHERE emp_codigo = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$emp_codigo]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getVeiculoById($vei_codigo)
    {
        $stmt = $this->pdo->prepare("SELECT v.*,f.fro_nome, e.emp_nome FROM veiculos v JOIN frotas f ON v.fro_codigo = f.fro_codigo JOIN empresas e ON v.emp_codigo = e.emp_codigo WHERE v.vei_codigo = ?;");
        $stmt->execute([$vei_codigo]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function addVeiculo()
    {
        $stmt = $this->pdo->prepare("
        INSERT INTO veiculos 
            (vei_placa, vei_modelo, vei_ano, vei_status, vei_prefixo, vei_odometro, 
             vei_created_at, vei_updated_at, emp_codigo, fro_codigo, vei_imagem)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

        $stmt->execute([
            $this->vei_placa,
            $this->vei_modelo,
            $this->vei_ano,
            $this->vei_status,
            $this->vei_prefixo,
            $this->vei_odometro,
            $this->vei_created_at,
            $this->vei_updated_at,
            $this->emp_codigo,
            $this->fro_codigo,
            $this->vei_imagem
        ]);

        return $this->pdo->lastInsertId();
    }



    public function updateVeiculo()
    {
        $stmt = $this->pdo->prepare("
        UPDATE veiculos SET
            vei_placa = ?,
            vei_modelo = ?,
            vei_ano = ?,
            vei_status = ?,
            vei_prefixo = ?,
            vei_odometro = ?,
            vei_imagem = ?,
            fro_codigo = ?,
            emp_codigo = ?,
            vei_updated_at = ?
        WHERE vei_codigo = ?
    ");

        return $stmt->execute([
            $this->vei_placa,
            $this->vei_modelo,
            $this->vei_ano,
            $this->vei_status,
            $this->vei_prefixo,
            $this->vei_odometro,
            $this->vei_imagem,
            $this->fro_codigo,
            $this->emp_codigo,
            $this->vei_updated_at,
            $this->vei_codigo
        ]);
    }

    public function addKilometragem($vei_codigo, $km)
    {
        $vei_codigo = (int) $vei_codigo;
        $km = (int) $km;
        if ($vei_codigo <= 0 || $km <= 0) {
            return false;
        }

        $sql = "UPDATE veiculos
            SET vei_odometro = vei_odometro + :km,
                vei_updated_at = :updated_at
            WHERE vei_codigo = :vei_codigo";
        $stmt = $this->pdo->prepare($sql);
        $updated_at = date('Y-m-d H:i:s');
        return $stmt->execute([
            ':km' => $km,
            ':updated_at' => $updated_at,
            ':vei_codigo' => $vei_codigo
        ]);
    }




    public function deleteVeiculo()
    {
        $stmt = $this->pdo->prepare("DELETE FROM veiculos WHERE vei_codigo = ?");
        return $stmt->execute([$this->vei_codigo]);
    }
}
