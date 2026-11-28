<?php
require_once "conexao.php";

//mostra os livros 
$sql = "SELECT * FROM livros";
$livros = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

//contagem de livros e quais livros tem
$resumo = $pdo->query("
    SELECT COUNT(*) AS total_titulos,
           COALESCE(SUM(quantidade), 0) AS total_exemplares,
           COALESCE(SUM(valor * quantidade), 0) AS valor_estoque
    FROM livros
")->fetch(PDO::FETCH_ASSOC);

//busca de livro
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
        <div class="logo">entrelinhas</div>
        <nav>
          <a href="index.php" class="ativo">Home</a>
          <a href="cadastro.html"> + Adicionar Livro</a>
        </nav>
      </aside>

      <main class="conteudo">
        <section>
          <h1>Histórias bem organizadas</h1>
          <p class="subtitulo">Gerencie os livros e mantenha seu acervo sempre em dia</p>
        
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
      
        <div class="painel">
          <h2>Seu acervo</h2>

        <form method="get" action="index.php" class="busca">
          <input type="text" name="busca" placeholder="Buscar por título ou autor" value="<?php echo htmlspecialchars($_GET['busca'], ENT_QUOTES, 'UTF-8'); ?>">
          <button type="submit">Buscar</button>
        </form>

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
                    <button type="button" class="btn-editar"
                      data-id="<?php echo (int) $livro['id']; ?>"
                      data-titulo="<?php echo htmlspecialchars($livro['titulo'], ENT_QUOTES, 'UTF-8'); ?>"
                      data-autor="<?php echo htmlspecialchars($livro['autor'], ENT_QUOTES, 'UTF-8'); ?>"
                      data-valor="<?php echo htmlspecialchars($livro['valor'], ENT_QUOTES, 'UTF-8'); ?>"
                      data-quantidade="<?php echo (int) $livro['quantidade']; ?>">
                      Editar
                    </button>
                    <!-- O link de edição envia o ID do livro para o arquivo editar.php, que irá carregar os dados do livro para edição -->
                    <button type="button" class="btn-excluir"
                      data-id="<?php echo (int) $livro['id']; ?>"
                      data-titulo="<?php echo htmlspecialchars($livro['titulo'], ENT_QUOTES, 'UTF-8'); ?>">
                      Excluir
                    </button>
                  </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </section>
      </main>
    </div>

    <dialog id="modal-editar" class="modal">
      <h2>Editar livro</h2>

      <form method="post" action="editar.php" class="formulario">
        <input type="hidden" name="id">

        <div>
          <label for="edit-titulo">Título</label>
          <input type="text" id="edit-titulo" name="titulo" required>
        </div>

        <div>
          <label for="edit-autor">Autor</label>
          <input type="text" id="edit-autor" name="autor" required>
        </div>

        <div>
          <label for="edit-valor">Valor</label>
          <input type="number" id="edit-valor" name="valor" step="0.01" required>
        </div>

        <div>
          <label for="edit-quantidade">Quantidade</label>
          <input type="number" id="edit-quantidade" name="quantidade" required>
        </div>

        <div class="modal-botoes">
          <button type="button" id="fechar-modal" class="btn-cancelar">Cancelar</button>
          <button type="submit">Salvar alterações</button>
        </div>
      </form>
    </dialog>

    <dialog id="modal-excluir" class="modal">
      <h2>Excluir este livro?</h2>
      <p class="subtitulo">
      O livro <strong id="excluir-titulo"></strong> será removido
      permanentemente do acervo. Esta ação não pode ser desfeita.
      </p>

    <form method="post" action="delete.php">
      <input type="hidden" name="id">

      <div class="modal-botoes">
        <button type="button" id="cancelar-excluir" class="btn-cancelar">Cancelar</button>
        <button type="submit" class="btn-excluir-confirmar">Excluir livro</button>
      </div>
    </form>
  </dialog>

    <script src="main.js"></script>
  </body>
</html>
