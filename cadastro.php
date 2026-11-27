<?php
    //serve para incluir o arquivo conexao.php, que contém a conexão com o banco de dados
    //ou seja, nao é necessário escrever o código as variaveis de conexão novamente, apenas incluir o arquivo
require_once "conexao.php";

// pegar os dados que vieram do formulário
$titulo     = $_POST["titulo"];
$autor      = $_POST["autor"];
$valor      = $_POST["valor"];
$quantidade = $_POST["quantidade"];

//preparar o comando SQL com marcadores
$sql = "INSERT INTO livros (titulo, autor, valor, quantidade)
        VALUES (:titulo, :autor, :valor, :quantidade)";
$stmt = $pdo->prepare($sql);

// executar, trocando cada marcador pelo valor real
$stmt->execute([
    ":titulo"     => $titulo,
    ":autor"      => $autor,
    ":valor"      => $valor,
    ":quantidade" => $quantidade
]);

echo "Livro cadastrado com sucesso!";
?>
