<?php
$servidor = "localhost";
$username = "root";
$senha = "";
$database = "";

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($servidor, $username, $senha, $database);

//recebendo os dados enviados pelo JS
$id_quarto = (int) $_POST["id_quarto"];
$capacidade = (int) $_POST["capacidade"];

$alterou = false;

//verificando a conexão
if ($conn->connect_error) {
    $msg = "Erro na conexão com o banco de dados.";
} else {

    //verificando os dados recebidos
    if ($id_quarto <= 0) {
        $msg = "ID inválido.";
    } else if ($capacidade != 4 && $capacidade != 8 && $capacidade != 12) {
        $msg = "Selecione uma capacidade válida.";
    } else {
        //verificando se o quarto existe
        $comandoSQL = "SELECT * FROM quartos WHERE id_quarto = $id_quarto";
        $resultado = mysqli_query($conn, $comandoSQL);
        if (!$resultado) {
            $msg = "Erro ao consultar o quarto.";
        } else if (mysqli_num_rows($resultado) == 0) {
            $msg = "Quarto não encontrado.";
        } else {

            //consultando as camas cadastradas no quarto
            $comandoSQL = "SELECT * FROM camas WHERE id_quarto = $id_quarto";
            $resultado = mysqli_query($conn, $comandoSQL);
            if (!$resultado) {
                $msg = "Erro ao consultar as camas.";
            } else if (mysqli_num_rows($resultado) > $capacidade) {
                $msg = "A nova capacidade é menor que a quantidade de camas cadastradas.";
            } else {

                //atualizando a informação do banheiro
                if ($capacidade == 8) {

                    $banheiro = "Nao";

                } else {

                    $banheiro = "Sim";
                }

                //alterando o quarto
                $comandoSQL = "UPDATE quartos
                               SET capacidade = $capacidade,
                                   banheiro = '$banheiro'
                               WHERE id_quarto = $id_quarto";

                $resultado = mysqli_query($conn, $comandoSQL);

                if ($resultado) {
                    $alterou = true;
                    $msg = "Quarto alterado com sucesso!";

                } else {
                    $msg = "Erro ao alterar o quarto.";
                }
            }
        }
    }
}
$resposta = ["mensagem" => $msg,"alterou" => $alterou];

echo json_encode($resposta);

?>
