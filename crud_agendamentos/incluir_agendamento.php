
<?php
$servidor = "127.0.0.1";
$username = "root";
$senha = "";
$database = "av2_daw";

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($servidor, $username, $senha, $database);

$msg = "";
$incluiu = false;
$listagem = [];

if ($conn->connect_error) {
    $msg = "Erro na conexão com o banco de dados.";
} else {
    if ($_SERVER["REQUEST_METHOD"] == "GET") { //pegando as infos
        $dt_inicio = $_GET["dt_inicio"];
        $dt_fim = $_GET["dt_fim"];

        if ($dt_inicio == "" || $dt_fim == "" || $dt_inicio >= $dt_fim) {
            $msg = "Informe um período válido.";
        } else {
            //datediff calcula a quantidade de diarias
            $comandoSQL = "SELECT DATEDIFF('$dt_fim', '$dt_inicio') AS diarias";
            $resultadoDias = mysqli_query($conn, $comandoSQL);
            $dados = mysqli_fetch_assoc($resultadoDias); //pegando o resultado
            $diarias = $dados["diarias"]; //colocando na variavel

            //buscando as camas disponíveis
            $comandoSQL = "SELECT * FROM camas WHERE status = 'Disponivel'";
            $resultado = mysqli_query($conn, $comandoSQL);

            if (!$resultado) {
                $msg = "Erro ao consultar as camas.";
            } else {
                while ($cama = mysqli_fetch_assoc($resultado)) {
                    $id_cama = $cama["id_cama"];
                    $id_quarto = $cama["id_quarto"];

                    //verificando se a cama já foi reservada no período
                    $comandoSQL = "SELECT * FROM agendamentos WHERE id_cama = $id_cama
                                   AND dt_inicio < '$dt_fim' AND dt_fim > '$dt_inicio'";
                    $resultadoAgendamento = mysqli_query($conn, $comandoSQL);

                    if ($resultadoAgendamento && mysqli_num_rows($resultadoAgendamento) == 0) {
                        //pegando as informações do quarto
                        $comandoSQL = "SELECT * FROM quartos WHERE id_quarto = $id_quarto";
                        $resultadoQuarto = mysqli_query($conn, $comandoSQL);

                        if ($resultadoQuarto && mysqli_num_rows($resultadoQuarto) > 0) {
                            $quarto = mysqli_fetch_assoc($resultadoQuarto);

                            //definindo o valor da diaria
                            $valor_diaria = 0;

                            if ($quarto["capacidade"] == 4) {
                                $valor_diaria = 205;
                            } else if ($quarto["capacidade"] == 8) {
                                $valor_diaria = 165;
                            } else if ($quarto["capacidade"] == 12) {
                                $valor_diaria = 100;
                            }

                            //calculando o valor total
                            $valor_total = $diarias * $valor_diaria;

                            $listagem[] = [
                                "id_quarto" => $id_quarto,
                                "capacidade" => $quarto["capacidade"],
                                "banheiro" => $quarto["banheiro"],
                                "id_cama" => $id_cama,
                                "tipo" => $cama["tipo"],
                                "posicao" => $cama["posicao"],
                                "descricao" => $cama["descricao"],
                                "valor_total" => $valor_total
                            ];
                        }
                    }
                }

                if (count($listagem) == 0) {
                    $msg = "Nenhuma cama disponível nesse período.";
                }
            }
        }
    } else {
        //recebendo os dados do agendamento
        $dt_inicio = $_POST["dt_inicio"];
        $dt_fim = $_POST["dt_fim"];
        $id_cama = (int) $_POST["id_cama"];
        $id_quarto = (int) $_POST["id_quarto"];
        $id_cliente = (int) $_POST["id_cliente"];

        if ($dt_inicio == "" || $dt_fim == "" || $id_cama <= 0 || $id_quarto <= 0 || $id_cliente <= 0) {
            $msg = "Preencha corretamente os campos.";
        } else if ($dt_inicio >= $dt_fim) {
            $msg = "A data de fim deve ser maior que a data de início.";
        } else {
            //verificando se o cliente existe
            $comandoSQL = "SELECT * FROM clientes WHERE id_cliente = $id_cliente";
            $resultado = mysqli_query($conn, $comandoSQL);

            if (!$resultado) {
                $msg = "Erro ao consultar o cliente.";
            } else if (mysqli_num_rows($resultado) == 0) {
                $msg = "Cliente não encontrado.";
            } else {
                //verificando se a cama esta disponivel
                $comandoSQL = "SELECT * FROM camas WHERE id_cama = $id_cama AND status = 'Disponivel'";
                $resultado = mysqli_query($conn, $comandoSQL);

                if (!$resultado) {
                    $msg = "Erro ao consultar a cama.";
                } else if (mysqli_num_rows($resultado) == 0) {
                    $msg = "Cama indisponível.";
                } else {
                    //pegando as informações do quarto
                    $comandoSQL = "SELECT * FROM quartos WHERE id_quarto = $id_quarto";
                    $resultadoQuarto = mysqli_query($conn, $comandoSQL);

                    if (!$resultadoQuarto || mysqli_num_rows($resultadoQuarto) == 0) {
                        $msg = "Quarto não encontrado.";
                    } else {
                        $quarto = mysqli_fetch_assoc($resultadoQuarto);

                        //datediff calcula a quantidade de diarias
                        $comandoSQL = "SELECT DATEDIFF('$dt_fim', '$dt_inicio') AS diarias";
                        $resultadoDias = mysqli_query($conn, $comandoSQL);
                        $dados = mysqli_fetch_assoc($resultadoDias); //pegando o resultado
                        $diarias = $dados["diarias"]; //colocando na variavel

                        //definindo o valor da diaria
                        $valor_diaria = 0;

                        if ($quarto["capacidade"] == 4) {
                            $valor_diaria = 205;
                        } else if ($quarto["capacidade"] == 8) {
                            $valor_diaria = 165;
                        } else if ($quarto["capacidade"] == 12) {
                            $valor_diaria = 100;
                        }

                        //calculando o valor total
                        $valor_total = $diarias * $valor_diaria;

                        //add o agendamento no banco de dados
                        $comandoSQL = "INSERT INTO agendamentos(dt_inicio, dt_fim, id_cama, id_quarto, id_cliente) VALUES('$dt_inicio', '$dt_fim', $id_cama, $id_quarto, $id_cliente)";
                        $resultado = mysqli_query($conn, $comandoSQL);

                        if ($resultado) {
                            //pegando o id do agendamento cadastrado
                            $id_agendamento = mysqli_insert_id($conn);

                            //salvando o pagamento ficticio
                            $comandoSQL = "INSERT INTO pagamentos(id_agendamentos, valor) VALUES($id_agendamento, $valor_total)";
                            $resultadoPagamento = mysqli_query($conn, $comandoSQL);

                            if ($resultadoPagamento) {
                                $incluiu = true;
                                $msg = "Pagamento realizado e agendamento confirmado! Valor: R$ $valor_total";
                            } else {
                                $msg = "Erro ao registrar o pagamento: " . mysqli_error($conn);

                                //excluindo o agendamento se o pagamento nao for salvo
                                $comandoSQL = "DELETE FROM agendamentos WHERE id_agendamentos = $id_agendamento";
                                mysqli_query($conn, $comandoSQL);
                            }
                        } else {
                            $msg = "Erro ao realizar o agendamento.";
                        }
                    }
                }
            }
        }
    }
}

$resposta = ["mensagem" => $msg, "incluiu" => $incluiu, "listagem" => $listagem];

echo json_encode($resposta);

?>
