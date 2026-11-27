<?php
require_once "conexao.php";

$sql = "SELECT * FROM livros";
$livros = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="style.css" />
    <title>Home</title>
  </head>

  <body>
    <header>
    <section>
      <nav>
        <ul>
          <li><a>Home</a></li>
          <li><a href="cadastro.html">Cadastro</a></li>
        </ul>
      </nav>
    </section>
  </header>

  <main>
    <section>
      <h2>Livros cadastrados</h2>
      <table>
        <thead>
          <tr>
            <th>Título</th>
            <th>Autor</th>
            <th>Valor</th>
            <th>Quantidade</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($livros as $livro): ?>
            <tr>
              <td><?php echo htmlspecialchars($livro['titulo']); ?></td>
              <td><?php echo htmlspecialchars($livro['autor']); ?></td>
              <td><?php echo htmlspecialchars($livro['valor']); ?></td>
              <td><?php echo htmlspecialchars($livro['quantidade']); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </section>
  </main>
  </body>
</html>
