<?php
$servidor = "127.0.0.1";
$username = "root";
$senha = "";
$database = "av2_daw";

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($servidor, $username, $senha, $database);

//iniciando variaveis utilizadas na resposta json
$encontrou = false;
$alterou = false;
$msg = "";

$id_cama = 0;
$id_quarto = "";
$tipo = "";
$posicao = "";
$descricao = "";
$status = "";

if ($conn->connect_error) {
    $msg = "Erro na conexão com o banco de dados.";
} else {
    if (isset($_GET["id_cama"])) {
        $id_cama = $_GET["id_cama"];
        //consultando cama
        $comandoSQL = "SELECT * FROM camas WHERE id_cama = $id_cama";
        $resultado = mysqli_query($conn, $comandoSQL);
        if (!$resultado) {
            $msg = "Erro ao consultar a cama.";
        } else if (mysqli_num_rows($resultado) == 0) {
            $msg = "Cama não encontrada.";
        } else {
            //pegando as infos da cama
            $cama = mysqli_fetch_assoc($resultado);
            $encontrou = true;
            $id_cama = $cama["id_cama"];
            $id_quarto = $cama["id_quarto"];
            $tipo = $cama["tipo"];
            $posicao = $cama["posicao"];
            $descricao = $cama["descricao"];
            $status = $cama["status"];

            $msg = "";
        }

    } else {
        //recebendo os dados pelo js
        $id_cama = (int) $_POST["id_cama"];
        $id_quarto = (int) $_POST["id_quarto"];
        $tipo = $_POST["tipo"];
        $posicao = $_POST["posicao"];
        $descricao = $_POST["descricao"];
        $status = $_POST["status"];

        //verificando todos os dados
        if ($id_cama <= 0 || $id_quarto <= 0 || $tipo == "" || $posicao == "") {
            $msg = "Preencha corretamente os campos obrigatórios.";
        } else if ($tipo != "Comum" && $tipo != "Beliche") {
            $msg = "Tipo de cama inválido.";
        } else if ($tipo == "Comum" && $posicao != "Nao se aplica") {
            $msg = "Camas comuns não possuem posição superior ou inferior.";
        } else if ($tipo == "Beliche" && $posicao != "Superior" && $posicao != "Inferior") {
            $msg = "Selecione a posição da cama no beliche.";
        } else if ($status != "Disponivel" && $status != "Indisponivel") {
            $msg = "Status inválido.";
        } else {
            //vendo se a cama existe
            $comandoSQL = "SELECT * FROM camas WHERE id_cama = $id_cama";
            $resultado = mysqli_query($conn, $comandoSQL);

            if (!$resultado) {
                $msg = "Erro ao consultar a cama.";
            } else if (mysqli_num_rows($resultado) == 0) {
                $msg = "Cama não encontrada.";
            } else {
                //vendo se o quarto existe no banco de dados
                $comandoSQL = "SELECT * FROM quartos WHERE id_quarto = $id_quarto";
                $resultado = mysqli_query($conn, $comandoSQL);
                if (!$resultado) {
                    $msg = "Erro ao consultar o quarto.";
                } else if (mysqli_num_rows($resultado) == 0) {
                    $msg = "Quarto não encontrado.";
                } else {
                    //pegando a capacidade do quarto no banco de dados
                    $quarto = mysqli_fetch_assoc($resultado);
                    $capacidade = $quarto["capacidade"];

                    //verificando outras camas
                    $comandoSQL = "SELECT * FROM camas WHERE id_quarto = $id_quarto AND id_cama != $id_cama";
                    $resultado = mysqli_query($conn, $comandoSQL);
                    
                    if (!$resultado) {
                        $msg = "Erro ao consultar as camas do quarto.";
                    } else if (mysqli_num_rows($resultado) >= $capacidade) {
                        $msg = "O quarto atingiu sua capacidade máxima.";
                    } else {
                        //alterandoo
                        $comandoSQL = "UPDATE camas SET id_quarto = $id_quarto, tipo = '$tipo', posicao = '$posicao', descricao = '$descricao', 
                        status = '$status WHERE id_cama = $id_cama";

                        $resultado = mysqli_query($conn, $comandoSQL);

                        if ($resultado) {
                            $alterou = true;
                            $msg = "Cama alterada com sucesso!";
                        } else {
                            $msg = "Erro ao alterar a cama.";
                        }
                    }
                }
            }
        }
    }
}
//transformando as variaveis em uma só para enviar em json
$resposta = [
    "mensagem" => $msg,"encontrou" => $encontrou,"alterou" => $alterou,
    "id_cama" => $id_cama,"id_quarto" => $id_quarto,"tipo" => $tipo,
    "posicao" => $posicao,"descricao" => $descricao,"status" => $status
];

echo json_encode($resposta);

?>
