<?php
class UsuarioModel extends DadosModel
{
    private $sql_busca_por_id = "select * from usuario where id = ";
    private $sql_busca_por_login = "select * from usuario where email_login = ";
    private $sql_busca_token = "SELECT token FROM login_control WHERE idusuario = :id AND expira > NOW() ORDER BY criado DESC LIMIT 1;";
    private $sql_insere_token = "insert into login_control (idusuario, token, criado, expira) values (:id, :token, now(), DATE_ADD(now(), INTERVAL 12 HOUR));";
    private $id;
    private $nome;
    private $cpf;
    private $numero_whats;
    private $email_login;
    private $senha;

    public function __construct()
    {
        parent::__construct();
    }

    public function getToken($id)
    {
        $stmt = $this->PDO()->prepare($this->sql_busca_token);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (count($result) > 0) {
            return $result[0]['token'];
        } else {
            return null;
        }
    }

    public function setNewToken($id, $token)
    {
        $stmt = $this->PDO()->prepare($this->sql_insere_token);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':token', $token);
        return $stmt->execute();
    }

    private function setData($usuario)
    {
        $this->id = $usuario["id"];
        $this->nome = $usuario["nome"];
        $this->cpf = $usuario["cpf"];
        $this->numero_whats = $usuario["numero_whats"];
        $this->email_login = $usuario["email_login"];
        $this->senha = $usuario["senha"];
    }

    private function getUsuario($sql)
    {
        $usuarios = $this->get_Data($sql);
        $usuario = $usuarios[0];
        $this->setData($usuario);
        return $usuario;
    }

    public function getUsuarioById($id)
    {
        return $this->getUsuario($this->sql_busca_por_id . $id);
    }

    public function getUsuarioByLogin($login)
    {
        return $this->getUsuario($this->sql_busca_por_login . "'{$login}'");
    }

    function getId()
    {
        return $this->id;
    }

    function getCpf()
    {
        return $this->cpf;
    }

    function getNome()
    {
        return $this->nome;
    }

    function getNumero_whats()
    {
        return $this->numero_whats;
    }
}
