<?php
$servidor = "localhost";
$username = "root";
$senha = "";
$database = "";

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($servidor, $username, $senha, $database);

//recebendo o ID enviado pelo JS
$id_quarto = (int) $_POST["id_quarto"];

$excluiu = false;

//verificando a conexão
if ($conn->connect_error) {
    $msg = "Erro na conexão com o banco de dados.";
} else {
    //verificando se o quarto existe
    $comandoSQL = "SELECT * FROM quartos WHERE id_quarto = $id_quarto";
    $resultado = mysqli_query($conn, $comandoSQL);
    if (!$resultado) {
        $msg = "Erro ao consultar o quarto.";
    } else if (mysqli_num_rows($resultado) == 0) {
        $msg = "Quarto não encontrado.";
    } else {

        //verificando se o quarto possui camas
        $comandoSQL = "SELECT * FROM camas WHERE id_quarto = $id_quarto";
        $resultado = mysqli_query($conn, $comandoSQL);
        if (!$resultado) {
            $msg = "Erro ao consultar as camas.";
        } else if (mysqli_num_rows($resultado) > 0) {
            $msg = "Não é possível excluir um quarto que possui camas cadastradas.";
        } else {
            $comandoSQL = "DELETE FROM quartos WHERE id_quarto = $id_quarto";
            $resultado = mysqli_query($conn, $comandoSQL);
            if ($resultado) {
                $excluiu = true;
                $msg = "Quarto excluído com sucesso!";
            } else {
                $msg = "Erro ao excluir o quarto.";
            }
        }
    }
}
$resposta = ["mensagem" => $msg,"excluiu" => $excluiu];

echo json_encode($resposta);

?>
