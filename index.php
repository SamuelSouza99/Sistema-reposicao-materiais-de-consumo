<!--
    #####################################
    #   Documento puro não estilizado   #
    #####################################
-->

<?php
    include('conexao.php'); // Importa arquivo para teste de conexão.
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reposição de Materiais</title>
</head>
<body>
    <h2>Registrar Reposição</h2>

    <form method="POST" action="">
        <label for="nome_material">Nome do Material:</label><br>
        <select name="nome_material" required>
            <option value="">Selecione...</option>
            <!-- Opções pré-disponiveis: -->
            <option value="Café">Café</option>
            <option value="Açucar">Açucar</option>
            <option value="Sulfite">Sulfite</option>
            <option value="Copos">Copos</option>
            <option value="Copos para Café">Copos para Café</option>
            <option value="Adoçante">Adoçante</option>
            <option value="Mascaras para Publico">Mascaras para Publico</option>
            <option value="Mascaras para Doutores">Mascaras para Doutores</option>
            <option value="Luvas (Tamanho G)">Luvas (Tamanho G)</option>
            <option value="Luvas (Tamanho M)">Luvas (Tamanho M)</option>
            <option value="Avental">Avental</option>
            <option value="Alcool em Gel">Alcool em Gel</option>
        </select>
        <br><br>

        <label for="quantidade">Quantidade:</label><br>
        <input type="number" name="quantidade" min="0" required> <br>
        <br>
        <label for="observacoes">Observações:</label> <br>
        <textarea name="observacoes"cols="30" rows="10" maxlength="300" placeholder="Max 300 caracteres..."></textarea><br>
        <br>
        <label for="data_reposicao">Data da Reposição:</label><br>
        <input type="date" name="data_reposicao" required><br>
        <br>
        <button type="submit" name="salvar">Salvar</button>
    </form>

    <hr>

    <a href="listar.php">Ver registros</a>

    <hr>

    <div style="font-size: 10px">
        <p>Desenvolvido por Samuel Souza Nascimento em 2025</p>
    </div>
</body>
</html>

<?php
if (isset($_POST['salvar'])) {
    $nome = $_POST['nome_material'];
    $quantidade = $_POST['quantidade'];
    $obs = $_POST['observacoes'];
    $data = $_POST['data_reposicao'];

    // Inserção de dados SQL:
    $sql = "INSERT INTO reposicoes (nome_material, quantidade, observacoes, data_reposicao)
            VALUES ('$nome', '$quantidade', '$obs', '$data')";

    // Teste de conexão:
    if ($conexao -> query($sql) === TRUE) {
        echo "<p>Reposição registrada com sucesso!</p>";
    } else {
        echo "<p>Erro: " . $conexao->error . "</p>";
    }
}
?>