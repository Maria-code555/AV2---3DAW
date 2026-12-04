<?php
$servidor = "127.0.0.1";
$username = "root";
$senha = "";
$database = "av2_daw";

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($servidor, $username, $senha, $database);

$entrou = false;
$msg = "";
$nome = "";
$id_cliente = 0; //iniciando o id do cliente

if ($conn->connect_error) {
    $msg = "Erro na conexão com o banco de dados.";
} else {
    $email = $_POST["email"];
    $senha_cliente = $_POST["senha"];

    if ($email == "" || $senha_cliente == "") {
        $msg = "Preencha todos os campos.";
    } else { //se os campos estiverem preenchiodos, vamos procurar o login e a senha no banco
        $comandoSQL = "SELECT * FROM clientes WHERE email = '$email' AND senha = '$senha_cliente'";
        $resultado = mysqli_query($conn, $comandoSQL);

        if (!$resultado) {
            $msg = "Erro ao consultar o cliente.";
        } else if (mysqli_num_rows($resultado) == 0) {
            $msg = "Email ou senha incorretos.";
        } else {
            //pegando as infos
            $cliente = mysqli_fetch_assoc($resultado);

            $nome = $cliente["nome"];
            $id_cliente = $cliente["id_cliente"]; //pegando o id do cliente
            $entrou = true;
            $msg = "Login realizado com sucesso!";
        }
    }
}

$resposta = ["mensagem" => $msg, "entrou" => $entrou, "nome" => $nome, "id_cliente" => $id_cliente];

echo json_encode($resposta);

?>
