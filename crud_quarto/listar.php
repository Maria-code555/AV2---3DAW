
<?php
$servidor = "127.0.0.1";
$username = "root";
$senha = "";
$database = "av2_daw";

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($servidor, $username, $senha, $database);

$listagem = []; //criando uma array para armazenar os quartos e as camas cadastrados
$agendamentos = [];
$msg_agendamentos = "";

if ($conn->connect_error) {
    $msg = "Erro na conexão com o banco de dados.";
    $msg_agendamentos = "Erro na conexão com o banco de dados.";
} else {
    $comandoSQL = "SELECT * FROM quartos";
    $resultado = mysqli_query($conn, $comandoSQL);
    if (!$resultado) {
        $msg = "Erro ao consultar os quartos.";
    } else if (mysqli_num_rows($resultado) == 0) {
        $msg = "Nenhum quarto cadastrado.";
    } else {
        $msg = "";
        while ($quarto = mysqli_fetch_assoc($resultado)) {
            $id_quarto = $quarto["id_quarto"];
            $comandoSQL = "SELECT * FROM camas WHERE id_quarto = $id_quarto";
            $resultadoCamas = mysqli_query($conn, $comandoSQL);
            if (!$resultadoCamas) {
                $msg = "Erro ao consultar as camas.";
            } else if (mysqli_num_rows($resultadoCamas) == 0) {
                //guardando as infos na listagem
                $listagem[] = [
                    "id_quarto" => $quarto["id_quarto"],
                    "capacidade" => $quarto["capacidade"],
                    "banheiro" => $quarto["banheiro"],
                    "id_cama" => null
                ];
            } else {
                while ($cama = mysqli_fetch_assoc($resultadoCamas)) {
                    $status = $cama["status"]; //pegango o status e o id da cama
                    $id_cama = $cama["id_cama"];

                    //vereficando se existem reservas para hoje. curdate pega a data atual
                    $comandoSQL = "SELECT * FROM agendamentos WHERE id_cama = $id_cama AND dt_inicio <= CURDATE() AND dt_fim > CURDATE()";
                    $resultadoAgendamento = mysqli_query($conn, $comandoSQL);

                    //alterando o status caso esista uma reserva no dia
                    if ($resultadoAgendamento && mysqli_num_rows($resultadoAgendamento) > 0) {
                        $status = "Indisponivel";
                    }

                    $listagem[] = [ //guardando essas infos na array
                        "id_quarto" => $quarto["id_quarto"],
                        "capacidade" => $quarto["capacidade"],
                        "banheiro" => $quarto["banheiro"],
                        "id_cama" => $cama["id_cama"],
                        "tipo" => $cama["tipo"],
                        "posicao" => $cama["posicao"],
                        "descricao" => $cama["descricao"],
                        "status" => $status
                    ];
                }
            }
        }
    }

    //pegando os agendamento do banco
    $comandoSQL = "SELECT * FROM agendamentos";
    $resultadoAgendamentos = mysqli_query($conn, $comandoSQL);

    if (!$resultadoAgendamentos) {
        $msg_agendamentos = "Erro ao consultar os agendamentos.";
    } else if (mysqli_num_rows($resultadoAgendamentos) == 0) {
        $msg_agendamentos = "Nenhum agendamento cadastrado.";
    } else {
        while ($agendamento = mysqli_fetch_assoc($resultadoAgendamentos)) { //guardando os agendamentos na array
            $id_agendamentos = $agendamento["id_agendamentos"];

            //pegando o pagamento de cada agendamento
            $comandoSQL = "SELECT * FROM pagamentos WHERE id_agendamentos = $id_agendamentos";
            $resultadoPagamento = mysqli_query($conn, $comandoSQL);

            $valor_pago = "-";

            if ($resultadoPagamento && mysqli_num_rows($resultadoPagamento) > 0) {
                $pagamento = mysqli_fetch_assoc($resultadoPagamento);
                $valor_pago = "R$ " . $pagamento["valor"];
            }

            //pegando o nome do cliente que fez o agendamento
            $id_cliente = $agendamento["id_cliente"];
            $comandoSQL = "SELECT * FROM clientes WHERE id_cliente = $id_cliente";
            $resultadoCliente = mysqli_query($conn, $comandoSQL);

            $nome_cliente = "-";

            if ($resultadoCliente && mysqli_num_rows($resultadoCliente) > 0) {
                $cliente = mysqli_fetch_assoc($resultadoCliente);
                $nome_cliente = $cliente["nome"];
            }

            $agendamento["valor_pago"] = $valor_pago;
            $agendamento["nome_cliente"] = $nome_cliente;
            $agendamentos[] = $agendamento;
        }
    }
}

$resposta = ["mensagem" => $msg, "listagem" => $listagem, "agendamentos" => $agendamentos, "mensagem_agendamentos" => $msg_agendamentos];
echo json_encode($resposta);
?>
