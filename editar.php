<?php
require_once "conexao.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['id'], $_POST['titulo'], $_POST['autor'], $_POST['valor'], $_POST['quantidade'])) {

    $id = $_POST['id'];
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $valor = $_POST['valor'];
    $quantidade = $_POST['quantidade'];

    // Atualizar o livro no banco de dados
    $sql = "UPDATE livros SET titulo = :titulo, autor = :autor, valor = :valor, quantidade = :quantidade WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":titulo" => $titulo,
        ":autor" => $autor,
        ":valor" => $valor,
        ":quantidade" => $quantidade,
        ":id" => $id
    ]);
    
    header('Location: index.php');
    exit;
}

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM livros WHERE id = :id");
$stmt->execute([':id' => $id]);
$livro = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$livro) {
    header('Location: index.php');
    exit;
}
?>