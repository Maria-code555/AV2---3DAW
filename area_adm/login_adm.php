<?php
//decidi deixar o login definido
$loginAdm = "adm@gmail.com";
$senhaAdm = "1234";

//recebendo os dados do js
$login = $_POST["login"];
$senha = $_POST["senha"];

$encontrou = false;

if ($login == "" || $senha == "") {
    $msg = "Preencha todos os campos.";
} else {
    if ($login === $loginAdm && $senha === $senhaAdm) {
        $encontrou = true;
        $msg = "Login realizado com sucesso!";
    } else {
        $msg = "Login ou senha incorretos.";
    }
}
//transformando as variaveis em uma só para enviar em json
$resposta = ["mensagem" => $msg, "encontrou" => $encontrou];

echo json_encode($resposta);

?>
