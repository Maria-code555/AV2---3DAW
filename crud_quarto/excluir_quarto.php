<?php
$servidor = "127.0.0.1";
$username = "root";
$senha = "";
$database = "av2_daw";

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($servidor, $username, $senha, $database);

$encontrou = false;
$excluiu = false;
$msg = "";

$id_quarto = 0;
$capacidade = "";
$banheiro = "";

if ($conn->connect_error) {
    $msg = "Erro na conexão com o banco de dados.";
} else {

    if ($_SERVER["REQUEST_METHOD"] == "GET") {
        $id_quarto = $_GET["id_quarto"];
    } else {
        $id_quarto = $_POST["id_quarto"];
    }
    if ($id_quarto <= 0) {
        $msg = "Informe um ID válido.";
    } else {

        //vendo se o quarto existe
        $comandoSQL = "SELECT * FROM quartos WHERE id_quarto = $id_quarto";
        $resultado = mysqli_query($conn, $comandoSQL);

        if (!$resultado) {
            $msg = "Erro ao consultar o quarto.";
        } else if (mysqli_num_rows($resultado) == 0) {
            $msg = "Quarto não encontrado.";
        } else {

            if ($_SERVER["REQUEST_METHOD"] == "GET") {

                //pegando as infos do quarto
                $quarto = mysqli_fetch_assoc($resultado);

                $encontrou = true;
                $capacidade = $quarto["capacidade"];
                $banheiro = $quarto["banheiro"];

                $msg = "Quarto encontrado!";

            } else {

                //vendo se o quarto possui camas
                $comandoSQL = "SELECT * FROM camas WHERE id_quarto = $id_quarto";
                $resultado = mysqli_query($conn, $comandoSQL);

                if (!$resultado) {
                    $msg = "Erro ao consultar as camas.";
                } else if (mysqli_num_rows($resultado) > 0) {
                    $msg = "Não é possível excluir um quarto que possui camas cadastradas, exclua as camas para poder excluir o quarto.";
                } else {

                    //excluindo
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
    }
}

$resposta = [
    "mensagem" => $msg, "encontrou" => $encontrou, "excluiu" => $excluiu, 
    "id_quarto" => $id_quarto, "capacidade" => $capacidade, "banheiro" => $banheiro
];

echo json_encode($resposta);

?>
