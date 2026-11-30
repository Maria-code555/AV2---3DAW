<?php
//conectando ao banco de dados
$servidor = "localhost";
$username = "root";
$senha = "";
$database = "";

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($servidor, $username, $senha, $database);

//recebendo o ID enviado pelo JS
$id_cama = (int) $_POST["id_cama"];

$excluiu = false;

//verificando a conexão
if ($conn->connect_error) {

    $msg = "Erro na conexão com o banco de dados.";

} else {

    //verificando se a cama existe
    $comandoSQL = "SELECT * FROM camas WHERE id_cama = $id_cama";

    $resultado = mysqli_query($conn, $comandoSQL);

    if (!$resultado) {

        $msg = "Erro ao consultar a cama.";

    } else if (mysqli_num_rows($resultado) == 0) {

        $msg = "Cama não encontrada.";

    } else {

        //excluindo a cama
        $comandoSQL = "DELETE FROM camas WHERE id_cama = $id_cama";

        $resultado = mysqli_query($conn, $comandoSQL);

        if ($resultado) {

            $excluiu = true;
            $msg = "Cama excluída com sucesso!";

        } else {

            $msg = "Erro ao excluir a cama.";
        }
    }
}

$resposta = ["mensagem" => $msg, "excluiu" => $excluiu];

echo json_encode($resposta);

?>