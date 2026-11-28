<?php 
require_once "conexao.php";

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    // Recebe o ID do livro a ser excluído, e verifica se ele foi enviado via POST.
    
    $id = (int) $_POST['id'];
    //criaçao de uma variavel $id que recebe o valor do id do livro a ser excluído, e converte para inteiro para evitar SQL Injection.
    
    // Prepara e executa a exclusão do livro no banco de dados
    $sql = "DELETE FROM livros WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
}

header('Location: index.php');
// Redireciona de volta para a página principal após a exclusão do livro.
exit;

?>