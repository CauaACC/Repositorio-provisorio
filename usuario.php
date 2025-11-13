<?php
$servidor = "localhost";
$usario = "root";
$senha = "root";
$banco = "teste";
$pdo = new PDO("mysql:host={$servidor};dbname={$banco}", $usario, $senha);
$content = file_get_contents("php://input");
$json = json_decode($content);
$nome = $json->nome;
$cpf = $json->cpf;
$whats = $json->numero_whats;
$mail = $json->email_login;
$pass = $json->senha;
if ($json->id == 0) {
    $sql = " insert into usuario (nome, cpf, numero_whats, email_login, senha)
              values ('{$nome}', '{$cpf}', '{$whats}', '{$mail}', '{$pass}');";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $stmt = $pdo->prepare("SELECT LAST_INSERT_ID as id");
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $row = $results[0];
    $id = $row["id"];
    echo $id . " - inserido com sucesso";
} else {
    $sql = " update usuario 
                set nome = '{$nome}', 
                    cpf = '{$cpf}', 
                    numero_whats = '{$whats}', 
                    email_login = '{$mail}', 
                    senha =  '{$pass}'
              where id = " . $json->id;
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    echo $json->id . " - atualizado com sucesso";
}