<?php
$servidor = "127.0.0.1";
$username = "root";
$senha = "";
$database = "av2_daw";

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($servidor, $username, $senha, $database);

$listagem = [];

if ($conn->connect_error) {
    $msg = "Erro na conexão com o banco de dados.";
} else {
    $id_cliente = $_GET["id_cliente"];

    $comandoSQL = "SELECT * FROM agendamentos WHERE id_cliente = $id_cliente";
    $resultado = mysqli_query($conn, $comandoSQL);

    if (!$resultado) {
        $msg = "Erro ao consultar os agendamentos.";
    } else if (mysqli_num_rows($resultado) == 0) {
        $msg = "Nenhum agendamento encontrado.";
    } else {
        $msg = "";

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
}

$resposta = ["mensagem" => $msg, "listagem" => $listagem];

echo json_encode($resposta);
?>
