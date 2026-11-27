<?php
$host    = "localhost";
$banco   = "livraria"; //nome do banco de dados, que eu criei
$usuario = "root"; //nome do usuário do banco de dados
$senha   = ""; //senha do usuário do banco de dados

try {
    $pdo = new PDO("mysql:host=$host;dbname=$banco;charset=utf8mb4", $usuario, $senha);
    //cria uma nova conexão PDO com o banco de dados usando as variáveis fornecidas
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //lança uma exceção se houver algum erro na conexão

    echo "Conectado ao banco!";
} catch (PDOException $e) {
    echo "Erro na conexão: " . $e->getMessage();
    //mostra a mensagem de erro caso a conexão falhe
}
?>