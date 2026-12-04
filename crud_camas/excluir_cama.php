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

//iniciando variaveis utilizadas na resposta json
$id_cama = 0;
$id_quarto = "";
$tipo = "";
$posicao = "";
$descricao = "";
$status = "";

if ($conn->connect_error) {
    $msg = "Erro na conexão com o banco de dados.";
} else {
    if ($_SERVER["REQUEST_METHOD"] == "GET") {
        $id_cama = $_GET["id_cama"];
    } else {
        $id_cama = $_POST["id_cama"];
    }
    if ($id_cama <= 0) {
        $msg = "Informe um ID válido.";
    } else {

        //vendo se a cama existe
        $comandoSQL = "SELECT * FROM camas WHERE id_cama = $id_cama";
        $resultado = mysqli_query($conn, $comandoSQL);

        if (!$resultado) {
            $msg = "Erro ao consultar a cama.";
        } else if (mysqli_num_rows($resultado) == 0) {
            $msg = "Cama não encontrada.";
        } else {
            if ($_SERVER["REQUEST_METHOD"] == "GET") {
                //pegando as infos da cama
                $cama = mysqli_fetch_assoc($resultado);

                $encontrou = true;
                $id_quarto = $cama["id_quarto"];
                $tipo = $cama["tipo"];
                $posicao = $cama["posicao"];
                $descricao = $cama["descricao"];
                $status = $cama["status"];

                $msg = "Cama encontrada!";

            } else {
                //excluindo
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
    }
}

$resposta = [
    "mensagem" => $msg,"encontrou" => $encontrou,
    "excluiu" => $excluiu, "id_cama" => $id_cama, "id_quarto" => $id_quarto,
    "tipo" => $tipo, "posicao" => $posicao, "descricao" => $descricao, "status" => $status];

echo json_encode($resposta);

?>
