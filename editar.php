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

<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="style.css" />
    <title>Editar Livro</title>
  </head>

<body>
    <section>
        <h2>Editar Livros</h2>

        <form method="POST" action="editar.php">
            <input type="hidden" name="id" value="<?php echo (int) $livro['id']; ?>">
            <br />
            <label for="titulo">Novo título:</label>
            <input type="text" name="titulo" value="<?php echo htmlspecialchars($livro['titulo'], ENT_QUOTES, 'UTF-8'); ?>" required />
            <br />
            <label for="autor">Novo autor:</label>
            <input type="text" id="autor" name="autor" value="<?php echo htmlspecialchars($livro['autor'], ENT_QUOTES, 'UTF-8'); ?>" required />
            <br />
            <label for="valor">Novo valor:</label>
            <input type="number" id="valor" name="valor" step="0.01" value="<?php echo htmlspecialchars($livro['valor'], ENT_QUOTES, 'UTF-8'); ?>" required />
            <br />
            <label for="quantidade">Nova quantidade:</label>
            <input type="number" id="quantidade" name="quantidade" value="<?php echo htmlspecialchars($livro['quantidade'], ENT_QUOTES, 'UTF-8'); ?>" required />
            <br />
            <button type="submit">Editar</button>
          
        </form>
    </section>
</body>
</html>

