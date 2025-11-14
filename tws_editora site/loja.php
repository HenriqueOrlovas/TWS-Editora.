<?php
session_start();
require_once 'db.php';
require 'includes/header.php';

// --- Captura o termo pesquisado (se houver) ---
$busca = isset($_GET['q']) ? trim($_GET['q']) : '';

// --- Monta o SQL conforme a busca ---
if ($busca !== '') {
    $stmt = $pdo->prepare("SELECT * FROM Livros WHERE Titulo_Liv LIKE ? ORDER BY Titulo_Liv");
    $stmt->execute(['%' . $busca . '%']);
} else {
    $stmt = $pdo->query("SELECT * FROM Livros ORDER BY Titulo_Liv");
}

$livros = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main style="margin-top:100px;"> <!-- distância da navbar -->
  <section style="padding:20px;">
    <h1 style="text-align:center; margin-bottom:25px; color:#0096D6;">🛒 Loja</h1>

    <!-- 🔍 Campo de busca -->
    <form method="get" action="" style="text-align:center; margin-bottom:40px;">
      <input 
        type="text" 
        name="q" 
        placeholder="Buscar livro por título..." 
        value="<?php echo htmlspecialchars($busca); ?>" 
        style="width:320px; padding:10px; border:1px solid #ccc; border-radius:8px; font-size:15px;"
      >
      <button 
        type="submit" 
        style="padding:10px 18px; background:#0096D6; color:#fff; border:none; border-radius:8px; cursor:pointer; font-weight:600;">
        Buscar
      </button>
      <?php if ($busca !== ''): ?>
        <a href="loja.php" style="margin-left:12px; color:#0096D6; text-decoration:none; font-weight:600;">Limpar</a>
      <?php endif; ?>
    </form>

    <!-- 🧩 Resultados -->
    <div class="grid" style="display:flex; flex-wrap:wrap; justify-content:center; gap:24px;">
      <?php if(!$livros): ?>
        <p>Nenhum livro encontrado para "<strong><?php echo htmlspecialchars($busca); ?></strong>".</p>
      <?php else: ?>
        <?php foreach($livros as $l): ?>
          <div class="card" style="width:240px; text-align:center; background:#f8f8f8; border-radius:10px; padding:12px;">
            <img src="img/<?php echo htmlspecialchars($l['ImagemPrincipal'] ?? 'placeholder.jpg'); ?>" 
                alt="<?php echo htmlspecialchars($l['Titulo_Liv']); ?>" 
                style="width:100%; height:220px; object-fit:cover; border-radius:8px;">
            <h3 style="margin:10px 0; color:#0096D6;"><?php echo htmlspecialchars($l['Titulo_Liv'] ?? 'Sem título'); ?></h3>
            <p class="price" style="font-weight:bold;">R$ <?php echo number_format($l['Preco_Liv'] ?? 0, 2, ',', '.'); ?></p>
            <p style="font-size:14px;">Estoque: <?php echo (int)($l['Estoque_Liv'] ?? 0); ?></p>
            <a class="cta" href="product.php?id=<?php echo (int)($l['IdLivros'] ?? 0); ?>" 
              style="display:inline-block; padding:8px 12px; background:#0096D6; color:#fff; border-radius:6px; text-decoration:none; margin-top:8px;">
              Ver produto
            </a>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php require 'includes/footer.php'; ?>
          