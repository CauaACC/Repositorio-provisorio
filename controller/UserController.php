<?php

class UserController
{
    public $UsuarioModel;
    public function __construct()
    {
        $this->UsuarioModel = new UsuarioModel();
    }

    private function getToken($id)
    {
        $token = $this->UsuarioModel->getToken($id);
        return $token;
    }

    private function setNewToken($id, $token)
    {
        $token = $this->UsuarioModel->setNewToken($id, $token);
        return $token;
    }

    private function getNewToken($id)
    {
        $token = $this->getToken($id);
        if ($token == null) {
            $token = md5($id . time() . rand(111, 999));
            $this->setNewToken($id, $token);
        }
        return $token;
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $headers = getallheaders();
            $appToken = $headers['app-token'];
            if ($appToken == "e73c6a96ffe1ac3156d304dc51aaa545") {
                if ((isset($_POST['user'])) && (isset($_POST['pass']))) {
                    $json = $_POST;
                } else {
                    $content = file_get_contents('php://input');
                    $json = json_decode($content, true);
                }
                if (isset($json['user']) && isset($json['pass'])) {
                    $usuario = $this->UsuarioModel->getUsuarioByLogin($json['user']);
                    if (isset($usuario['senha'])) {
                        if ($usuario['senha'] == $json['pass']) {
                            $token = $this->getNewToken($usuario['id']);
                            if ($token) {
                                http_response_code(200);
                                header('Content-Type: application/json');
                                $dados = [
                                    'access' => true,
                                    'token' => $token,
                                    'msg' => 'Login OK'
                                ];
                                echo json_encode($dados);
                                return $token;
                            } else {
                                http_response_code(200);
                                header('Content-Type: application/json');
                                $dados = [
                                    'access' => false,
                                    'token' => null,
                                    'msg' => 'Falha na geração do token'
                                ];
                                echo json_encode($dados);
                            }
                        } else {
                            http_response_code(200);
                            header('Content-Type: application/json');
                            $dados = [
                                'access' => false,
                                'token' => null,
                                'msg' => 'Usuário ou senha inválido'
                            ];
                            echo json_encode($dados);
                        }
                    } else {
                        http_response_code(200);
                        header('Content-Type: application/json');
                        $dados = [
                            'access' => false,
                            'token' => null,
                            'msg' => 'Usuário ou senha inválido'
                        ];
                        echo json_encode($dados);
                    }
                }
            } else {
                http_response_code(200);
                header('Content-Type: application/json');
                $dados = [
                    'access' => false,
                    'token' => null,
                    'msg' => 'invalid app token'
                ];
                echo json_encode($dados);
            }
        } else {
            http_response_code(403);
            echo "POST required";
        }
        return false;
    }

    public function logout()
    {
        unset($_SESSION['SESSION_ID']);
    }

}