<?php

// Conectando ao banco de dados
$servidor = "localhost";
$username = "root";
$senha = "";
$database = "";

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($servidor, $username, $senha, $database);

$listagem = [];

// Verificando a conexão
if ($conn->connect_error) {

    $msg = "Erro na conexão com o banco de dados.";

} else {

    // Consultando os quartos cadastrados
    $comandoSQL = "SELECT * FROM quartos";

    $resultado = mysqli_query($conn, $comandoSQL);

    if (!$resultado) {

        $msg = "Erro ao consultar os quartos.";

    } else if (mysqli_num_rows($resultado) == 0) {

        $msg = "Nenhum quarto cadastrado.";

    } else {

        $msg = "";

        // Percorrendo os quartos cadastrados
        while ($quarto = mysqli_fetch_assoc($resultado)) {

            $id_quarto = $quarto["id_quarto"];

            // Consultando as camas do quarto
            $comandoSQL = "SELECT * FROM camas WHERE id_quarto = $id_quarto";

            $resultadoCamas = mysqli_query($conn, $comandoSQL);

            if (!$resultadoCamas) {

                $msg = "Erro ao consultar as camas.";

            } else if (mysqli_num_rows($resultadoCamas) == 0) {

                // Adicionando o quarto que não possui camas
                $listagem[] = [
                    "id_quarto" => $quarto["id_quarto"],
                    "capacidade" => $quarto["capacidade"],
                    "banheiro" => $quarto["banheiro"],
                    "id_cama" => null
                ];

            } else {

                // Percorrendo as camas do quarto
                while ($cama = mysqli_fetch_assoc($resultadoCamas)) {

                    // Adicionando as informações na listagem
                    $listagem[] = [
                        "id_quarto" => $quarto["id_quarto"],
                        "capacidade" => $quarto["capacidade"],
                        "banheiro" => $quarto["banheiro"],
                        "id_cama" => $cama["id_cama"],
                        "tipo" => $cama["tipo"],
                        "posicao" => $cama["posicao"],
                        "descricao" => htmlspecialchars($cama["descricao"]),
                        "status" => $cama["status"]
                    ];
                }
            }
        }
    }
}

$resposta = ["mensagem" => $msg, "listagem" => $listagem];

// Enviando a resposta para o JS
echo json_encode($resposta);

?>
