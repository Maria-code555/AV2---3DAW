<?php
$servidor = "127.0.0.1";
$username = "root";
$senha = "";
$database = "av2_daw";

$conn = new mysqli($servidor, $username, $senha, $database);

$msg = "";
$listagem = [];
$excluiu = false;

if ($conn->connect_error) {
    $msg = "Erro na conexão com o banco de dados.";
} else {
    if ($_SERVER["REQUEST_METHOD"] == "GET") {
        $id_cliente = (int) $_GET["id_cliente"];

        $comandoSQL = "SELECT * FROM agendamentos WHERE id_cliente = $id_cliente";
        $resultado = mysqli_query($conn, $comandoSQL);

        if (!$resultado) {
            $msg = "Erro ao consultar os agendamentos.";
        } else if (mysqli_num_rows($resultado) == 0) {
            $msg = "Nenhum agendamento encontrado.";
        } else {
            while ($agendamento = mysqli_fetch_assoc($resultado)) {
                $listagem[] = [
                    "id_agendamentos" => $agendamento["id_agendamentos"],
                    "dt_inicio" => $agendamento["dt_inicio"],
                    "dt_fim" => $agendamento["dt_fim"],
                    "id_quarto" => $agendamento["id_quarto"],
                    "id_cama" => $agendamento["id_cama"]
                ];
            }
        }
    } else {
        //recebendo os ids para cancelar o agendamento
        $id_cliente = (int) $_POST["id_cliente"];
        $id_agendamentos = (int) $_POST["id_agendamentos"];

        //buscando o agendamento e calculando quantos dias faltam para começar
        $comandoSQL = "SELECT *, DATEDIFF(dt_inicio, CURDATE()) AS dias FROM agendamentos WHERE id_agendamentos = $id_agendamentos AND id_cliente = $id_cliente";
        $resultado = mysqli_query($conn, $comandoSQL);

        if (!$resultado) {
            $msg = "Erro ao consultar o agendamento.";
        } else if (mysqli_num_rows($resultado) == 0) {
            $msg = "Agendamento não encontrado.";
        } else {
            $agendamento = mysqli_fetch_assoc($resultado);

            //se faltar menos de 3 dias não permite cancelar
            if ($agendamento["dias"] < 3) {
                $msg = "O cancelamento só é permitido até 3 dias antes do início da reserva.";
            } else {
                //excluindo o pagamento ficticio desse agendamento
                $comandoSQL = "DELETE FROM pagamentos WHERE id_agendamentos = $id_agendamentos";
                $resultadoPagamento = mysqli_query($conn, $comandoSQL);

                if (!$resultadoPagamento) {
                    $msg = "Erro ao excluir o pagamento.";
                } else {
                    //excluindo o agendamento do cliente
                    $comandoSQL = "DELETE FROM agendamentos WHERE id_agendamentos = $id_agendamentos AND id_cliente = $id_cliente";
                    $resultado = mysqli_query($conn, $comandoSQL);

                    if ($resultado) {
                        $excluiu = true;
                        $msg = "Agendamento cancelado com sucesso!";
                    } else {
                        $msg = "Erro ao cancelar o agendamento.";
                    }
                }
            }
        }
    }
}

$resposta = ["mensagem" => $msg, "listagem" => $listagem, "excluiu" => $excluiu];

echo json_encode($resposta);

?>
