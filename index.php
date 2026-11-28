<?php
require_once "conexao.php";

$sql = "SELECT * FROM livros";
$livros = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$resumo = $pdo->query("
    SELECT COUNT(*) AS total_titulos,
           COALESCE(SUM(quantidade), 0) AS total_exemplares,
           COALESCE(SUM(valor * quantidade), 0) AS valor_estoque
    FROM livros
")->fetch(PDO::FETCH_ASSOC);

$_GET['busca'] = $_GET['busca'] ?? '';
if (!empty($_GET['busca'])) {
    $busca = '%' . $_GET['busca'] . '%';
    $sql = "SELECT * FROM livros WHERE titulo LIKE :busca OR autor LIKE :busca";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':busca' => $busca]);
    $livros = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Lora:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css" />
    <title>Home</title>
  </head>

  <body>
    <div class="app">

      <aside class="sidebar">
        <div class="logo">estrelinhas</div>
        <nav>
          <a href="index.php" class="active">Home</a>
          <a href="cadastro.html"> + Adicionar Livro</a>
        </nav>
      </aside>

    <main>
      <section>
        <h2>Histórias bem organizadas</h2>
        <p>Gerencie os livros e mantenha seu acervo sempre em dia</p>
        <div class="cards">
          <div class="card">
            <span>Livros no acervo:</span>
            <!--span é o rotulo do card, e strong é o valor do card-->
            <strong><?php echo (int) $resumo['total_titulos']; ?></strong>
          </div>

          <div class="card">
            <span>Exemplares disponíveis:</span>
            <strong><?php echo (int) $resumo['total_exemplares']; ?></strong>
          </div>
        </div>
      </section>
      <form method="get" action="index.php">
        <input type="text" name="busca" placeholder="Buscar por título ou autor">
        <button type="submit">Buscar</button>
      </form>
      <section>
        <h2>Livros cadastrados</h2> 
        <table> <!-- Tabela para exibir os livros cadastrados -->
          <thead> <!-- Cabeçalho da tabela -->
            <tr> <!--cria as linhas na tabela-->
              <th>Título</th>
              <th>Autor</th>
              <th>Valor</th>
              <th>Quantidade</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody> <!-- Corpo da tabela -->
            <?php foreach ($livros as $livro): ?> <!--foreach para percorrer o array de livros e exibir cada livro em uma linha da tabela-->
              <tr>
                <td><?php echo htmlspecialchars($livro['titulo'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($livro['autor'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($livro['valor'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($livro['quantidade'], ENT_QUOTES, 'UTF-8'); ?></td>
                <!--o ENT_QUOTES é usado para escapar aspas simples e duplas, evitando problemas de segurança como XSS (Cross-Site Scripting)-->
                <!-- UTF-8 é usado para garantir que os caracteres especiais sejam exibidos corretamente na página -->
                <td>
                  <a href="editar.php?id=<?php echo (int) $livro['id']; ?>">Editar</a>
                  <!-- O link de edição envia o ID do livro para o arquivo editar.php, que irá carregar os dados do livro para edição -->
                </td>
              
                <td>
                  <form method="POST" action="delete.php" onsubmit="return confirm('Tem certeza que deseja excluir este livro?');">
                    <input type="hidden" name="id" value="<?php echo $livro['id']; ?>">
                    <button type="submit">Excluir</button>
                    <!-- O botão de exclusão envia o ID do livro para o arquivo delete.php, que irá processar a exclusão do livro no banco de dados -->
                  </form>
                </td>
                </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </section>
    </main>
    </div>
  </body>
</html>
