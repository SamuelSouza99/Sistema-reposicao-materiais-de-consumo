<?php
    include('conexao.php');
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatorio de Reposições</title>
</head>
<body>
    <h2>Relatório de Reposições Mensais</h2>
    <a href="index.php">← Voltar</a><br><br>

    <!-- Metodo GET para visualização simples do relatório: -->
    <form method="GET" action="">
    <label for="mes">Mês:</label>
    <select name="mes" id="mes" required>
        <?php
            for ($m = 1; $m <= 12; $m++) {
                // traduz o mês para português:
                $nomeMes = date("F", mktime(0, 0, 0, $m, 1));

                // converte meses ingleses para português:
                $meses = [
                    'January' => 'Janeiro',
                    'February' => 'Fevereiro',
                    'March' => 'Março',
                    'April' => 'Abril',
                    'May' => 'Maio',
                    'June' => 'Junho',
                    'July' => 'Julho',
                    'August' => 'Agosto',
                    'September' => 'Setembro',
                    'October' => 'Outubro',
                    'November' => 'Novembro',
                    'December' => 'Dezembro'
                ];

                // Opções com 12 meses do ano:
                $nomeMesPt = $meses[$nomeMes];
                echo "<option value='$m'>$nomeMesPt</option>\n";
            }
        ?>
    </select>

        <label for="ano">Ano:</label>
        <input type="number" name="ano" id="ano" value="<?php echo date('Y'); ?>" required>

        <button type="submit">Gerar</button>
    </form>

    <hr>

    <?php
        // Visualizador: 
        if(isset($_GET['mes']) && isset($_GET['ano'])) {
            $mes = $_GET['mes'];
            $ano = $_GET['ano'];

            echo "<h3>Resultados de $mes/$ano</h3>";

            // Seleciona e soma os materiais, para controle de gasto mensal:
            $sql = "SELECT nome_material, SUM(quantidade) AS total
                FROM reposicoes
                WHERE MONTH(data_reposicao) = $mes
                AND YEAR(data_reposicao) = $ano
                GROUP BY nome_material
                ORDER BY nome_material";

            $resultado = $conexao->query($sql);

            // Em caso de erro:
            if (!$resultado) {
                die("Erro na consulta SQL: " . $conexao->error);
            }

            // Tabela de visualização:
            if ($resultado->num_rows > 0) {
                echo "<table border='8' cellpadding='8'>
                        <tr>
                            <th>Material</th>
                            <th>Total Gasto</th>
                        </tr>";
                
                // Loop para visualizar resultado de todos os materiais no banco:
                while ($linha = $resultado->fetch_assoc()) {
                    echo "<tr>
                            <td>{$linha['nome_material']}</td>
                            <td>{$linha['total']}</td>
                        </tr>";
                }
                echo "</table>";
            } else {
                echo "<p>Nenhum registro encontrado neste periodo.</p>";
            }
        }
    ?>
</body>
</html>