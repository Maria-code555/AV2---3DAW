<?php

$servidor = "localhost";
$username = "root";
$senha = "";
$database = "";

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($servidor, $username, $senha, $database);

//recebendo os dados enviados pelo JS
$id_cama = (int) $_POST["id_cama"];
$id_quarto = (int) $_POST["id_quarto"];
$tipo = $_POST["tipo"];
$posicao = $_POST["posicao"];
$descricao = $_POST["descricao"];

$status = "Disponivel";
$incluiu = false;

//verificando a conexão
if ($conn->connect_error) {

    $msg = "Erro na conexão com o banco de dados.";

} else {

    if ($id_cama <= 0 || $id_quarto <= 0 || $tipo == "" || $posicao == "") {

        $msg = "Preencha corretamente os campos obrigatórios.";

    } else if ($tipo != "Comum" && $tipo != "Beliche") {

        $msg = "Tipo de cama inválido.";

    } else if ($tipo == "Comum" && $posicao != "Nao se aplica") {

        $msg = "Camas comuns não possuem posição superior ou inferior.";

    } else if ($tipo == "Beliche" && $posicao != "Superior" && $posicao != "Inferior") {

        $msg = "Selecione a posição da cama no beliche.";

    } else {

        //verificando se a cama já está cadastrada
        $comandoSQL = "SELECT * FROM camas WHERE id_cama = $id_cama";

        $resultado = mysqli_query($conn, $comandoSQL);

        if (!$resultado) {

            $msg = "Erro ao consultar a cama.";

        } else if (mysqli_num_rows($resultado) > 0) {

            $msg = "Cama já cadastrada.";

        } else {

            //verificando se o quarto existe
            $comandoSQL = "SELECT * FROM quartos WHERE id_quarto = $id_quarto";

            $resultado = mysqli_query($conn, $comandoSQL);

            if (!$resultado) {

                $msg = "Erro ao consultar o quarto.";

            } else if (mysqli_num_rows($resultado) == 0) {

                $msg = "Quarto não encontrado.";

            } else {

                //pegando a capacidade do quarto
                $quarto = mysqli_fetch_assoc($resultado);
                $capacidade = $quarto["capacidade"];

                //consultando as camas cadastradas no quarto
                $comandoSQL = "SELECT * FROM camas WHERE id_quarto = $id_quarto";

                $resultado = mysqli_query($conn, $comandoSQL);

                if (!$resultado) {

                    $msg = "Erro ao consultar as camas do quarto.";

                } else if (mysqli_num_rows($resultado) >= $capacidade) {

                    $msg = "O quarto atingiu sua capacidade máxima.";

                } else {

                    //preparando a descrição para o comando SQL
                    $descricao = mysqli_real_escape_string($conn, $descricao);

                    //incluindo a cama no banco de dados
                    $comandoSQL = "INSERT INTO camas
                                   (id_cama, id_quarto, tipo, posicao, descricao, status)
                                   VALUES
                                   ($id_cama, $id_quarto, '$tipo', '$posicao', '$descricao', '$status')";

                    $resultado = mysqli_query($conn, $comandoSQL);

                    //verificando se a inclusão foi realizada
                    if ($resultado) {

                        $incluiu = true;
                        $msg = "Cama cadastrada com sucesso!";

                    } else {

                        $msg = "Erro ao cadastrar cama.";
                    }
                }
            }
        }
    }
}

$resposta = ["mensagem" => $msg, "incluiu" => $incluiu];

// Enviando a resposta para o JS
echo json_encode($resposta);

?>