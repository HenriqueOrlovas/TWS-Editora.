<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require 'includes/header.php';
require 'db.php'; // conexão PDO (define $pdo)

// --- SEÇÕES (3 livros cada, sem repetição) ---
$mais_comprados_titulos = ['Dom Casmurro', 'Romanceiro da Inconfidência', 'Orgulho e Preconceito'];
$promocoes_titulos = ['A Hora da Estrela', 'O Alquimista', 'Grande Sertão: Veredas'];
$lancamentos_titulos = ['1984', 'Harry Potter e a Pedra Filosofal', 'O Iluminado'];

// --- FUNÇÃO PARA BUSCAR LIVROS ---
function buscarLivros($pdo, $titulos) {
    if (empty($titulos)) return [];
    $titulos = array_values(array_unique($titulos));
    $placeholders = implode(',', array_fill(0, count($titulos), '?'));
    $stmt = $pdo->prepare("SELECT * FROM Livros WHERE Titulo_Liv IN ($placeholders)");
    $stmt->execute($titulos);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// --- FUNÇÃO PARA REMOVER DUPLICATAS ---
function dedupeLivrosById($livros) {
    $map = [];
    foreach ($livros as $l) {
        $id = $l['IdLivros'] ?? $l['Titulo_Liv'];
        if (!isset($map[$id])) $map[$id] = $l;
    }
    return array_values($map);
}

// --- BUSCA E LIMITE DE 3 ---
$maisComprados = array_slice(dedupeLivrosById(buscarLivros($pdo, $mais_comprados_titulos)), 0, 3);
$promocoes = array_slice(dedupeLivrosById(buscarLivros($pdo, $promocoes_titulos)), 0, 3);
$lancamentos = array_slice(dedupeLivrosById(buscarLivros($pdo, $lancamentos_titulos)), 0, 3);

// --- REVIEWS FICTÍCIAS ---
$reviews = [
    'Dom Casmurro' => '“Uma leitura envolvente e provocante sobre ciúme e memória.” — Ana Ribeiro',
    'Romanceiro da Inconfidência' => '“Poético e histórico, é um retrato lírico do Brasil colonial.” — Carlos M. Silva',
    'Orgulho e Preconceito' => '“Charmoso e espirituoso, um clássico do romance inglês.” — Júlia Mendes',
    'A Hora da Estrela' => '“Curto e impactante, faz pensar sobre a vida e invisibilidade social.” — Marina Lopes',
    'O Alquimista' => '“Inspirador e simbólico, fala de sonhos e destino.” — Lucas Almeida',
    'Grande Sertão: Veredas' => '“Profundo e poético, um mergulho na alma do sertão.” — Pedro Lemos',
    '1984' => '“Distopia brilhante e assustadora, sempre atual.” — Fernanda Costa',
    'Harry Potter e a Pedra Filosofal' => '“Mágico e encantador, o início de uma saga inesquecível.” — João Pedro',
    'O Iluminado' => '“Terror psicológico impecável. King em sua melhor forma.” — Larissa Martins'
];
?>

<main class="container" style="margin-top:60px; display:flex; flex-direction:column; align-items:center; gap:20px;">

<?php
// --- FUNÇÃO PARA RENDERIZAR SEÇÃO ---
function renderSecao($titulo, $livros, $reviews) {
    echo "<section class='card' style='width:100%; max-width:900px; padding:28px; background:var(--branco); border-radius:12px; box-shadow:0 8px 20px rgba(0,0,0,0.08); text-align:left;'>";
    echo "<h1 style='color:#0096D6; margin:0 0 10px 0;'>".htmlspecialchars($titulo)."</h1>";
    echo "<div style='display:flex; gap:20px; flex-wrap:wrap; margin-top:18px; justify-content:center;'>";

    if (empty($livros)) {
        echo "<p>Nenhum livro encontrado.</p>";
    } else {
        foreach ($livros as $livro) {
            $tituloLivro = htmlspecialchars($livro['Titulo_Liv']);
            $preco = number_format($livro['Preco_Liv'] ?? 0, 2, ',', '.');
            $imagem = htmlspecialchars($livro['ImagemPrincipal'] ?? 'placeholder.jpg');
            $review = htmlspecialchars($reviews[$livro['Titulo_Liv']] ?? 'Sem avaliação disponível.');

            echo "<div style='flex:1 1 260px; max-width:260px; background:#f7f7f7; padding:12px; border-radius:10px; text-align:center; box-shadow:0 4px 10px rgba(0,0,0,0.06); display:flex; flex-direction:column;'>";
            echo "  <img src='img/{$imagem}' alt='{$tituloLivro}' style='width:100%; height:220px; object-fit:cover; border-radius:8px;'>";
            echo "  <h3 style='margin:10px 0 6px 0; color:#0096D6; font-size:1.05rem;'>{$tituloLivro}</h3>";
            echo "  <p style='margin:0 0 10px 0; font-weight:600;'>R$ {$preco}</p>";
            echo "  <button class='btnSaibaMais' 
                        data-title='{$tituloLivro}' 
                        data-img='{$imagem}' 
                        data-price='{$preco}' 
                        data-review='{$review}'
                        style='margin-top:auto; padding:10px 12px; border:none; background:#0096D6; color:#fff; border-radius:8px; cursor:pointer;'>
                        Saiba Mais
                    </button>";
            echo "</div>";
        }
    }

    echo "</div></section>";
}

renderSecao('Livros Mais Comprados', $maisComprados, $reviews);
renderSecao('Promoções', $promocoes, $reviews);
renderSecao('Lançamentos', $lancamentos, $reviews);
?>

</main>

<!-- MODAL -->
<div id="reviewModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); align-items:center; justify-content:center; z-index:1200;">
  <div id="modalInner" style="background:#fff; width:92%; max-width:520px; border-radius:10px; box-shadow:0 10px 40px rgba(0,0,0,0.25); position:relative; padding:18px; display:flex; gap:14px; align-items:flex-start;">
    <button id="closeModal" style="position:absolute; top:8px; left:8px; background:#eee; border:none; width:34px; height:34px; border-radius:8px; cursor:pointer; font-size:16px;">✖</button>
    <div style="flex:0 0 130px;">
      <img id="modalImg" src="" alt="" style="width:130px; height:180px; object-fit:cover; border-radius:6px;">
    </div>
    <div style="flex:1;">
      <h2 id="modalTitle" style="margin:0 0 8px 0; color:#0096D6;"></h2>
      <p id="modalPrice" style="margin:0 0 12px 0; font-weight:700;"></p>
      <div id="modalReview" style="color:#333; line-height:1.5;"></div>
    </div>
  </div>
</div>

<script>
document.querySelectorAll('.btnSaibaMais').forEach(btn => {
  btn.addEventListener('click', () => {
    document.getElementById('modalTitle').innerText = btn.dataset.title;
    document.getElementById('modalImg').src = 'img/' + btn.dataset.img;
    document.getElementById('modalImg').alt = btn.dataset.title;
    document.getElementById('modalPrice').innerText = 'R$ ' + btn.dataset.price;
    document.getElementById('modalReview').innerText = btn.dataset.review;
    document.getElementById('reviewModal').style.display = 'flex';
  });
});
document.getElementById('closeModal').addEventListener('click', () => {
  document.getElementById('reviewModal').style.display = 'none';
});
document.getElementById('reviewModal').addEventListener('click', e => {
  if (e.target.id === 'reviewModal') document.getElementById('reviewModal').style.display = 'none';
});
</script>

<?php require 'includes/footer.php'; ?>
