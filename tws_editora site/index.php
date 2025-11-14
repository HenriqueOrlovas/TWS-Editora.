<!-- index.php -->
<?php
session_start();
require 'includes/header.php';
require_once 'db.php';

// Pega os livros específicos do destaque
$stmt = $pdo->prepare("SELECT * FROM Livros WHERE Titulo_Liv IN (?, ?, ?)");
$stmt->execute(['O Alquimista', 'Romanceiro da Inconfidência', 'A Hora da Estrela']);
$livros_destaque = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="container">

  <!-- Seção de boas-vindas -->
  <section class="inicio">
    <img src="img/slogan TWS.jpg" alt="Logo TWS" style="height:80px; margin-bottom:15px; border-radius:8px;">
    <h1>TWS Editora</h1>
    <p>Transformamos ideias em livros que inspiram, educam e conectam pessoas.<br>
    Explore nossas publicações e descubra histórias que fazem a diferença.</p>
    <button onclick="location.href='home.php'">Conheça nossa história</button>
  </section>

  <!-- Seção de destaque de livros -->
  <section class="secao" style="text-align:center;">
    <h2>Livros em Destaque</h2>
    <div class="grid" style="display:flex; justify-content:center; gap:30px; flex-wrap:wrap; margin-top:20px;">
      <?php foreach($livros_destaque as $l): ?>
        <div class="card" style="width:280px; text-align:left;">
          <img src="img/<?php echo htmlspecialchars($l['ImagemPrincipal'] ?? 'placeholder.jpg'); ?>" alt="<?php echo htmlspecialchars($l['Titulo_Liv']); ?>">
          <h3 style="color:var(--azul); margin-top:10px;"><?php echo htmlspecialchars($l['Titulo_Liv']); ?></h3>
          <p><?php echo htmlspecialchars($l['Descricao'] ?? 'Um clássico imperdível da literatura.'); ?></p>
          <p class="price" style="font-weight:bold;">R$ <?php echo number_format($l['Preco_Liv'], 2, ',', '.'); ?></p>
          <a class="cta" href="product.php?id=<?php echo (int)$l['IdLivros']; ?>">Ver produto</a>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Chamada final -->
  <section class="secao" style="text-align:center;">
    <h2 style="color:black;">Crie sua conta e ganhe 5% de desconto na primeira compra</h2>
    <a href="cadastro.php" class="cta" style="text-decoration:none;">Quero me cadastrar</a>
  </section>

</main>

<?php require 'includes/footer.php'; ?>
