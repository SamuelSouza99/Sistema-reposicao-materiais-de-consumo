<?php
    include('conexao.php');
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Reposição</title>
</head>
<body>
    <h2>Histórico de Reposições</h2>
    
    <a href="index.php">← Voltar</a><br><br>

    <!-- Tabela de visualização: -->
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Material</th>
            <th>Quantidade</th>
            <th>Observações</th>
            <th>Data</th>
        </tr>

        <?php
            // SELECT de dados para visualização:
            $resultado = $conexao->query("SELECT * FROM reposicoes ORDER BY data_reposicao DESC");

            if ($resultado->num_rows > 0) {
                while ($linha = $resultado->fetch_assoc()) {
                    echo "<tr>
                            <td>{$linha['id']}</td>
                            <td>{$linha['nome_material']}</td>
                            <td>{$linha['quantidade']}</td>
                            <td>{$linha['observacoes']}</td>
                            <td>{$linha['data_reposicao']}</td>
                        </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>Nenhuma Reposição registrada.</td></tr>";
            }
        ?>
    </table>

    <hr>

    <a href="relatorio.php">Visualizar relatório mensal</a>
</body>
</html>