<?php

// Conectando ao banco de dados
$servidor = "localhost";
$username = "root";
$senha = "";
$database = "";

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($servidor, $username, $senha, $database);

$encontrou = false;
$alterou = false;
$cama = [];

// Verificando a conexão
if ($conn->connect_error) {

    $msg = "Erro na conexão com o banco de dados.";

} else {

    // Verificando se a requisição é para buscar a cama
    if (isset($_GET["id_cama"])) {

        $id_cama = (int) $_GET["id_cama"];

        // Consultando a cama selecionada
        $comandoSQL = "SELECT * FROM camas WHERE id_cama = $id_cama";

        $resultado = mysqli_query($conn, $comandoSQL);

        if (!$resultado) {

            $msg = "Erro ao consultar a cama.";

        } else if (mysqli_num_rows($resultado) == 0) {

            $msg = "Cama não encontrada.";

        } else {

            $cama = mysqli_fetch_assoc($resultado);
            $encontrou = true;
            $msg = "";
        }

    } else {

        // Recebendo os dados enviados pelo JS
        $id_cama = (int) $_POST["id_cama"];
        $id_quarto = (int) $_POST["id_quarto"];
        $tipo = $_POST["tipo"];
        $posicao = $_POST["posicao"];
        $descricao = $_POST["descricao"];
        $status = $_POST["status"];

        // Verificando os dados recebidos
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

            // Verificando se a cama existe
            $comandoSQL = "SELECT * FROM camas WHERE id_cama = $id_cama";

            $resultado = mysqli_query($conn, $comandoSQL);

            if (!$resultado) {

                $msg = "Erro ao consultar a cama.";

            } else if (mysqli_num_rows($resultado) == 0) {

                $msg = "Cama não encontrada.";

            } else {

                // Verificando se o quarto existe
                $comandoSQL = "SELECT * FROM quartos WHERE id_quarto = $id_quarto";

                $resultado = mysqli_query($conn, $comandoSQL);

                if (!$resultado) {

                    $msg = "Erro ao consultar o quarto.";

                } else if (mysqli_num_rows($resultado) == 0) {

                    $msg = "Quarto não encontrado.";

                } else {

                    // Pegando a capacidade do quarto
                    $quarto = mysqli_fetch_assoc($resultado);
                    $capacidade = $quarto["capacidade"];

                    // Consultando as outras camas do quarto
                    $comandoSQL = "SELECT * FROM camas
                                   WHERE id_quarto = $id_quarto
                                   AND id_cama != $id_cama";

                    $resultado = mysqli_query($conn, $comandoSQL);

                    if (!$resultado) {

                        $msg = "Erro ao consultar as camas do quarto.";

                    } else if (mysqli_num_rows($resultado) >= $capacidade) {

                        $msg = "O quarto atingiu sua capacidade máxima.";

                    } else {

                        // Preparando a descrição para o comando SQL
                        $descricao = mysqli_real_escape_string($conn, $descricao);

                        // Alterando os dados da cama
                        $comandoSQL = "UPDATE camas
                                       SET id_quarto = $id_quarto,
                                           tipo = '$tipo',
                                           posicao = '$posicao',
                                           descricao = '$descricao',
                                           status = '$status'
                                       WHERE id_cama = $id_cama";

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

$resposta = ["mensagem" => $msg, "encontrou" => $encontrou, "alterou" => $alterou, "cama" => $cama];

// Enviando a resposta para o JS
echo json_encode($resposta);

?>