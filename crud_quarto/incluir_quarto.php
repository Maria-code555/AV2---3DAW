<?php

$servidor = "localhost";
$username = "root";
$senha = "";
$database = "";

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($servidor, $username, $senha, $database);

//recebendo os dados do JS
$id_quarto = (int) $_POST["id_quarto"];
$capacidade = (int) $_POST["capacidade"];

$incluiu = false;

//verificando a conexão
if ($conn->connect_error) {

    $msg = "Erro na conexão com o banco de dados.";

} else {

    //verificando se o ID é válido
    if ($id_quarto <= 0) {

        $msg = "Informe um ID válido.";

    } else if ($capacidade != 4 && $capacidade != 8 && $capacidade != 12) {

        $msg = "Selecione uma capacidade válida.";

    } else {

        //verificando se o quarto possui banheiro
        if ($capacidade == 8) {

            $banheiro = "Nao";

        } else {

            $banheiro = "Sim";
        }

        //verificando se o quarto já está cadastrado
        $comandoSQL = "SELECT * FROM quartos WHERE id_quarto = $id_quarto";

        $resultado = mysqli_query($conn, $comandoSQL);

        if (!$resultado) {

            $msg = "Erro ao consultar o quarto.";

        } else if (mysqli_num_rows($resultado) > 0) {

            $msg = "Quarto já cadastrado.";

        } else {

            //incluindo o quarto no banco de dados
            $comandoSQL = "INSERT INTO quartos (id_quarto, capacidade, banheiro)
                           VALUES ($id_quarto, $capacidade, '$banheiro')";

            $resultado = mysqli_query($conn, $comandoSQL);

            //verificando se a inclusão
            if ($resultado) {

                $incluiu = true;
                $msg = "Quarto cadastrado com sucesso!";

            } else {

                $msg = "Erro ao cadastrar quarto.";
            }
        }
    }
}

$resposta = ["mensagem" => $msg,"incluiu" => $incluiu];

//enviando a resposta para o JS
echo json_encode($resposta);

?>
