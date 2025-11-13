<?php

class DadosModel
{
    private $servidor;
    private $usario;
    private $senha;
    private $banco;
    private $porta;
    private $pdo;
    public function __construct()
    {
        $this->servidor = "localhost";
        $this->usario = "root";
        $this->senha = "root";
        $this->banco = "teste";
        $this->porta = 3306;
        $this->pdo = new PDO("mysql:host={$this->servidor};dbname={$this->banco}", $this->usario, $this->senha);
    }
    public function PDO()
    {
        return $this->pdo;
    }
    public function get_Data($sql)
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function exec_SQL($sql)
    {
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute();
    }

}