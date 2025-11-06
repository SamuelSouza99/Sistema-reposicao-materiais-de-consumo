<?php
    // Variaveis para conexão:
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "materiais";

    // Cria a conexão:
    $conexao = new mysqli($servername, $username, $password, $dbname);

    // Verifica a Conexão:
    if ($conexao -> connect_error) {
        die("Falha na conexão: ". $conexao -> connect_error);
    }
?>