<?php
$servidor = "127.0.0.1";
$username = "root";
$senha = "";
$database = "av2_daw";

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($servidor, $username, $senha, $database);

$incluiu = false;
$msg = "";

if ($conn->connect_error) {
    $msg = "Erro na conexão com o banco de dados.";
} else { //recebendo os dados do js
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $cpf = $_POST["cpf"];
    $senha_cliente = $_POST["senha"];

    if ($nome == "" || $email == "" || $cpf == "" || $senha_cliente == "") {
        $msg = "Preencha todos os campos.";
    } else {
        //verificando se os dados ja foram cadastrados
        $comandoSQL = "SELECT * FROM clientes WHERE email = '$email' OR cpf = '$cpf'";
        $resultado = mysqli_query($conn, $comandoSQL);

        if (!$resultado) {
            $msg = "Erro ao consultar os clientes.";
        } else if (mysqli_num_rows($resultado) > 0) {
            $msg = "Email ou CPF já cadastrado.";
        } else {
            //enviando os dados para o banco de dados
            $comandoSQL = "INSERT INTO clientes (nome, email, cpf, senha)
            VALUES ('$nome', '$email', '$cpf', '$senha_cliente')";
            $resultado = mysqli_query($conn, $comandoSQL);

            if ($resultado) {
                $incluiu = true;
                $msg = "Cliente cadastrado com sucesso!";
            } else {
                $msg = "Erro ao cadastrar cliente.";
            }
        }
    }
}

$resposta = ["mensagem" => $msg, "incluiu" => $incluiu];

echo json_encode($resposta);

?>