<?php
//$content = file_get_contents('php://input');
//$json = json_decode($content, true);

class calc
{
    public function __construct()
    {
    }

    public function calc()
    {
        $v1 = floatval($_POST['v1']);
        $v2 = floatval($_POST['v2']);
        $op = $_POST['op'];
        $resultado = 0;
        if ($op == '+') {
            $resultado = $v1 + $v2;
        } elseif ($op == '-') {
            $resultado = $v1 - $v2;
        } elseif ($op == '*') {
            $resultado = $v1 * $v2;
        } elseif ($op == '/') {
            $resultado = $v1 / $v2;
        }
        echo "O resulado é = " . $resultado;
    }

}

$obj_calculadora = new calc();
$obj_calculadora->calc();

/*
$v1 = floatval($_POST['v1']);
$v2 = floatval($_POST['v2']);
$op = $_POST['op'];
$resultado = 0;
if ($op == '+') {
    $resultado = $v1 + $v2;
} else if ($op == '-') {
    $resultado = $v1 - $v2;
}
if ($op == '*') {
    $resultado = $v1 * $v2;
}
if ($op == '/') {
    if ($v2 == 0) {
        $resultado = "Não pode dividir por zero";

    } else {
        $resultado = $v1 / $v2;
    }
}

echo $resultado;
*/